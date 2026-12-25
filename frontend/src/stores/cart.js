/*
 * The basket: on the server for a signed-in user, in localStorage for everyone else. A basket filled before signing in
 * moves to the account. Changes wait for each other, so that quick clicks add up, and the lines on the screen change at
 * once; when the server refuses a change, the basket is read again. A basket that could not be read is read before the
 * next change, or that change would write over what is in it. The store also knows the ways of delivery, whether
 * the drawer is open and the department of the product on the screen.
 */
import { defineStore } from "pinia";
import { api } from "@/api";
import { deliveryCost } from "@/shelf";
import { useAuthStore } from "@/stores/auth";
import { useMessage } from "@/stores/message";

function readGuest() {
  try {
    const lines = JSON.parse(localStorage.getItem("guestCart") || "[]");
    return Array.isArray(lines) ? lines.filter((line) => Number.isInteger(line?.product_id) && line.quantity > 0) : [];
  } catch {
    return [];
  }
}

let queue = Promise.resolve();

export const useCart = defineStore("cart", {
  state: () => ({ items: [], ways: [], way: "courier", open: false, failed: "", department: "" }),
  getters: {
    count: (state) => state.items.reduce((sum, item) => sum + item.pivot.quantity, 0),
    total: (state) => state.items.reduce((sum, item) => sum + item.final_price * item.pivot.quantity, 0),
    chosenWay: (state) => state.ways.find((one) => one.key === state.way) ?? state.ways[0],
    delivery() {
      return this.chosenWay && this.items.length ? deliveryCost(this.chosenWay, this.total) : 0;
    },
    pieces: (state) => (id) => state.items.find((item) => item.id === id)?.pivot.quantity ?? 0,
  },
  actions: {
    async load() {
      try {
        await this.read();
        this.failed = "";
      } catch (error) {
        this.failed = error.message;
        throw error;
      }
    },
    async read() {
      if (useAuthStore().user) {
        this.items = await api("/cart");
        return;
      }
      const lines = readGuest();
      const products = lines.length ? await api(`/products?ids=${lines.map((line) => line.product_id).join(",")}`) : [];
      this.items = products.map((product) => ({
        ...product,
        pivot: { quantity: Math.min(lines.find((line) => line.product_id === product.id).quantity, product.stock) },
      }));
    },
    async loadWays() {
      if (!this.ways.length) this.ways = await api("/delivery").catch(() => []);
    },
    add(product, quantity = 1) {
      return this.change(async () => {
        const already = this.pieces(product.id);
        const wanted = already + quantity;
        if (wanted > product.stock) throw new Error(`Only ${product.stock} in stock${already ? `, and ${already === product.stock ? "all of them are" : `${already} of them ${already === 1 ? "is" : "are"}`} in your cart` : ""}.`);
        this.put(product, wanted);
        if (useAuthStore().user) await api("/cart/add", { body: { product_id: product.id, quantity } });
      });
    },
    setQuantity(product, quantity) {
      return this.change(async () => {
        if (!Number.isInteger(quantity) || quantity < 1) throw new Error("Choose at least one piece.");
        if (quantity > product.stock) throw new Error(`Only ${product.stock} in stock.`);
        this.put(product, quantity);
        if (useAuthStore().user) await api("/cart/update-quantity", { body: { product_id: product.id, quantity } });
      });
    },
    remove(product) {
      const quantity = this.pieces(product.id);
      return this.change(async () => {
        this.items = this.items.filter((item) => item.id !== product.id);
        this.keep();
        if (useAuthStore().user) await api(`/cart/${product.id}`, { method: "DELETE" });
        useMessage().success(`${product.title} is out of the cart.`, { text: "Put it back", act: () => this.add(product, quantity) });
      });
    },
    put(product, quantity) {
      const line = this.items.find((item) => item.id === product.id);
      if (line) line.pivot.quantity = quantity;
      else this.items.push({ ...product, pivot: { quantity } });
      this.keep();
    },
    keep() {
      if (useAuthStore().user) return;
      localStorage.setItem("guestCart", JSON.stringify(this.items.map((item) => ({ product_id: item.id, quantity: item.pivot.quantity }))));
    },
    change(work) {
      queue = queue.then(async () => {
        try {
          if (this.failed) await this.load();
          await work();
          return true;
        } catch (error) {
          useMessage().error(error.message);
          await this.load().catch(() => {});
          return false;
        }
      });
      return queue;
    },
    async takeGuestCart() {
      for (const line of readGuest()) await api("/cart/add", { body: line }).catch(() => {});
      localStorage.removeItem("guestCart");
      await this.load();
    },
  },
});
