# mono – WordPress + WooCommerce (Kinsta)

Az éles webshop: egyedi WooCommerce-téma, amely a demó (`../src`) designját és 3D
termékutazását emeli át. A kosár, a pénztár és a fiók a WooCommerce saját felülete, ezért a
magyar fizetési, számlázó és csomagpont-pluginok változtatás nélkül működnek.

```
wordpress/
  mono-theme/        a WordPress-téma (ezt kell feltölteni)
  islands/           a téma JS/CSS-forrása (Vite + Tailwind), a demó komponenseit használja
  build-zip.sh       build + dist/mono-theme.zip
```

## Hogyan kapcsolódik a demóhoz

| Demó (Next.js) | WordPress-téma |
| --- | --- |
| `app/globals.css` | változatlanul beépül az `assets/css/app.css`-be (`islands/scripts/prepare.mjs`) |
| `components/journey`, `components/scene` | **ugyanaz a kód**, React-szigetként (`islands/src/journey.tsx`, `viewer.tsx`) |
| `lib/commerce/catalog.ts`, `cart-store.ts` | `islands/src/shims/` – ár, hivatkozás, kosárba tétel a WooCommerce-ből |
| `CartDrawer`, `Header`, `SmoothScroll` | `islands/src/site.ts` (Store API) + `header.php` / `footer.php` |
| oldalak (`app/**/page.tsx`) | PHP-sablonok ugyanazzal a markuppal és osztályokkal |
| `data/*.ts` szövegek | `mono-theme/inc/content.php` |
| `data/pending.ts` | `mono_pending_fields()` + Testreszabás → *mono tartalmak* |

Ha a demóban változik a 3D vagy a `globals.css`, elég újrabuildelni a témát (`./build-zip.sh`).

| URL | Sablon |
| --- | --- |
| `/` | `front-page.php` – 3D termékutazás (JS nélkül álló képekkel) + választó |
| `/termekek/` | `woocommerce/archive-product.php` |
| `/termekek/menthol-drops/`, `/termekek/sleep/` | `parts/product-single.php` – 3D néző, 15/30 ml választó |
| `/termekek/paros-csomag/` | `parts/product-bundle.php` |
| `/reggel/`, `/este/` | `parts/routine.php` |
| `/tortenet/`, `/gyik/`, `/kapcsolat/` | `page-*.php` |
| `/kosar/`, `/penztar/`, `/fiokom/` | `page.php` + WooCommerce shortcode, a téma CSS-ével |

A termékeket a `_mono_key` egyedi mező azonosítja (`classic`, `sleep`, `bundle`) – a név, slug
és ár szabadon módosítható a WooCommerce-ben.

## Telepítés Kinstára

1. **Build:** `./build-zip.sh` → `dist/mono-theme.zip`.
2. **WordPress:** Bővítmények → WooCommerce telepítése és bekapcsolása (a varázslót ki lehet hagyni).
3. **Téma:** Megjelenés → Témák → Új hozzáadása → Feltöltés → `mono-theme.zip` → Bekapcsolás.
4. **Beállítás:** Eszközök → *mono beállítás* → *Beállítás futtatása* (vagy SSH-n `wp mono setup`).
   Létrehozza a termékeket (15 ml 9 990 Ft, 30 ml 12 990 Ft), a páros csomagot, az oldalakat,
   a magyar bolti alapértékeket (HUF, bruttó ár, 27% áfa) és a „Magyarország” szállítási zónát.
5. **Pluginok** (lásd lent), majd Beállítások → Közvetlen hivatkozások → Mentés.
6. **Rejtve tartás indulásig:** `wp-config.php`: `define('MONO_NOINDEX', true);` – vagy a
   WooCommerce „Hamarosan” módja.

## Pluginok

| Feladat | Plugin | Megjegyzés |
| --- | --- | --- |
| Fizetés | OTP SimplePay WooCommerce-modul | kereskedői fiók + API-kulcsok a SimplePaytől; Apple Pay / Google Pay a SimplePay oldalán |
| Szállítás: MPL, GLS, csomagpont | Csomagpontok és címkék WooCommerce-hez (Viszt Péter, „Hungarian Pickup Points”) | GLS és MPL csomagpont-térkép + házhozszállítás, címkenyomtatás |
| Számlázás | Integration for Számlázz.hu & WooCommerce (Viszt Péter) | Agent-kulcs a Számlázz.hu fiókból; kiállító: Reverb Content Kft. |
| Magyar pénztármezők | HuCommerce | név sorrend, adószám céges vásárlónál, irányítószám → település |
| Sütikezelés | Complianz vagy CookieYes | a GA4/Meta pixel csak hozzájárulás után |

Ezek kulcsait és szerződéseit a megrendelő adja; a téma egyikhez sem tárol titkot.

## Fejlesztés

```bash
npm ci                         # a repó gyökerében (React, three, lenis)
cd wordpress/islands && npm ci
npm run build                  # islands → mono-theme/assets/islands, CSS → assets/css/app.css
npm run watch:css              # CSS figyelése sablonszerkesztés közben
```
