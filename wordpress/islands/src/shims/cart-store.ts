/**
 * A demó kosártárolója helyett: a gombok a WooCommerce kosarába tesznek
 * (Store API, a site.ts kosárfiókján keresztül).
 */
import type { ProductId } from "@/data/products";
import { mono } from "./monodata";

export const cartActions = {
  add(productId: ProductId, quantity = 1) {
    const id = mono().products[productId]?.addId;
    if (!id) return;
    window.dispatchEvent(new CustomEvent("mono:add", { detail: { id, quantity } }));
  },
  setQuantity() {},
  remove() {},
  convertPairsToBundle() {},
  clear() {},
};

export function useHydrated() {
  return true;
}
