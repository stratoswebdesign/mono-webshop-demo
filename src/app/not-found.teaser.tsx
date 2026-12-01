import Link from "next/link";
import { TeaserFrame } from "@/components/teaser/TeaserFrame";

export default function TeaserNotFound() {
  return (
    <TeaserFrame>
      <p className="label">404</p>
      <h1 className="statement-lg mt-4">ez az oldal nincs a helyén.</h1>
      <Link href="/" className="btn btn-outline mt-10">
        Vissza
      </Link>
    </TeaserFrame>
  );
}
