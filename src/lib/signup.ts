/**
 * A „hamarosan” oldal feliratkozása. A felület csak ezt a két függvényt
 * ismeri; hogy a cím hová kerül, azt a `data/teaser.ts` `signup` beállítása
 * dönti el. A címet a böngésző nem tárolja (se süti, se localStorage).
 */
import { signup } from "@/data/teaser";

export type SignupResult = "ok" | "unavailable" | "failed";

export function isEmail(value: string): boolean {
  return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value.trim());
}

export async function submitSignup(email: string): Promise<SignupResult> {
  if (!signup.endpoint) return "unavailable";
  try {
    const response = await fetch(signup.endpoint, {
      method: "POST",
      headers: { "Content-Type": "application/json", ...signup.headers },
      body: JSON.stringify({ email: email.trim() }),
    });
    return response.ok ? "ok" : "failed";
  } catch {
    return "failed";
  }
}
