/** Főoldali termékutazás – a demó Journey komponense, a #mono-journey elembe. */
import { createRoot } from "react-dom/client";
import { Journey } from "@/components/journey/Journey";

const root = document.getElementById("mono-journey");
if (root) {
  // A PHP-ben renderelt álló változat (SEO, JS nélkül) helyére lép.
  root.replaceChildren();
  createRoot(root).render(<Journey />);
}
