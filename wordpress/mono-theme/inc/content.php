<?php
/**
 * A demó szövegei és képei (src/data/*.ts) PHP-ban.
 *
 * Csak a megjelenésről, a rutinról és a tényszerű jellemzőkről szólnak –
 * hatásra, összetételre vagy adagolásra vonatkozó állítás nincs bennük,
 * amíg a szakmai tartalom nincs jóváhagyva (lásd mono_pending()).
 *
 * Ár itt nincs: az árak kizárólag a WooCommerce-ből jönnek.
 */

defined('ABSPATH') || exit;

/** A három termék megjelenési adatai (src/data/products.ts). */
function mono_product_content(): array
{
    $shared_facts = [
        ['Kiszerelés', '15 ml vagy 30 ml'],
        ['Forma', 'Folyékony étrend-kiegészítő, csepp'],
        ['Üveg', 'Borostyánbarna cseppentős üveg'],
        ['Kupak', 'Fekete pipettás kupak'],
    ];
    $shared_pending = ['ingredients', 'nutrition', 'dosage', 'warnings', 'storage'];

    return [
        'classic' => [
            'kind' => 'single',
            'slug' => 'menthol-drops',
            'name' => 'mono menthol drops',
            'short' => 'Klasszikus',
            'tone' => 'day',
            'routine' => ['word' => 'reggel', 'page' => 'reggel', 'label' => 'Reggeli rutin'],
            'summary' => 'A reggeli rutin darabja. Törtfehér címke, borostyánüveg, pipetta.',
            'description' => [
                'A mono menthol drops folyékony étrend-kiegészítő 15 és 30 ml-es, borostyánbarna cseppentős üvegben.',
                'A törtfehér, texturált papírcímke és a dombornyomott vonal a fürdőszobapulton is a helyén van: nem kell elrakni, jó ránézni.',
            ],
            'facts' => array_merge($shared_facts, [
                ['Címke', 'Törtfehér texturált papír, dombornyomott vonallal'],
                ['Doboz', 'Törtfehér texturált papírdoboz'],
            ]),
            'card' => ['/images/reggel-card.webp', 'mono menthol drops üveg kőpulton, reggeli napfényben'],
            'gallery' => [
                ['/images/reggel-close.webp', 'mono menthol drops üveg közelről, reggeli fényben'],
                ['/images/reggel-macro-label.webp', 'A címke dombornyomott vonala közelről'],
                ['/images/reggel-macro-cap.webp', 'A bordázott kupak és a gumipipetta közelről'],
                ['/images/reggel-napfeny.webp', 'mono menthol drops üveg a fürdőszobai kőpulton, a falon ablakfénnyel'],
                ['/images/reggel-studio.webp', 'mono menthol drops üveg kőszínű műtermi háttér előtt'],
            ],
            'pending' => $shared_pending,
        ],
        'sleep' => [
            'kind' => 'single',
            'slug' => 'sleep',
            'name' => 'mono sleep',
            'short' => 'Sleep',
            'tone' => 'night',
            'routine' => ['word' => 'este', 'page' => 'este', 'label' => 'Esti rutin'],
            'summary' => 'Az esti rutin darabja. Mély erdőzöld címke, borostyánüveg, pipetta.',
            'description' => [
                'A mono sleep folyékony étrend-kiegészítő 15 és 30 ml-es, borostyánbarna cseppentős üvegben.',
                'A mély erdőzöld címke az esti rutinhoz készült: az éjjeliszekrényen, halvány lámpafényben is visszafogott marad.',
            ],
            'facts' => array_merge($shared_facts, [
                ['Címke', 'Mély erdőzöld texturált papír, dombornyomott vonallal'],
                ['Doboz', 'Mély erdőzöld texturált papírdoboz'],
            ]),
            'card' => ['/images/este-card.webp', 'mono sleep üveg diófa éjjeliszekrényen, lámpafényben'],
            'gallery' => [
                ['/images/este-close.webp', 'mono sleep üveg közelről, esti lámpafényben'],
                ['/images/este-macro-label.webp', 'A mély erdőzöld címke dombornyomott vonala közelről'],
                ['/images/este-macro-cap.webp', 'A bordázott kupak és a gumipipetta közelről, esti fényben'],
                ['/images/este-ejjeliszekreny.webp', 'mono sleep üveg a diófa éjjeliszekrényen, mellette az ágy és a párna'],
                ['/images/este-studio.webp', 'mono sleep üveg kőszínű műtermi háttér előtt'],
            ],
            'pending' => $shared_pending,
        ],
        'bundle' => [
            'kind' => 'bundle',
            'slug' => 'paros-csomag',
            'name' => 'mono páros csomag',
            'short' => 'Páros csomag',
            'tone' => 'day',
            'contains' => ['classic', 'sleep'],
            'summary' => 'Egy üveg reggelre, egy estére: menthol drops és sleep együtt.',
            'description' => [
                'A páros csomagban a két mono üveg együtt érkezik: a törtfehér címkés menthol drops a reggeli, a mély erdőzöld címkés sleep az esti rutinhoz.',
                'Mindkét üveg 30 ml-es, a saját dobozában.',
            ],
            'card' => ['/images/paros-card.webp', 'mono menthol drops és mono sleep üveg egymás mellett'],
            'hero' => ['/journey/paros-still.webp', 'mono menthol drops és mono sleep üveg egymás mellett, kőszínű háttér előtt'],
            'box' => ['/images/paros-csomag.webp', 'A két üveg a dobozaikkal, a dobozokon a dombornyomott vonal'],
            'gallery' => [
                ['/journey/paros-still.webp', 'mono menthol drops és mono sleep üveg egymás mellett'],
                ['/images/paros-csomag.webp', 'A két üveg a dobozaikkal'],
            ],
        ],
    ];
}

