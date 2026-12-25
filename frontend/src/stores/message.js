/* The one message box of the application (components/MessageBox.vue). */
import { defineStore } from "pinia";

export const useMessage = defineStore("message", {
  state: () => ({ text: "", type: "success" }),
  actions: {
    success(text) {
      this.$patch({ text, type: "success" });
    },
    error(text) {
      this.$patch({ text, type: "error" });
    },
    close() {
      this.text = "";
    },
  },
});
