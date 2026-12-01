/**
 * A „hamarosan” oldal szövegei és a feliratkozás beállítása – egy helyen.
 *
 * Az oldal szándékosan nem ígér dátumot, kedvezményt vagy elsőbbséget, és a
 * termékről sem állít semmit: csak annyit mond, hogy valami készül.
 */
export const teaser = {
  title: "mono – hamarosan",
  description: "Valami készül. Add meg az e-mail-címed, és szólunk, amikor megnyitunk.",
  label: "hamarosan",
  statement: "valami készül.",
  lede: "Add meg az e-mail-címed, és szólunk, amikor megnyitunk.",
  emailLabel: "E-mail-cím",
  submit: "Értesítést kérek",
  sending: "Küldés",
  /** A hozzájárulás szövege – a cél megnevezésével. A link a tájékoztatóra mutat. */
  consent: {
    before: "A feliratkozással elfogadod az ",
    link: "adatkezelési tájékoztatót",
    after: ". A címedet csak arra használjuk, hogy a nyitásról értesítsünk.",
  },
  done: {
    statement: "köszönjük.",
    text: "Szólunk, amikor megnyitunk.",
  },
  errors: {
    empty: "Add meg az e-mail-címed.",
    invalid: "Ez nem tűnik érvényes e-mail-címnek.",
    failed: "Most nem sikerült elmenteni. Próbáld meg egy kicsit később.",
    unavailable: "A feliratkozás még nincs bekötve, ezért a címedet nem mentettük el.",
  },
  posterAlt: "mono üveg az éjjeliszekrényen, lámpafényben",
  /** Az adatkezelő – az adatkezelési oldalon jelenik meg. */
  controller: "Reverb Content Kft.",
  /** Hol tárolódnak a címek – tényállítás, a `signup.endpoint` változásakor frissítendő. */
  storage:
    "A címedet és a feliratkozás időpontját a Supabase adatbázis-szolgáltatásában tároljuk, az Európai Unióban (Frankfurt) működő szerveren. Mást az űrlap nem rögzít.",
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
