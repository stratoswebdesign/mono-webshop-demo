/**
 * A téma közös szkriptje minden oldalon:
 *  – sima görgetés (Lenis), mint a demóban,
 *  – fejléc: lefelé görgetve elbújik, mobilmenü,
 *  – kosárfiók a WooCommerce Store API-ra kötve (a demó CartDrawer mintájára),
 *  – kosárba gombok, mennyiségválasztó, kiszerelésválasztó, termékgaléria.
 */
import Lenis from "lenis";
import { registerLenis, lockScroll, unlockScroll } from "@/lib/smooth-scroll";
import { formatPrice } from "@/lib/commerce/format";
import { mono } from "./shims/monodata";

/* ───────────── Sima görgetés ───────────── */

const lenis = new Lenis({
  autoRaf: true,
  lerp: 0.085,
  wheelMultiplier: 0.9,
  anchors: true,
  allowNestedScroll: true,
  stopInertiaOnNavigate: true,
  respectReducedMotion: true,
});
registerLenis(lenis);

/* ───────────── Fejléc ───────────── */

const header = document.querySelector<HTMLElement>("[data-header]");
if (header) {
  const overlay = header.dataset.overlay === "true";
  let last = window.scrollY;
  const onScroll = () => {
    const y = window.scrollY;
    header.dataset.scrolled = String(y > 24 && !overlay);
    if (Math.abs(y - last) > 6) {
      header.dataset.hidden = String(!overlay && y > last && y > 160 && header.dataset.menu !== "true");
      last = y;
    }
  };
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  const toggle = header.querySelector<HTMLButtonElement>("[data-menu-toggle]");
  const menu = document.getElementById("mobil-menu");
  const setMenu = (open: boolean) => {
    if (!toggle || !menu) return;
    header.dataset.menu = String(open);
    toggle.setAttribute("aria-expanded", String(open));
    toggle.textContent = open ? "Bezárás" : "Menü";
    menu.hidden = !open;
    if (open) lockScroll();
    else unlockScroll();
  };
  toggle?.addEventListener("click", () => setMenu(header.dataset.menu !== "true"));
  window.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && header.dataset.menu === "true") setMenu(false);
  });
}

/* ───────────── Store API ───────────── */

interface StoreItem {
  key: string;
  id: number;
  quantity: number;
  name: string;
  permalink: string;
  images: { thumbnail: string; alt: string }[];
  variation: { attribute: string; value: string }[];
  quantity_limits?: { maximum: number; minimum: number };
  totals: { line_total: string; line_total_tax: string; currency_minor_unit: number };
}

interface StoreCart {
  items: StoreItem[];
  items_count: number;
  totals: {
    total_items: string;
    total_items_tax: string;
    currency_minor_unit: number;
  };
}

// A lapba írt nonce oldal-gyorsítótárból is jöhet (Kinsta), ezért az első
// módosítás előtt egy GET-tel frisset kérünk – a Store API a Nonce fejlécben adja.
let nonce = mono().nonce;
let fresh: Promise<StoreCart> | null = null;

async function api(path: string, body?: unknown): Promise<StoreCart> {
  const response = await fetch(`${mono().storeApi}${path}`, {
    method: body ? "POST" : "GET",
    credentials: "same-origin",
    headers: { "Content-Type": "application/json", Nonce: nonce },
    body: body ? JSON.stringify(body) : undefined,
  });
  const fresh = response.headers.get("Nonce");
  if (fresh) nonce = fresh;
  const data = await response.json();
  if (!response.ok) throw new Error(data?.message ?? "A kosár most nem érhető el.");
  return data as StoreCart;
}

const money = (value: string, minor: number) => Number(value) / 10 ** minor;

/* ───────────── Kosárfiók ───────────── */

const drawer = document.querySelector<HTMLDialogElement>("dialog.drawer");
let cart: StoreCart | null = null;
let busy = false;

function escapeHtml(s: string) {
  return s.replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c]!);
}

function decode(s: string) {
  const t = document.createElement("textarea");
  t.innerHTML = s;
  return t.value;
}

function setCount(count: number) {
  document.querySelectorAll("[data-cart-count]").forEach((el) => (el.textContent = String(count)));
  document
    .querySelectorAll("[data-cart-open]")
    .forEach((el) => el.setAttribute("aria-label", `Kosár megnyitása, ${count} termék`));
}

