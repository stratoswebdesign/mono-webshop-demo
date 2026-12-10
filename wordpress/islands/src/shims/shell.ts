/**
 * A demó SiteShell-je helyett: a napszak (data-tone) a <html>-en és a
 * .tone-root elemen vált, a kosárfiókot a site.ts nyitja és jelzi az állapotát.
 */
import { useSyncExternalStore } from "react";
import type { Tone } from "@/data/products";

let cartOpen = false;
const listeners = new Set<() => void>();
window.addEventListener("mono:cart-state", (e) => {
  cartOpen = Boolean((e as CustomEvent<{ open: boolean }>).detail?.open);
  listeners.forEach((l) => l());
});

function setHomeTone(tone: Tone) {
  document.documentElement.dataset.tone = tone;
  document.querySelectorAll<HTMLElement>(".tone-root").forEach((el) => (el.dataset.tone = tone));
}

function openCart() {
  window.dispatchEvent(new CustomEvent("mono:open-cart"));
}

const subscribe = (l: () => void) => {
  listeners.add(l);
  return () => listeners.delete(l);
};

export function useShell() {
  const open = useSyncExternalStore(subscribe, () => cartOpen, () => false);
  return { tone: "day" as Tone, setHomeTone, openCart, cartOpen: open };
}
