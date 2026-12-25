/*
 * The basket: on the server for a signed-in user, in localStorage for everyone else. A basket filled before signing in
 * moves to the account.
 */
import { defineStore } from "pinia";
import { api } from "@/api";
import { useAuthStore } from "@/stores/auth";
import { useMessage } from "@/stores/message";

const readGuest = () => JSON.parse(localStorage.getItem("guestCart") || "[]");
const writeGuest = (lines) => localStorage.setItem("guestCart", JSON.stringify(lines));

export const useCart = defineStore("cart", {
  state: () => ({ items: [] }),
  getters: {
    count: (state) => state.items.reduce((sum, item) => sum + item.pivot.quantity, 0),
    total: (state) => state.items.reduce((sum, item) => sum + item.final_price * item.pivot.quantity, 0),
  },
  actions: {
    async load() {
      if (useAuthStore().user) {
        this.items = await api("/cart");
        return;
      }
      const lines = readGuest();
      const products = lines.length ? await api("/products") : [];
      this.items = products.flatMap((product) => {
        const line = lines.find((one) => one.product_id === product.id);
        return line ? [{ ...product, pivot: { quantity: line.quantity } }] : [];
      });
    },
    async add(product, quantity = 1) {
      await this.attempt("Added successfully", async () => {
        if (useAuthStore().user) return api("/cart/add", { body: { product_id: product.id, quantity } });
        const lines = readGuest();
        const line = lines.find((one) => one.product_id === product.id);
        if ((line?.quantity ?? 0) + quantity > product.stock) throw new Error("No more products available");
        if (line) line.quantity += quantity;
        else lines.push({ product_id: product.id, quantity });
        writeGuest(lines);
      });
    },
    async setQuantity(product, quantity) {
      await this.attempt("", async () => {
        if (!Number.isInteger(quantity) || quantity < 1) throw new Error("Choose at least one piece");
        if (quantity > product.stock) throw new Error("Cannot exceed available stock");
        if (useAuthStore().user) return api("/cart/update-quantity", { body: { product_id: product.id, quantity } });
        writeGuest(readGuest().map((line) => (line.product_id === product.id ? { ...line, quantity } : line)));
      });
    },
    async remove(product) {
      await this.attempt("Item removed successfully!", async () => {
        if (useAuthStore().user) return api(`/cart/${product.id}`, { method: "DELETE" });
        writeGuest(readGuest().filter((line) => line.product_id !== product.id));
      });
    },
    async attempt(done, change) {
      const message = useMessage();
      try {
        await change();
        if (done) message.success(done);
      } catch (error) {
        message.error(error.message);
      }
      await this.load().catch(() => {});
    },
    async takeGuestCart() {
      for (const line of readGuest()) await api("/cart/add", { body: line }).catch(() => {});
      localStorage.removeItem("guestCart");
      await this.load();
    },
  },
});
