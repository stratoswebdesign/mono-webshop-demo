/** Termékoldali forgatható 3D nézet – a [data-mono-viewer] elembe. */
import { createRoot } from "react-dom/client";
import { ProductViewer } from "@/components/scene/ProductViewer";
import type { Variant } from "@/data/products";

document.querySelectorAll<HTMLElement>("[data-mono-viewer]").forEach((el) => {
  const variant = el.dataset.monoViewer as Variant;
  if (variant !== "classic" && variant !== "sleep") return;
  createRoot(el).render(<ProductViewer variant={variant} className="absolute inset-0" />);
});