/** A főoldali termékutazás fejezetei (src/data/journey.ts) – a JS nélküli, álló változathoz. */
function mono_journey(): array
{
    return [
        ['label' => 'mono menthol drops · 30 ml', 'statement' => "egy üveg.\negy mozdulat.", 'text' => 'Folyékony étrend-kiegészítő a reggeli rutinhoz.', 'tone' => 'day', 'product' => 'classic', 'image' => '/journey/reggel-still.webp', 'alt' => 'mono menthol drops üveg kőpulton, a falon reggeli napfénnyel'],
        ['label' => 'Borostyánüveg', 'statement' => 'a fényben felmelegszik.', 'text' => '30 ml-es, borostyánbarna cseppentős üveg, vastag talppal. Oldalfényben borostyán fényfoltot vet a pultra.', 'tone' => 'day', 'product' => 'classic', 'image' => '/images/reggel-macro-base.webp', 'alt' => 'A borostyánüveg talpa közelről, benne a pipetta vége'],
        ['label' => 'A vonal', 'statement' => "nem nyomat.\ndombornyomás.", 'text' => 'A szabálytalan vonal a papírból emelkedik ki: a fény rajzolja meg, és az ujjad is megtalálja.', 'tone' => 'day', 'product' => 'classic', 'image' => '/images/reggel-macro-label.webp', 'alt' => 'A papírcímke dombornyomott vonala közelről'],
        ['label' => 'Pipetta', 'statement' => 'csavarod, szív, cseppent.', 'text' => 'Fekete, bordázott kupak, gumipipetta, benne üvegcső.', 'tone' => 'day', 'product' => 'classic', 'image' => '/images/reggel-macro-cap.webp', 'alt' => 'A bordázott fekete kupak és a gumipipetta közelről'],
        ['label' => 'mono sleep · 30 ml', 'statement' => 'aztán este lesz.', 'text' => 'Ugyanaz az üveg, mély erdőzöld címkével – az éjjeliszekrényen, lámpafényben.', 'tone' => 'night', 'product' => 'sleep', 'image' => '/journey/este-still.webp', 'alt' => 'mono sleep üveg diófa éjjeliszekrényen, meleg lámpafényben'],
        ['label' => 'Páros csomag', 'statement' => 'reggelre és estére.', 'text' => 'A két üveg együtt, a saját dobozában.', 'tone' => 'day', 'product' => 'bundle', 'image' => '/journey/paros-still.webp', 'alt' => 'mono menthol drops és mono sleep üveg egymás mellett'],
    ];
}

