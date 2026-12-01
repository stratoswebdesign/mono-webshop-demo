import type { Metadata } from "next";
import Link from "next/link";
import { PendingNote } from "@/components/shop/PendingNote";
import { TeaserFrame } from "@/components/teaser/TeaserFrame";
import { teaser } from "@/data/teaser";

export const metadata: Metadata = {
  title: "Adatkezelés",
  description: "Mi történik az e-mail-címeddel, ha feliratkozol a mono hírlevelére.",
};

/**
 * A feliratkozás adatkezelési oldala. Csak azt állítja, amit az űrlap
 * ténylegesen tesz (data/teaser.ts); a még hiányzó jogi és céges adatok a
 * központi, véglegesítésre váró mezőkből jönnek (data/pending.ts).
 */
export default function PrivacyPage() {
  return (
    <TeaserFrame>
      <div className="max-w-xl">
        <p className="label text-muted">Adatkezelés</p>
        <h1 className="statement mt-4">mi történik a címeddel.</h1>

        <dl className="mt-12 space-y-9">
          <div>
            <dt className="label text-[0.625rem] text-muted">Mit kérünk</dt>
            <dd className="copy mt-2">
              Csak az e-mail-címedet. Nevet, telefonszámot vagy más adatot az űrlap nem kér.
            </dd>
          </div>
          <div>
            <dt className="label text-[0.625rem] text-muted">Mire használjuk</dt>
            <dd className="copy mt-2">{teaser.purpose}</dd>
          </div>
          <div>
            <dt className="label text-[0.625rem] text-muted">Hol tároljuk</dt>
            <dd className="copy mt-2">{teaser.storage}</dd>
          </div>
          <div>
            <dt className="label text-[0.625rem] text-muted">Meddig őrizzük meg</dt>
            <dd className="mt-3">
              <PendingNote field="signup" />
            </dd>
          </div>
          <div>
            <dt className="label text-[0.625rem] text-muted">Ki kezeli az adatot</dt>
            <dd className="copy mt-2">{teaser.controller}</dd>
            <dd className="mt-3">
              <PendingNote field="controller" />
            </dd>
          </div>
          <div>
            <dt className="label text-[0.625rem] text-muted">Leiratkozás és törlés</dt>
            <dd className="copy mt-2">{teaser.unsubscribe}</dd>
            <dd className="copy mt-3">
              {teaser.contact.before}
              <a href={`mailto:${teaser.contactEmail}`} className="link-line text-fg">
                {teaser.contactEmail}
              </a>
              {teaser.contact.after}
            </dd>
          </div>
          <div>
            <dt className="label text-[0.625rem] text-muted">Teljes tájékoztató</dt>
            <dd className="mt-3">
              <PendingNote field="legal" />
            </dd>
          </div>
        </dl>

        <Link href="/" className="btn btn-outline mt-14">
          Vissza
        </Link>
      </div>
    </TeaserFrame>
  );
}
