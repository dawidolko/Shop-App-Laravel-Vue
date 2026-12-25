<template>
  <div class="cart-container">
    <h1 style="text-align: center; font-size: 3rem; margin-top: 50px">Cart</h1>
    <table class="cart-table" v-if="cart.items.length > 0">
      <thead>
        <tr>
          <th class="narrow-hide">Image</th>
          <th>Name</th>
          <th>Price</th>
          <th>Quantity</th>
          <th class="hide">Stock</th>
          <th class="hide">Subtotal</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in cart.items" :key="item.id">
          <td class="narrow-hide">
            <img :src="picture(item.thumbnail)" alt="" class="cart-item-image" />
          </td>
          <td>{{ item.title }}</td>
          <td>{{ money(item.final_price) }}</td>
          <td>
            <div class="quantity-cell">
              <button
                class="quantity-btn minus-btn"
                :aria-label="`One less: ${item.title}`"
                :disabled="item.pivot.quantity < 2"
                @click="cart.setQuantity(item, item.pivot.quantity - 1)">
                -
              </button>
              <input
                type="number"
                :value="item.pivot.quantity"
                :max="item.stock"
                min="1"
                :aria-label="`Quantity: ${item.title}`"
                @change="typed(item, $event.target)" />
              <button
                class="quantity-btn plus-btn"
                :aria-label="`One more: ${item.title}`"
                @click="cart.setQuantity(item, item.pivot.quantity + 1)">
                +
              </button>
            </div>
          </td>
          <td class="hide">{{ item.stock }}</td>
          <td class="hide">{{ money(item.final_price * item.pivot.quantity) }}</td>
          <td>
            <button class="remove-btn" :aria-label="`Remove: ${item.title}`" @click="cart.remove(item)">Remove</button>
          </td>
        </tr>
      </tbody>
    </table>
    <p style="text-align: center; font-size: 2rem" v-else>Your cart is empty.</p>
    <template v-if="cart.items.length > 0">
      <div class="total-section">
        <h2>Total: {{ money(cart.total) }}</h2>
      </div>
      <div class="buy-section">
        <p v-if="DEMO" class="buy-note">One click makes the order. Nothing is charged and no address is needed.</p>
        <button class="buy-btn" :disabled="buying" @click="buy">Buy Now</button>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";
import { useCart } from "@/stores/cart";
import { useMessage } from "@/stores/message";
import { api, DEMO, money, picture } from "@/api";

const router = useRouter();
const auth = useAuthStore();
const cart = useCart();
const message = useMessage();
const buying = ref(false);

async function typed(item, field) {
  await cart.setQuantity(item, field.valueAsNumber);
  field.value = cart.items.find((one) => one.id === item.id)?.pivot.quantity;
}

async function buy() {
  if (!DEMO) {
    if (auth.user) router.push({ name: "checkout" });
    else message.error("You must be logged in to purchase");
    return;
  }
  buying.value = true;
  try {
    if (!auth.user) await auth.signIn("/demo/login");
    await api("/cart/buy", { method: "POST" });
    await cart.load();
    await router.push({ name: "mypanel" });
    message.success("Order placed. This is a demo, so nothing was charged and nothing will be sent.");
  } catch (error) {
    message.error(error.message);
  }
  buying.value = false;
}
</script>

<style scoped>
.cart-container {
  padding: 0 12px 24px;
  font-family: Arial, sans-serif;
}

/*
 * Margin for wider screens
 */
@media screen and (min-width: 910px) {
  .cart-container {
    margin-left: 300px;
  }
}

/*
 * Example table width change for screens below 900px
 */
@media screen and (max-width: 900px) {
  .cart-table {
    width: auto;
  }
}

/*
 * Hide .hide columns on screens below 920px
 */
@media screen and (max-width: 920px) {
  .hide {
    display: none;
  }
}

.cart-table {
  border-collapse: collapse;
  margin-bottom: 20px;
}
.cart-table th,
.cart-table td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: left;
}
.cart-item-image {
  width: 80px;
  height: auto;
  object-fit: cover;
  border-radius: 4px;
}
.quantity-cell {
  display: flex;
  align-items: center;
  gap: 5px;
}
.cart-table input[type="number"] {
  padding: 2px;
  text-align: center;
}
.quantity-btn {
  background-color: #28a745;
  color: #fff;
  border: none;
  padding: 6px 10px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: bold;
}
.quantity-btn:hover {
  background-color: #218838;
}
.remove-btn {
  background-color: #f44336;
  color: #fff;
  border: none;
  padding: 8px 12px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: 600;
}
.remove-btn:hover {
  background-color: red;
}
.cart-table input[type="number"] {
  width: 64px;
}
@media screen and (max-width: 640px) {
  .narrow-hide {
    display: none;
  }
  .cart-table th,
  .cart-table td {
    padding: 8px 6px;
  }
  .cart-table input[type="number"] {
    width: 40px;
  }
}
.quantity-btn:disabled,
.buy-btn:disabled {
  opacity: 0.5;
  cursor: default;
}
.buy-note {
  margin-bottom: 8px;
}
.total-section {
  margin-top: 30px;
  text-align: right;
  font-size: 1.2rem;
  font-weight: bold;
}
.buy-section {
  margin-top: 20px;
  text-align: right;
}
.buy-btn {
  background-color: #000000;
  color: #fff;
  padding: 8px 15px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-weight: 600;
}
.buy-btn:hover {
  background-color: #181919;
}
</style>
