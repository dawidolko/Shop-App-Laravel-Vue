/* Who is signed in. The token stays in localStorage and the user is asked for once in a visit. */
import { defineStore } from "pinia";
import { api, DEMO } from "@/api";
import { useCart } from "@/stores/cart";
import { useMessage } from "@/stores/message";

export const useAuthStore = defineStore("authStore", {
  state: () => ({ user: null, asked: false, errors: {} }),
  actions: {
    async getUser() {
      if (this.asked) return;
      this.asked = true;
      if (localStorage.getItem("token")) this.user = await api("/user").catch((error) => this.later(error));
      await useCart().load().catch(() => {});
    },
    /* A server that is away for a moment does not sign anybody out: the next page asks again. */
    later(error) {
      this.asked = error.status === 401;
      return null;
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
      useMessage().success(DEMO ? "You left the guest account." : "You are logged out.");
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
