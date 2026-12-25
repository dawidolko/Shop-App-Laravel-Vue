/* Starts the application: the styles, the stores, the pages and the way out when a session has ended. */
import "@fontsource-variable/archivo/wdth.css";
import "./assets/styles/main.css";

import { createApp, markRaw } from "vue";
import { createPinia } from "pinia";

import App from "./App.vue";
import router from "./router";
import { useAuthStore } from "./stores/auth";

const app = createApp(App);
const pinia = createPinia();

pinia.use(({ store }) => {
  store.router = markRaw(router);
});

app.use(pinia);
app.use(router);

window.addEventListener("signed-out", () => useAuthStore().forget());

app.mount("#app");
