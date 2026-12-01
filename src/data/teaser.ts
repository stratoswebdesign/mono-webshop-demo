/**
 * A „hamarosan” oldal szövegei és a feliratkozás beállítása – egy helyen.
 *
 * A feliratkozás hírlevélre (e-mail marketingre) szól, nem csak a nyitás
 * egyszeri jelzésére – a hozzájárulás szövege ezt ki is mondja.
 *
 * Az oldal szándékosan nem ígér dátumot, kedvezményt vagy elsőbbséget, és a
 * termékről sem állít semmit: csak annyit mond, hogy valami készül.
 */
export const teaser = {
  title: "mono – hamarosan",
  description:
    "Valami készül. Iratkozz fel a mono hírlevelére: szólunk a nyitásról, és megírjuk az újdonságokat.",
  label: "hamarosan",
  statement: "valami készül.",
  lede: "Iratkozz fel a hírlevelünkre: szólunk a nyitásról, és megírjuk a mono újdonságait.",
  emailLabel: "E-mail-cím",
  submit: "Feliratkozom",
  sending: "Küldés",
  /** A hozzájárulás szövege – a cél (hírlevél, ajánlatok) megnevezésével. A link a tájékoztatóra mutat. */
  consent: {
    before:
      "A feliratkozással hozzájárulsz, hogy a mono híreiről és ajánlatairól e-mailt küldjünk neked, és elfogadod az ",
    link: "adatkezelési tájékoztatót",
    after: ". Bármikor leiratkozhatsz.",
  },
  done: {
    statement: "köszönjük.",
    text: "Feliratkoztál a mono hírlevelére.",
  },
  errors: {
    empty: "Add meg az e-mail-címed.",
    invalid: "Ez nem tűnik érvényes e-mail-címnek.",
    failed: "Most nem sikerült elmenteni. Próbáld meg egy kicsit később.",
    unavailable: "A feliratkozás még nincs bekötve, ezért a címedet nem mentettük el.",
  },
  posterAlt: "mono üveg az éjjeliszekrényen, lámpafényben",
  /** Mire használjuk a címet – az adatkezelési oldalon jelenik meg. */
  purpose:
    "Hírlevelet küldünk rá: szólunk, amikor a mono megnyit, és utána is megírjuk a mono híreit és ajánlatait.",
  /** A leiratkozás módja – az adatkezelési oldalon jelenik meg. */
  unsubscribe:
    "Minden hírlevelünk alján ott a leiratkozó link: ezzel bármikor leiratkozhatsz, és onnantól nem írunk.",
  /** A mono nyilvános címe: a hírlevelek feladója, és ide írva is lehet leiratkozni vagy törlést kérni. */
  contactEmail: "hello@bymono.hu",
  contact: {
    before: "E-mailben is kérheted: írj a ",
    after: " címre, és leiratkoztatunk, vagy ha kéred, töröljük a címedet.",
  },
  /** Az adatkezelő – az adatkezelési oldalon jelenik meg. */
  controller: "Reverb Content Kft.",
  /** Hol tárolódnak a címek – tényállítás, a `signup.endpoint` vagy a levélküldő változásakor frissítendő. */
  storage:
    "A címedet és a feliratkozás időpontját a Supabase adatbázis-szolgáltatásában tároljuk, az Európai Unióban (Frankfurt) működő szerveren. A hírleveleket a Resend levélküldő szolgáltatással küldjük, ezért a címed oda is átkerül. Mást az űrlap nem rögzít.",
};

export const signup: {
  /**
   * Ide küldi az űrlap a címet (POST, JSON: `{ "email": "…" }`).
   * `null` = nincs bekötve: az űrlap ilyenkor nem ment és nem küld semmit,
   * és ezt ki is írja – nem mutat hamis visszaigazolást.
   */
  endpoint: string | null;
  /** A végpont által megkövetelt fejlécek. Titok ide nem kerülhet: a böngésző látja. */
  headers: Record<string, string>;
} = {
  // Supabase-tábla (`mono_signups`): a névtelen látogató kizárólag beszúrni
  // tud bele – olvasni, módosítani, törölni nem (jogosultság + RLS).
  endpoint: "https://onyynfpowjwsoivkefcz.supabase.co/rest/v1/mono_signups",
  headers: {
    // Nyilvános (publishable) kulcs: böngészőbe szánt azonosító, nem titok.
    apikey: "sb_publishable_vBqr26mTJY0FlVt4qgRpjA_REe-uOBn",
    Prefer: "return=minimal",
  },
};
