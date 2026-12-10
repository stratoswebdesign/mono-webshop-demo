/** A WordPress-téma által a lapba írt adatok (functions.php → window.MONO). */
export interface MonoVariation {
  id: number;
  size: string;
  price: number;
  inStock: boolean;
}

export interface MonoProductData {
  id: number;
  /** Ezt tesszük kosárba egy kattintással (egyszerű terméknél a termék, változatosnál a 30 ml). */
  addId: number;
  price: number;
  url: string;
  name: string;
  variations: MonoVariation[];
}

export interface MonoData {
  assetBase: string;
  home: string;
  storeApi: string;
  nonce: string;
  urls: { cart: string; checkout: string; shop: string };
  freeShippingThreshold: number | null;
  products: Partial<Record<"classic" | "sleep" | "bundle", MonoProductData>>;
}

declare global {
  interface Window {
    MONO?: MonoData;
  }
}

export function mono(): MonoData {
  return (
    window.MONO ?? {
      assetBase: "",
      home: "/",
      storeApi: "/wp-json/wc/store/v1/",
      nonce: "",
      urls: { cart: "/kosar/", checkout: "/penztar/", shop: "/termekek/" },
      freeShippingThreshold: null,
      products: {},
    }
  );
}
