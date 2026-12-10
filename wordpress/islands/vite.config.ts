import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";
import { fileURLToPath } from "node:url";

const here = (p: string) => fileURLToPath(new URL(p, import.meta.url));
const shim = (name: string) => here(`./src/shims/${name}`);

/**
 * A demó (../../src) React-komponenseiből épülő „szigetek” a WordPress-témához.
 * A Next.js-függő és a kereskedelmi modulokat WordPress-es változatra cseréljük,
 * így a 3D és a termékutazás kódja változtatás nélkül, egy forrásból fut.
 */
export default defineConfig({
  plugins: [react()],
  base: "./",
  define: { "process.env.NEXT_PUBLIC_BASE_PATH": "undefined" },
  resolve: {
    dedupe: ["react", "react-dom", "three"],
    alias: [
      { find: /^@\/lib\/commerce\/catalog$/, replacement: shim("catalog.ts") },
      { find: /^@\/lib\/commerce\/cart-store$/, replacement: shim("cart-store.ts") },
      { find: /^@\/components\/site\/SiteShell$/, replacement: shim("shell.ts") },
      { find: /^@\/lib\/asset$/, replacement: shim("asset.ts") },
      { find: /^@\/app\/fonts$/, replacement: shim("fonts.ts") },
      { find: /^next\/link$/, replacement: shim("link.tsx") },
      { find: /^next\/dynamic$/, replacement: shim("dynamic.tsx") },
      { find: /^@\//, replacement: here("../../src/") },
    ],
  },
  build: {
    outDir: "../mono-theme/assets/islands",
    emptyOutDir: true,
    manifest: false,
    rollupOptions: {
      input: {
        site: here("src/site.ts"),
        journey: here("src/journey.tsx"),
        viewer: here("src/viewer.tsx"),
      },
      output: {
        entryFileNames: "[name].js",
        chunkFileNames: "chunks/[name]-[hash].js",
        assetFileNames: "assets/[name]-[hash][extname]",
      },
    },
  },
});
