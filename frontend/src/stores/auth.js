/* Who is signed in. The token stays in localStorage and the user is asked for once in a visit. */
import { defineStore } from "pinia";
import { api } from "@/api";
import { useCart } from "@/stores/cart";

export const useAuthStore = defineStore("authStore", {
  state: () => ({ user: null, asked: false, errors: {} }),
  actions: {
    async getUser() {
      if (this.asked) return;
      this.asked = true;
      if (localStorage.getItem("token")) this.user = await api("/user").catch(() => null);
      await useCart().load().catch(() => {});
    },
    async signIn(path, fields = {}) {
      this.errors = {};
      try {
        const data = await api(path, { body: fields });
        localStorage.setItem("token", data.token);
        this.user = data.user;
      } catch (error) {
        this.errors = error.fields ?? {};
        throw error;
      }
      await useCart().takeGuestCart();
    },
    async logout() {
      await api("/logout", { method: "POST" }).catch(() => {});
      this.forget();
      this.router.push({ name: "home" });
    },
    forget() {
      localStorage.removeItem("token");
      this.user = null;
      this.errors = {};
      useCart().items = [];
    },
  },
});
