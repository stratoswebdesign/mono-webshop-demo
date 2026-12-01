import type { NextConfig } from "next";

/**
 * GitHub Pages: ha a PAGES_BASE_PATH környezeti változó meg van adva
 * (pl. "/mono-webshop-demo", vagy "/" a gyökérhez), a build statikus exportot
 * készít az `out` mappába, ezzel az alútvonallal. Helyi fejlesztésnél és más
 * hosztingnál a változó nincs beállítva, minden a megszokott módon működik.
 */
const pagesBasePath = process.env.PAGES_BASE_PATH?.replace(/\/$/, "");
const isPagesExport = pagesBasePath !== undefined;

/**
 * SITE_MODE=teaser: a „hamarosan” kiadás. Ilyenkor csak a `*.teaser.tsx`
 * útvonalfájlok számítanak oldalnak (layout.teaser.tsx, page.teaser.tsx …),
 * a webshop oldalai nem készülnek el. A rendes buildben ugyanezek a fájlok
 * nem útvonalak, így a két kiadás nem zavarja egymást.
 */
const isTeaser = process.env.SITE_MODE === "teaser";

const nextConfig: NextConfig = {
  reactStrictMode: true,
  ...(isTeaser && { pageExtensions: ["teaser.tsx"] }),
  ...(isPagesExport && {
    output: "export",
    basePath: pagesBasePath,
    trailingSlash: true,
    images: { unoptimized: true },
  }),
  env: {
    NEXT_PUBLIC_BASE_PATH: pagesBasePath ?? "",
    /** Az oldal címe (pl. "https://bymono.hu") – a megosztási képek teljes URL-jéhez. */
    NEXT_PUBLIC_SITE_ORIGIN: process.env.PAGES_ORIGIN ?? "",
  },
};

export default nextConfig;
