// A dombornyomott vonal SVG-útvonalai a PHP-sablonoknak (inc/motif.json).
import { writeFileSync } from "node:fs";
import { fileURLToPath } from "node:url";
import { build } from "vite";

const out = await build({
  logLevel: "silent",
  configFile: false,
  build: {
    write: false,
    // fileURLToPath: a .pathname URL-kódolt marad, így szóközös vagy ~ jeles mappában nem található a fájl
    lib: { entry: fileURLToPath(new URL("../../../src/lib/motif.ts", import.meta.url)), formats: ["es"], fileName: "m" },
  },
});
const code = out[0].output[0].code;
const mod = await import(`data:text/javascript;base64,${Buffer.from(code).toString("base64")}`);
const data = {
  width: mod.MOTIF_WIDTH,
  height: mod.MOTIF_HEIGHT,
  path: mod.MOTIF_PATH,
  wideWidth: mod.MOTIF_WIDE_WIDTH,
  widePath: mod.MOTIF_WIDE_PATH,
};
writeFileSync(new URL("../../mono-theme/inc/motif.json", import.meta.url), JSON.stringify(data));
console.log("motif.json: kész");
