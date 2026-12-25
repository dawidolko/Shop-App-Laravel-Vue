import { fileURLToPath, URL } from "node:url";

import { defineConfig, loadEnv } from "vite";
import vue from "@vitejs/plugin-vue";

/*
 * VITE_DEMO=true builds the public demo: the contact details and the checkout with its card form are left out of the
 * files, not only hidden.
 */
const inDemo = loadEnv(process.env.NODE_ENV ?? "", ".").VITE_DEMO === "true";
const off = { "@/company": "./src/company.demo.js", "@/views/components/Checkout.vue": "./src/views/ErrorView.vue" };
const demoAliases = Object.entries(off).map(([find, file]) => [find, fileURLToPath(new URL(file, import.meta.url))]);

/* VITE_API_TARGET is where Laravel runs in development; the default is the name it has in .tools/docker. */
export default defineConfig({
  plugins: [vue()],
  resolve: {
    alias: {
      ...(inDemo && Object.fromEntries(demoAliases)),
      "@": fileURLToPath(new URL("./src", import.meta.url)),
    },
  },
  server: {
    proxy: {
      "/storage": { target: process.env.VITE_API_TARGET ?? "http://backend:80", changeOrigin: true },
      "/api": {
        target: process.env.VITE_API_TARGET ?? "http://backend:80",
        changeOrigin: true,
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
        },
      },
    },
  },
});
