import type { AnchorHTMLAttributes } from "react";

/** next/link helyett sima hivatkozás – a WordPress-oldalak teljes betöltéssel váltanak. */
export default function Link({
  href,
  prefetch: _prefetch,
  ...rest
}: AnchorHTMLAttributes<HTMLAnchorElement> & { href: string; prefetch?: boolean }) {
  return <a href={href} {...rest} />;
}
