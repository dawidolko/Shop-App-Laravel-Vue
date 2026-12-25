<!-- The cart: the chosen products, their number and the sum. In the demo one click makes the order. -->
<template>
  <div class="cart-page">
    <h1 class="page-title">Cart</h1>
    <template v-if="cart.items.length > 0">
      <ul class="lines">
        <li v-for="item in cart.items" :key="item.id" class="line">
          <img :src="picture(item.thumbnail)" alt="" width="96" height="96" class="line-picture" />
          <div class="line-name">
            <h2>
              <RouterLink :to="{ name: 'product', params: { id: item.id } }">{{ item.title }}</RouterLink>
            </h2>
            <p>
              {{ money(item.final_price) }}
              <s v-if="item.final_price < item.price" class="old-price">{{ money(item.price) }}</s>
            </p>
            <p v-if="item.pivot.quantity >= item.stock" class="line-stock">That is all we have in stock.</p>
          </div>
          <div class="stepper line-quantity">
            <button :aria-label="`One less: ${item.title}`" :disabled="item.pivot.quantity < 2" @click="cart.setQuantity(item, item.pivot.quantity - 1)">
              &minus;
            </button>
            <input
              type="number"
              :value="item.pivot.quantity"
              :max="item.stock"
              min="1"
              :aria-label="`Quantity: ${item.title}`"
              @change="typed(item, $event.target)" />
            <button
              class="plus-btn"
              :aria-label="`One more: ${item.title}`"
              :disabled="item.pivot.quantity >= item.stock"
              @click="cart.setQuantity(item, item.pivot.quantity + 1)">
              +
            </button>
          </div>
          <p class="line-sum">{{ money(item.final_price * item.pivot.quantity) }}</p>
          <button class="line-remove" :aria-label="`Remove: ${item.title}`" @click="cart.remove(item)">Remove</button>
        </li>
      </ul>
      <div class="total-section">
        <h2>Total <span>{{ money(cart.total) }}</span></h2>
        <p v-if="DEMO">One click makes the order. Nothing is charged and no address is needed.</p>
        <button class="btn buy-btn" :disabled="buying" @click="buy">Buy now</button>
      </div>
    </template>
    <template v-else>
      <p class="empty">Your cart is empty.</p>
      <RouterLink class="btn" to="/">See the products</RouterLink>
    </template>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { RouterLink, useRouter } from "vue-router";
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
.cart-page {
  max-width: 900px;
}
.lines {
  margin: 0;
  padding: 0;
  list-style: none;
  border-top: 1px solid #d4d4d4;
}
.line {
  display: grid;
  grid-template-columns: 96px minmax(0, 1fr) auto 110px auto;
  gap: 8px 24px;
  align-items: center;
  padding: 16px 0;
  border-bottom: 1px solid #d4d4d4;
}
.line-picture {
  width: 96px;
  height: 96px;
  object-fit: cover;
}
.line h2 {
  margin: 0 0 2px;
  font-size: 1.0625rem;
  overflow-wrap: break-word;
}
.line h2 a:hover {
  text-decoration: underline;
}
.line p {
  margin: 0;
}
.line .line-stock {
  color: #a11616;
  font-size: 0.9375rem;
}
.line-sum {
  font-weight: 700;
  text-align: right;
}
.line-remove {
  padding: 10px 0;
  color: #a11616;
  text-decoration: underline;
}
.line-remove:hover {
  text-decoration: none;
}
.total-section {
  margin: 24px 0 0 auto;
  max-width: 360px;
}
.total-section h2 {
  display: flex;
  justify-content: space-between;
  margin: 0 0 8px;
  font-size: 1.375rem;
}
.total-section p {
  margin: 0 0 16px;
  color: #525252;
}
.buy-btn {
  width: 100%;
}
.empty {
  margin: 0 0 16px;
}
@media (max-width: 720px) {
  .line {
    grid-template-columns: 72px minmax(0, 1fr) auto;
    gap: 8px 14px;
  }
  .line-picture {
    width: 72px;
    height: 72px;
  }
  .line-name {
    grid-column: 2 / -1;
  }
  .line-quantity {
    grid-column: 1 / 3;
    justify-self: start;
  }
  .line-sum {
    grid-row: 2;
    grid-column: 3;
  }
  .line-remove {
    grid-column: 1 / -1;
    justify-self: start;
    padding: 4px 0;
  }
  .total-section {
    max-width: none;
  }
}
</style>
