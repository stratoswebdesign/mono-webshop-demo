import Link from "next/link";
import { Logo } from "@/components/site/Logo";
import { teaser } from "@/data/teaser";

/** A „hamarosan” kiadás aloldalainak kerete: logó vissza a nyitóképernyőre. */
export function TeaserFrame({ children }: { children: React.ReactNode }) {
  return (
    <div className="flex min-h-svh flex-col">
      <header className="wrap flex h-20 items-center justify-between">
        <Link href="/" aria-label="mono – vissza a nyitóoldalra">
          <Logo className="text-[1.625rem]" />
        </Link>
        <p className="label text-[0.625rem]">{teaser.label}</p>
      </header>
      <main id="tartalom" className="wrap flex-1 pb-16 pt-12 md:pt-20">
        {children}
      </main>
    </div>
  );
}
