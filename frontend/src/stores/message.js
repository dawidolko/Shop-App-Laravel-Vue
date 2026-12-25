/* The one message box of the application (components/MessageBox.vue). A message may offer one action, such as "Show the cart". */
import { defineStore } from "pinia";

export const useMessage = defineStore("message", {
  state: () => ({ text: "", type: "success", action: null }),
  actions: {
    success(text, action = null) {
      this.$patch({ text, type: "success", action });
    },
    error(text) {
      this.$patch({ text, type: "error", action: null });
    },
    close() {
      this.text = "";
    },
  },
});