function render() {
  if (!drawer || !cart) return;
  const body = drawer.querySelector<HTMLElement>("[data-drawer-body]")!;
  const title = drawer.querySelector<HTMLElement>("[data-drawer-count]")!;
  const count = cart.items_count;
  setCount(count);
  title.textContent = count > 0 ? ` · ${count} db` : "";

  if (count === 0) {
    body.innerHTML = `
      <div class="flex flex-1 flex-col items-start justify-center gap-6 px-5">
        <p class="title lowercase">a kosarad még üres.</p>
        <a href="${mono().urls.shop}" class="btn btn-primary">Termékek megtekintése</a>
      </div>`;
    return;
  }

  const minor = cart.totals.currency_minor_unit;
  const subtotal = money(cart.totals.total_items, minor) + money(cart.totals.total_items_tax, minor);
  const threshold = mono().freeShippingThreshold;
  const remaining = threshold === null ? null : Math.max(0, threshold - subtotal);
  const meter =
    threshold === null
      ? ""
      : `<div class="py-5">
          <p class="text-sm">${
            remaining! > 0
              ? `Még <strong class="font-normal tabular-nums">${formatPrice(remaining!)}</strong> az ingyenes szállításig.`
              : "A szállítás ennél a rendelésnél ingyenes."
          }</p>
          <div class="mt-2 h-px bg-line" aria-hidden="true"><div class="h-full origin-left bg-fg transition-transform duration-500" style="transform:scaleX(${Math.min(1, subtotal / threshold)})"></div></div>
        </div>`;

  const lines = cart.items
    .map((item) => {
      const total = money(item.totals.line_total, minor) + money(item.totals.line_total_tax, minor);
      const detail = item.variation.map((v) => escapeHtml(decode(v.value))).join(" · ");
      const max = item.quantity_limits?.maximum ?? 10;
      const name = escapeHtml(decode(item.name));
      const img = item.images[0];
      return `
        <li class="flex gap-4 py-5" data-key="${item.key}">
          <a href="${item.permalink}" tabindex="-1" aria-hidden="true" class="relative block h-24 w-[4.5rem] shrink-0 overflow-hidden bg-surface">
            ${img ? `<img src="${img.thumbnail}" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy">` : ""}
          </a>
          <div class="min-w-0 flex-1">
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <a href="${item.permalink}" class="font-normal">${name}</a>
                ${detail ? `<p class="mt-0.5 text-sm text-muted">${detail}</p>` : ""}
              </div>
              <p class="shrink-0 font-normal tabular-nums">${formatPrice(total)}</p>
            </div>
            <div class="mt-3 flex items-center justify-between gap-3">
              <div role="group" aria-label="${name} mennyisége" class="inline-flex items-stretch border border-[color-mix(in_srgb,var(--fg)_45%,transparent)]">
                <button type="button" data-qty="-1" ${item.quantity <= 1 ? "disabled" : ""} aria-label="Mennyiség csökkentése" class="grid h-9 w-8 place-items-center transition-opacity disabled:opacity-25">−</button>
                <span aria-live="polite" class="grid w-6 place-items-center text-[0.8125rem] tabular-nums">${item.quantity}</span>
                <button type="button" data-qty="1" ${item.quantity >= max ? "disabled" : ""} aria-label="Mennyiség növelése" class="grid h-9 w-8 place-items-center transition-opacity disabled:opacity-25">+</button>
              </div>
              <button type="button" data-remove aria-label="${name} eltávolítása a kosárból" class="link-line py-2 text-sm text-muted hover:text-fg">Eltávolítás</button>
            </div>
          </div>
        </li>`;
    })
    .join("");

  body.innerHTML = `
    <div class="flex-1 overflow-y-auto px-5 pb-5" data-lenis-prevent>
      ${meter}
      <ul class="divide-y divide-line border-y border-line">${lines}</ul>
      <p class="field-error mt-4 text-sm" data-drawer-error role="alert" hidden></p>
    </div>
    <div class="shrink-0 border-t border-line px-5 pb-5 pt-4">
      <dl class="space-y-2.5 text-[0.9375rem]">
        <div class="flex justify-between gap-4"><dt class="text-muted">Részösszeg</dt><dd class="tabular-nums">${formatPrice(subtotal)}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-muted">Szállítás</dt><dd>a pénztárban választod</dd></div>
      </dl>
      <div class="mt-5 grid gap-2.5">
        <a href="${mono().urls.checkout}" class="btn btn-primary">Tovább a pénztárhoz</a>
        <a href="${mono().urls.cart}" class="btn btn-outline">Kosár megtekintése</a>
      </div>
    </div>`;
}

function showError(message: string) {
  const el = drawer?.querySelector<HTMLElement>("[data-drawer-error]");
  if (el) {
    el.textContent = message;
    el.hidden = false;
  }
}

function load(): Promise<StoreCart> {
  fresh ??= api("cart").catch((error) => {
    fresh = null;
    throw error;
  });
  return fresh;
}

async function run(task: () => Promise<StoreCart>, queue = false) {
  if (busy && !queue) return;
  while (busy) await new Promise((r) => setTimeout(r, 60));
  busy = true;
  drawer?.setAttribute("aria-busy", "true");
  try {
    cart = await task();
    render();
  } catch (error) {
    showError((error as Error).message);
  } finally {
    busy = false;
    drawer?.removeAttribute("aria-busy");
  }
}

function openDrawer() {
  if (!drawer || drawer.open) return;
  drawer.showModal();
  lockScroll();
  window.dispatchEvent(new CustomEvent("mono:cart-state", { detail: { open: true } }));
  if (!cart) void run(load, true);
}

function closeDrawer() {
  if (drawer?.open) drawer.close();
}

if (drawer) {
  drawer.addEventListener("close", () => {
    unlockScroll();
    window.dispatchEvent(new CustomEvent("mono:cart-state", { detail: { open: false } }));
  });
  drawer.addEventListener("click", (event) => {
    const target = event.target as HTMLElement;
    if (target === drawer || target.closest("[data-drawer-close]")) return closeDrawer();
    const line = target.closest<HTMLElement>("[data-key]");
    if (!line || !cart) return;
    const key = line.dataset.key!;
    const item = cart.items.find((i) => i.key === key);
    if (!item) return;
    const step = target.closest<HTMLElement>("[data-qty]");
    if (step) void run(async () => (await load(), api("cart/update-item", { key, quantity: item.quantity + Number(step.dataset.qty) })));
    if (target.closest("[data-remove]")) void run(async () => (await load(), api("cart/remove-item", { key })));
  });
}

document.querySelectorAll("[data-cart-open]").forEach((el) =>
  el.addEventListener("click", (event) => {
    if (!drawer) return; // JS nélkül / fiók nélkül marad a kosároldal hivatkozása
    event.preventDefault();
    openDrawer();
  }),
);

window.addEventListener("mono:open-cart", openDrawer);

async function add(id: number, quantity: number) {
  openDrawer();
  await run(async () => {
    await load();
    return api("cart/add-item", { id, quantity });
  }, true);
  document.body.dispatchEvent(new Event("wc_fragment_refresh"));
}

window.addEventListener("mono:add", (e) => {
  const { id, quantity } = (e as CustomEvent<{ id: number; quantity: number }>).detail;
  void add(id, quantity);
});

/* ───────────── Kosárba gombok és vásárlópanel ───────────── */

// <button data-mono-add="123"> – egy kattintás, 1 db (csempék, landingek)
document.addEventListener("click", (event) => {
  const button = (event.target as HTMLElement).closest<HTMLElement>("[data-mono-add]");
  if (!button || !drawer) return;
  event.preventDefault();
  void add(Number(button.dataset.monoAdd), 1);
});

// <form data-purchase> – kiszerelés + mennyiség + kosárba (termékoldal, páros)
document.querySelectorAll<HTMLFormElement>("form[data-purchase]").forEach((form) => {
  const qtyInput = form.querySelector<HTMLInputElement>("[data-qty-input]");
  const qtyLabel = form.querySelector<HTMLElement>("[data-qty-value]");
  const max = Number(qtyInput?.max || 10);
  const priceEl = document.querySelector<HTMLElement>("[data-variant-price]");
  const setQty = (q: number) => {
    if (!qtyInput || !qtyLabel) return;
    const next = Math.min(max, Math.max(1, q));
    qtyInput.value = String(next);
    qtyLabel.textContent = String(next);
    form.querySelector<HTMLButtonElement>("[data-step='-1']")!.disabled = next <= 1;
    form.querySelector<HTMLButtonElement>("[data-step='1']")!.disabled = next >= max;
  };
  form.querySelectorAll<HTMLButtonElement>("[data-step]").forEach((b) =>
    b.addEventListener("click", () => setQty(Number(qtyInput?.value ?? 1) + Number(b.dataset.step))),
  );
  form.querySelectorAll<HTMLInputElement>("input[name='add-to-cart'][type='radio']").forEach((radio) =>
    radio.addEventListener("change", () => {
      if (priceEl && radio.dataset.price) priceEl.textContent = formatPrice(Number(radio.dataset.price));
      const label = document.querySelector<HTMLElement>("[data-variant-size]");
      if (label && radio.dataset.size) label.textContent = radio.dataset.size;
    }),
  );
  form.addEventListener("submit", (event) => {
    if (!drawer) return; // JS-hiba esetén a WooCommerce hagyományos űrlapküldése marad
    event.preventDefault();
    const chosen = form.querySelector<HTMLInputElement>("input[name='add-to-cart']:checked");
    const id = Number(chosen?.value ?? form.dataset.purchase);
    void add(id, Number(qtyInput?.value ?? 1));
  });
});

/* ───────────── Termékgaléria: 3D ↔ képek ───────────── */

document.querySelectorAll<HTMLElement>("[data-gallery]").forEach((gallery) => {
  const viewer = gallery.querySelector<HTMLElement>("[data-mono-viewer]");
  const photo = gallery.querySelector<HTMLImageElement>("[data-gallery-photo]");
  const buttons = gallery.querySelectorAll<HTMLButtonElement>("[data-gallery-item]");
  buttons.forEach((button) =>
    button.addEventListener("click", () => {
      const src = button.dataset.src;
      buttons.forEach((b) => b.setAttribute("aria-pressed", String(b === button)));
      if (!photo) return;
      if (!src) {
        photo.hidden = true;
        viewer?.classList.remove("invisible");
        return;
      }
      photo.src = src;
      photo.alt = button.dataset.alt ?? "";
      photo.hidden = false;
      photo.classList.remove("fade");
      void photo.offsetWidth;
      photo.classList.add("fade");
      viewer?.classList.add("invisible");
    }),
  );
});

/* ───────────── Kosároldal / pénztár: a WooCommerce saját frissítései után ───────────── */

document.body.addEventListener("added_to_cart", () => (cart = null));
