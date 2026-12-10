import { mono } from "./monodata";

/** A demó `public` mappájának fájljai a témában az assets/ alatt vannak. */
export function asset(path: string): string {
  return `${mono().assetBase.replace(/\/$/, "")}${path}`;
}

export function normalizePath(pathname: string): string {
  return pathname.length > 1 ? pathname.replace(/\/+$/, "") : pathname;
}