/** A reggeli és az esti landing (src/data/routines.ts). */
function mono_routines(): array
{
    return [
        'classic' => [
            'eyebrow' => 'Reggeli rutin',
            'title' => 'a nap első mozdulata.',
            'intro' => 'Felkel a nap, a fény oldalról éri a kőpultot. A mono menthol drops ott áll, ahol tegnap hagytad: kéznél, szem előtt.',
            'scene' => '/journey/reggel-still.webp',
            'hero' => ['/images/reggel-napfeny.webp', 'mono menthol drops üveg kőpulton, a falon a felkelő nap fényével'],
            'focus' => '50% 55%',
            'moments' => [
                ['Kéznél van', 'Az üveg a mosdó mellett a helyén van. Nem kell keresni, és nem kell eldugni: a törtfehér címke a kő és a törölköző mellett is nyugodt marad.'],
                ['Egy mozdulat', 'Lecsavarod a kupakot, a pipetta megtelik. Ennyi a rutin: rövid, és minden reggel ugyanaz.'],
                ['Aztán indul a nap', 'Visszacsavarod, és mész tovább. Az üveg a pulton marad holnap reggelig.'],
            ],
            'closing' => ['a pulton a helye.', 'Borostyánbarna üveg, fekete pipettás kupak, törtfehér texturált címke. 15 vagy 30 ml.'],
            'other' => ['És este?', 'Az esti rutin: mono sleep', 'este', '/journey/este-still.webp', 'night'],
        ],
        'sleep' => [
            'eyebrow' => 'Esti rutin',
            'title' => 'a nap utolsó mozdulata.',
            'intro' => 'Lekapcsolod a nagy lámpát, csak az éjjeli fény marad. A mono sleep a fa éjjeliszekrényen áll, a párna mellett.',
            'scene' => '/journey/este-still.webp',
            'hero' => ['/images/este-ejjeliszekreny.webp', 'mono sleep üveg fa éjjeliszekrényen, mellette az ágy és a párna'],
            'focus' => '45% 55%',
            'moments' => [
                ['Halvány fényben is megvan', 'A mély erdőzöld címke nem világít ki a sötétből, az üveg mégis kézre esik az éjjeliszekrény szélén.'],
                ['Egy mozdulat', 'Lecsavarod a kupakot, a pipetta megtelik. Ennyi a rutin: rövid, és minden este ugyanaz.'],
                ['Aztán villanyoltás', 'Visszacsavarod, leteszed. Az üveg az éjjeliszekrényen marad holnap estig.'],
            ],
            'closing' => ['az éjjeliszekrényen a helye.', 'Borostyánbarna üveg, fekete pipettás kupak, mély erdőzöld texturált címke. 15 vagy 30 ml.'],
            'other' => ['És reggel?', 'A reggeli rutin: mono menthol drops', 'reggel', '/journey/reggel-still.webp', 'day'],
        ],
    ];
}

/**
 * Véglegesítésre váró szakmai és jogi tartalmak (src/data/pending.ts).
 * Amíg a `text` null, a felület „Véglegesítésre vár” jelölést mutat.
 * A szöveg a Megjelenés → Testreszabás → mono tartalmak alatt is megadható
 * (mono_pending_<kulcs> téma-beállítás), és az felülírja az itteni értéket.
 */
function mono_pending_fields(): array
{
    return [
        'ingredients' => ['Összetevők', 'A jóváhagyott összetevőlista feltöltés alatt áll.'],
        'dosage' => ['Adagolás és használat', 'A pontos adagolási útmutató feltöltés alatt áll. Addig a termék címkéjén szereplő útmutatás az irányadó.'],
        'warnings' => ['Figyelmeztetések', 'A termékre vonatkozó figyelmeztetések és ellenjavallatok feltöltés alatt állnak.'],
        'storage' => ['Tárolás és eltarthatóság', 'A tárolási útmutató és az eltarthatósági adatok feltöltés alatt állnak.'],
        'nutrition' => ['Hatóanyag-tartalom', 'A napi adagra vetített hatóanyag-táblázat feltöltés alatt áll.'],
        'company' => ['Forgalmazó adatai', 'A forgalmazó neve, székhelye és nyilvántartási adatai feltöltés alatt állnak.'],
        'contact' => ['Elérhetőségek', 'Az ügyfélszolgálat e-mail-címe, telefonszáma és nyitvatartása feltöltés alatt áll.'],
        'delivery' => ['Szállítási idő', 'A várható szállítási idő a szállító partnerrel egyeztetés alatt áll.'],
        'brandStory' => ['A márka háttere', 'Az alapítás története és a márka mögött állók bemutatása feltöltés alatt áll.'],
    ];
}

