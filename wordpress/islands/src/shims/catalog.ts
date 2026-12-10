/**
 * A demó katalógusa WooCommerce-adatokkal: a nevek, képek és a 3D-hez kellő
 * jellemzők a demóból jönnek, az ár és a hivatkozás a WordPressből (window.MONO).
 */
import {
  productOrder,
  products,
  type BundleProduct,
  type Product,
  type ProductId,
  type SingleProduct,
  type Variant,
} from "@/data/products";
import { mono } from "./monodata";

let synced = false;
function sync() {
  if (synced || typeof window === "undefined") return;
  synced = true;
  const data = mono().products;
  for (const id of productOrder) {
    const wc = data[id];
    if (wc) (products[id] as { price: number }).price = wc.price;
  }
}

export function getProduct(id: ProductId): Product {
  sync();
  return products[id];
}

export function getSingle(id: Variant): SingleProduct {
  return getProduct(id) as SingleProduct;
}

export function getBundle(): BundleProduct {
  return getProduct("bundle") as BundleProduct;
}

export function listProducts(): Product[] {
  return productOrder.map(getProduct);
}

export function listSingles(): SingleProduct[] {
  return listProducts().filter((p): p is SingleProduct => p.kind === "single");
}

export function getSingleBySlug(slug: string): SingleProduct | undefined {
  return listSingles().find((p) => p.slug === slug);
}

export function isProductId(value: unknown): value is ProductId {
  return typeof value === "string" && value in products;
}

export function productHref(product: Product): string {
  return mono().products[product.id]?.url ?? mono().urls.shop;
}

export function bundleListPrice(bundle: BundleProduct = getBundle()): number {
  return bundle.contains.reduce((sum, id) => sum + getProduct(id).price, 0);
}

export function bundleSaving(bundle: BundleProduct = getBundle()): number {
  return Math.max(0, bundleListPrice(bundle) - bundle.price);
}
