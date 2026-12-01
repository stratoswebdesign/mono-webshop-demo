import { afterEach, describe, expect, it, vi } from "vitest";
import { signup } from "@/data/teaser";
import { isEmail, submitSignup } from "./signup";

describe("isEmail", () => {
  it("elfogadja a szabályos címet, a széleken szóközzel is", () => {
    expect(isEmail("valaki@example.com")).toBe(true);
    expect(isEmail("  valaki.nev+cimke@al.example.hu ")).toBe(true);
  });

  it("elutasítja a hiányos címet", () => {
    for (const value of ["", "valaki", "valaki@", "@example.com", "valaki@example", "va laki@example.com"]) {
      expect(isEmail(value)).toBe(false);
    }
  });
});

describe("submitSignup", () => {
  const original = { ...signup };
  afterEach(() => {
    Object.assign(signup, original);
    vi.unstubAllGlobals();
  });

  it("a beállított végpont https-címre mutat, és nem visz titkos kulcsot", () => {
    expect(signup.endpoint).toMatch(/^https:\/\//);
    expect(JSON.stringify(signup.headers)).not.toMatch(/sb_secret_|service_role/);
  });

  it("bekötés nélkül nem küld semmit, és ezt jelzi", async () => {
    const fetchMock = vi.fn();
    vi.stubGlobal("fetch", fetchMock);
    signup.endpoint = null;
    expect(await submitSignup("valaki@example.com")).toBe("unavailable");
    expect(fetchMock).not.toHaveBeenCalled();
  });

  it("csak a címet küldi el, levágott szóközökkel", async () => {
    const fetchMock = vi.fn().mockResolvedValue({ ok: true });
    vi.stubGlobal("fetch", fetchMock);
    signup.endpoint = "https://pelda.invalid/feliratkozas";
    signup.headers = { apikey: "nyilvanos-kulcs" };
    expect(await submitSignup(" valaki@example.com ")).toBe("ok");
    expect(fetchMock).toHaveBeenCalledTimes(1);
    const [url, init] = fetchMock.mock.calls[0];
    expect(url).toBe("https://pelda.invalid/feliratkozas");
    expect(init.method).toBe("POST");
    expect(init.headers).toEqual({ "Content-Type": "application/json", apikey: "nyilvanos-kulcs" });
    expect(JSON.parse(init.body)).toEqual({ email: "valaki@example.com" });
  });

  it("hibás válasz vagy hálózati hiba esetén nem jelez sikert", async () => {
    signup.endpoint = "https://pelda.invalid/feliratkozas";
    vi.stubGlobal("fetch", vi.fn().mockResolvedValue({ ok: false }));
    expect(await submitSignup("valaki@example.com")).toBe("failed");
    vi.stubGlobal("fetch", vi.fn().mockRejectedValue(new Error("nincs hálózat")));
    expect(await submitSignup("valaki@example.com")).toBe("failed");
  });
});
