/* Light or dark. Without a choice the page follows the device; public/theme.js puts a saved choice on before the first paint. */
import { ref } from "vue";

const device = matchMedia("(prefers-color-scheme: dark)");
const chosen = () => document.documentElement.dataset.theme ?? (device.matches ? "dark" : "light");

export const theme = ref(chosen());
device.addEventListener("change", () => (theme.value = chosen()));

export function switchTheme() {
  theme.value = theme.value === "dark" ? "light" : "dark";
  document.documentElement.dataset.theme = theme.value;
  try {
    localStorage.setItem("themeMode", theme.value);
  } catch {
    /* Storage can be closed. The choice then lasts as long as the page. */
  }
}
