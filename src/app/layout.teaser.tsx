/**
 * A „hamarosan” kiadás gyökérelrendezése. A `*.teaser.tsx` útvonalfájlokat
 * csak a SITE_MODE=teaser build veszi figyelembe (lásd next.config.ts) –
 * ilyenkor a webshop oldalai nem készülnek el, csak ez az egy képernyő.
 */
import type { Metadata, Viewport } from "next";
import { teaser } from "@/data/teaser";
import { asset } from "@/lib/asset";
import { cormorant, outfit } from "./fonts";
import "./globals.css";

const origin = process.env.NEXT_PUBLIC_SITE_ORIGIN;

export const metadata: Metadata = {
  ...(origin && { metadataBase: new URL(origin) }),
  title: { default: teaser.title, template: "%s · mono" },
  description: teaser.description,
  openGraph: {
    type: "website",
    locale: "hu_HU",
    siteName: "mono",
    title: teaser.title,
    description: teaser.description,
    images: [{ url: asset("/og/hamarosan.jpg"), width: 1200, height: 630, alt: teaser.posterAlt }],
  },
  twitter: { card: "summary_large_image" },
};

export const viewport: Viewport = {
  themeColor: "#0e0d0b",
  colorScheme: "dark",
};

export default function TeaserLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="hu" data-tone="night" className={`${outfit.variable} ${cormorant.variable}`}>
      <body className="bg-bg text-fg">{children}</body>
    </html>
  );
}