/** Kötelező általános jelölés étrend-kiegészítőknél (a teljes szövegezést szakértő véglegesíti). */
function mono_supplement_notice(): string
{
    return 'Az étrend-kiegészítő nem helyettesíti a kiegyensúlyozott, változatos étrendet és az egészséges életmódot.';
}

/** Navigáció (src/data/site.ts) – oldal-slugokkal; a termékek a WooCommerce-ből. */
function mono_nav(): array
{
    return [
        'main' => [
            ['shop', 'Termékek'],
            ['page:reggel', 'Reggel'],
            ['page:este', 'Este'],
            ['product:bundle', 'Páros'],
            ['page:tortenet', 'Történet'],
        ],
        'secondary' => [
            ['page:gyik', 'GYIK'],
            ['page:kapcsolat', 'Kapcsolat'],
        ],
        'legal' => [
            ['page:aszf', 'ÁSZF'],
            ['privacy', 'Adatkezelés'],
            ['page:szallitas-es-fizetes', 'Szállítás és fizetés'],
            ['page:impresszum', 'Impresszum'],
        ],
    ];
}

/** GYIK (src/data/faq.ts) – az árak és a szállítás a WooCommerce-ből. */
function mono_faq(): array
{
    $classic = mono_product('classic');
    $sleep = mono_product('sleep');
    $bundle = mono_product('bundle');
    $bundle_answer = 'Egy mono menthol drops és egy mono sleep üveget (2 × 30 ml), mindkettőt a saját dobozában.';
    if ($bundle && $classic && $sleep) {
        $saving = $classic['price'] + $sleep['price'] - $bundle['price'];
        $bundle_answer .= ' A csomag ára ' . mono_price($bundle['price']) . ($saving > 0 ? ', ami ' . mono_price($saving) . ' megtakarítás a külön vásárláshoz képest.' : '.');
    }

    return [
        [
            'title' => 'A termékekről',
            'items' => [
                ['q' => 'Mi a különbség a Klasszikus és a Sleep között?', 'a' => 'A mono menthol drops (Klasszikus) törtfehér címkével a reggeli, a mono sleep mély erdőzöld címkével az esti rutinhoz készült. Mindkettő folyékony étrend-kiegészítő borostyánbarna cseppentős üvegben. A pontos összetétel a termékoldalakon lesz olvasható, amint véglegesítettük.'],
                ['q' => 'Milyen kiszerelésben kapható?', 'a' => 'Mindkét termék 15 ml-es és 30 ml-es, pipettás kupakkal zárt üvegben, saját papírdobozban érkezik.'],
                ['q' => 'Mit tartalmaznak a cseppek?', 'pending' => 'ingredients'],
                ['q' => 'Hogyan kell használni?', 'pending' => 'dosage'],
                ['q' => 'Hogyan tároljam, és meddig áll el?', 'pending' => 'storage'],
            ],
        ],
        [
            'title' => 'Páros csomag',
            'items' => [
                ['q' => 'Mit tartalmaz a páros csomag?', 'a' => $bundle_answer],
            ],
        ],
        [
            'title' => 'Rendelés és szállítás',
            'items' => [
                ['q' => 'Hogyan érkezik a csomag?', 'a' => 'MPL-lel vagy GLS-sel, házhoz vagy csomagpontra – a pénztárban választod ki. A szállítási díjat a pénztár a választott mód szerint mutatja.' . (mono_free_shipping_threshold() ? ' ' . mono_price(mono_free_shipping_threshold()) . ' feletti rendelésnél a szállítás ingyenes.' : '')],
                ['q' => 'Mennyi idő alatt érkezik meg a csomag?', 'pending' => 'delivery'],
                ['q' => 'Hogyan fizethetek?', 'a' => 'Bankkártyával, a SimplePay biztonságos fizetőoldalán, Apple Pay és Google Pay támogatással. A számlát elektronikusan, e-mailben kapod.'],
            ],
        ],
    ];
}
