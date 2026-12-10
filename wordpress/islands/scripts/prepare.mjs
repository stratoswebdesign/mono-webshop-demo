// A demó globals.css-ét a téma Tailwind-buildjébe emeli (az első @import nélkül,
// mert a forrásfájlokat itt mi soroljuk fel), és a betűfájlokat a témába másolja.
import { readFileSync, writeFileSync, mkdirSync, copyFileSync, readdirSync } from "node:fs";

const here = (p) => new URL(p, import.meta.url);
mkdirSync(here("../src/generated/"), { recursive: true });
const css = readFileSync(here("../../../src/app/globals.css"), "utf8").replace(/^@import "tailwindcss";\s*/m, "");
writeFileSync(here("../src/generated/globals.css"), `/* GENERÁLT – forrás: src/app/globals.css (npm run build) */\n${css}`);

const fonts = here("../../mono-theme/assets/fonts/");
mkdirSync(fonts, { recursive: true });
for (const [pkg, pattern] of [
  ["outfit", /^outfit-latin(-ext)?-(300|400|500)-normal\.woff2$/],
  ["cormorant-garamond", /^cormorant-garamond-latin(-ext)?-(300|400)-(normal|italic)\.woff2$/],
]) {
  const dir = here(`../node_modules/@fontsource/${pkg}/files/`);
  for (const f of readdirSync(dir)) if (pattern.test(f)) copyFileSync(new URL(f, dir), new URL(f, fonts));
}
console.log("prepare: kész");
