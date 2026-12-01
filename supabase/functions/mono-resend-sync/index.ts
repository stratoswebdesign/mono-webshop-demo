// mono-resend-sync — a bymono.hu feliratkozói: Supabase (mono_signups) → Resend (névjegy + szegmens)
//
// Hívja: a mono_signups tábla beszúrás utáni triggere és egy félóránkénti ütemezés (pg_net),
// verify_jwt = false. A hívás nem visz be adatot és nem ad vissza címet: csak a még át nem
// küldött sorokat dolgozza fel, ezért az ismételt vagy idegen hívás ártalmatlan.
//
// Resend-hozzáférés: RESEND_API_KEY secret (teljes hozzáférésű kulcs; Artúr állítja be).
// Amíg nincs beállítva, a sorok a táblában várnak, és a kulcs megadása után maguktól átmennek.
import { createClient } from "npm:@supabase/supabase-js@2";

const SEGMENT_ID = "8d34f523-43e5-491b-94b4-0c059c1616e4"; // Resend-szegmens: „mono – hírlevél”
const API = "https://api.resend.com";
const BUDGET_MS = 20_000; // a hívó (pg_net) 30 mp-ig vár
const PAUSE_MS = 150; // a Resend csapatszintű korlátja 10 kérés/mp
const MAX_ATTEMPTS = 5; // ennyi sikertelen próba után a sor kézi ránézésre vár

const sb = createClient(
  Deno.env.get("SUPABASE_URL")!,
  Deno.env.get("SUPABASE_SERVICE_ROLE_KEY")!,
  { auth: { persistSession: false } },
);

const json = (body: unknown, status = 200) =>
  new Response(JSON.stringify(body), { status, headers: { "Content-Type": "application/json" } });
const sleep = (ms: number) => new Promise((resolve) => setTimeout(resolve, ms));

/** Egy Resend-hívás állapotkódja; a választörzset nem olvassuk be (cím ne kerüljön a memóriába, naplóba). */
async function call(url: string, init: RequestInit): Promise<number> {
  const response = await fetch(url, init);
  await response.body?.cancel();
  return response.status;
}

type Outcome = "synced" | "rate_limited" | "failed";

async function push(key: string, email: string): Promise<Outcome> {
  const headers = {
    Authorization: `Bearer ${key}`,
    "Content-Type": "application/json",
    "User-Agent": "mono-resend-sync/1.1",
  };
  const contact = `${API}/contacts/${encodeURIComponent(email)}`;

  // 1. Névjegy-e már a cím a fiókban (például egy másik listáról)?
  //    Ezt előre meg kell nézni: a létrehozó hívás (POST /contacts) meglévő névjegynél felülír,
  //    és a leiratkozást is visszaállítja „feliratkozva” állapotra – éles próba mutatta ki.
  //    A leiratkozás a fiókban minden listára érvényes, ezért meglévő névjegyet nem írunk felül.
  const lookup = await call(contact, { headers });
  if (lookup === 429) return "rate_limited";
  await sleep(PAUSE_MS);

  // 2a. Még nem névjegy: létrehozzuk, rögtön a mono szegmensében (alapértéke: feliratkozva).
  if (lookup === 404) {
    const created = await call(`${API}/contacts`, {
      method: "POST",
      headers,
      body: JSON.stringify({ email, segments: [{ id: SEGMENT_ID }] }),
    });
    if (created >= 200 && created < 300) return "synced";
    if (created === 429) return "rate_limited";
    console.error(`resend: lookup 404, create ${created}`); // a naplóba csak állapotkód kerül, cím nem
    return "failed";
  }

  // 2b. Már névjegy: csak a szegmenshez adjuk. Aki korábban leiratkozott, az leiratkozva marad.
  if (lookup >= 200 && lookup < 300) {
    const added = await call(`${contact}/segments/${SEGMENT_ID}`, { method: "POST", headers });
    if (added >= 200 && added < 300) return "synced";
    if (added === 429) return "rate_limited";
    console.error(`resend: lookup ${lookup}, add-to-segment ${added}`);
    return "failed";
  }

  console.error(`resend: lookup ${lookup}`);
  return "failed";
}

Deno.serve(async (req) => {
  if (req.method !== "POST") return json({ error: "method not allowed" }, 405);

  const key = Deno.env.get("RESEND_API_KEY");
  if (!key) return json({ status: "not_configured" });

  const started = Date.now();
  const { data: rows, error } = await sb
    .from("mono_signups")
    .select("id, email, resend_attempts")
    .is("resend_synced_at", null)
    .lt("resend_attempts", MAX_ATTEMPTS)
    .order("resend_attempts")
    .order("id")
    .limit(100);
  if (error) {
    console.error(`mono_signups: ${error.message}`);
    return json({ status: "error" }, 500);
  }

  let synced = 0;
  let failed = 0;
  let rateLimited = false;
  for (const row of rows ?? []) {
    if (Date.now() - started > BUDGET_MS) break;
    const outcome = await push(key, row.email);
    if (outcome === "rate_limited") {
      rateLimited = true;
      break;
    }
    if (outcome === "synced") {
      await sb.from("mono_signups").update({ resend_synced_at: new Date().toISOString() }).eq("id", row.id);
      synced += 1;
    } else {
      await sb.from("mono_signups").update({ resend_attempts: row.resend_attempts + 1 }).eq("id", row.id);
      failed += 1;
    }
    await sleep(PAUSE_MS);
  }

  return json({ status: "ok", synced, failed, rate_limited: rateLimited });
});
