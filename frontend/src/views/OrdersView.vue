<!-- The orders of the signed-in user. Without an account it says how an order gets here. -->
<template>
  <div class="wide orders">
    <h1>Orders</h1>

    <template v-if="!auth.user">
      <p>{{ DEMO ? "An order you place shows up here. No account is needed: the shop makes a guest one for you on the way." : "Log in to see your orders." }}</p>
      <div class="ways">
        <RouterLink class="btn" :to="DEMO ? { name: 'products' } : { name: 'login' }">{{ DEMO ? "See all products" : "Log in" }}</RouterLink>
        <button v-if="DEMO" class="btn btn-plain" :disabled="working" @click="enter">Open a guest account with a sample order</button>
      </div>
      <p v-if="failed" class="failed" role="alert">{{ failed }}</p>
    </template>

    <p v-else-if="failed" class="failed" role="alert">{{ failed }} <button class="text-button" @click="load">Try again</button></p>

    <template v-else-if="orders">
      <ul v-if="orders.length" class="list">
        <li v-for="order in orders" :key="order.id">
          <div class="when">
            <h2>
              <RouterLink :to="{ name: 'order', params: { id: order.id } }">Order {{ order.id }}</RouterLink>
            </h2>
            <p>{{ day(order.created_at) }}</p>
            <p v-if="order.sample">Sample order that came with the guest account</p>
          </div>
          <div class="wall"><ProductPicture v-for="line in order.lines.slice(0, 5)" :key="line.product.id" :path="line.product.thumbnail" /></div>
          <p class="sum"><Price :amount="order.total" /><span>{{ pieces(order) }}</span></p>
          <button class="btn btn-plain" @click="again(order)">Order again</button>
        </li>
      </ul>
      <template v-else>
        <p>You have not ordered anything yet.</p>
        <RouterLink class="btn" :to="{ name: 'products' }">See all products</RouterLink>
      </template>
      <p v-if="DEMO" class="leave">You are a guest. The account and its orders are deleted tonight. <button class="text-button" @click="auth.logout()">Leave the account now</button></p>
      <p v-else class="leave"><button class="text-button" @click="auth.logout()">Log out</button></p>
    </template>
    <p v-else role="status">Looking for your orders</p>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { RouterLink } from "vue-router";
import Price from "@/components/Price.vue";
import ProductPicture from "@/components/ProductPicture.vue";
import { api, day, DEMO } from "@/api";
import { useAuthStore } from "@/stores/auth";
import { useCart } from "@/stores/cart";

const auth = useAuthStore();
const cart = useCart();
const orders = ref(null);
const failed = ref("");
const working = ref(false);

function pieces(order) {
  const number = order.lines.reduce((sum, line) => sum + line.quantity, 0);
  return `${number} ${number === 1 ? "piece" : "pieces"}`;
}

async function load() {
  failed.value = "";
  try {
    orders.value = await api("/orders");
  } catch (error) {
    failed.value = error.message;
  }
}

async function enter() {
  working.value = true;
  failed.value = "";
  try {
    await auth.signIn("/demo/login");
    await load();
  } catch (error) {
    failed.value = error.message;
  }
  working.value = false;
}

async function again(order) {
  for (const line of order.lines) await cart.add(line.product, line.quantity);
  cart.open = true;
}

if (auth.user) load();
</script>

<style scoped>
.orders {
  display: grid;
  justify-items: start;
  gap: 16px;
  padding-block: clamp(20px, 2.4vw, 32px) clamp(40px, 5vw, 72px);
}
.orders > p {
  max-width: 62ch;
}
.ways {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}
.list {
  width: 100%;
  border-top: 2px solid var(--ink);
}
.list li {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto 150px auto;
  align-items: center;
  gap: 12px 28px;
  padding: 16px 0;
  border-bottom: 1px solid var(--line);
}
.list h2 {
  font-size: 1.25rem;
}
.list h2 a {
  text-decoration: underline;
  text-decoration-color: var(--red-text);
  text-decoration-thickness: 2px;
  text-underline-offset: 5px;
}
.when p,
.sum span:last-child {
  color: var(--soft);
  font-size: 0.9375rem;
}
.wall {
  display: flex;
  background: var(--wall);
  border-bottom: 5px solid var(--rail);
}
.wall img {
  width: 72px;
  height: 72px;
}
.sum {
  display: grid;
  gap: 4px;
  justify-items: end;
  font-size: 1.5rem;
}
.failed {
  color: var(--red-text);
  font-weight: 650;
}
.leave {
  margin-top: 6px;
  color: var(--soft);
}
@media (max-width: 860px) {
  .list li {
    grid-template-columns: minmax(0, 1fr) auto;
  }
  .wall {
    grid-row: 2;
    justify-self: start;
    max-width: 100%;
    overflow: hidden;
  }
  .wall img {
    width: 60px;
    height: 60px;
  }
  .list .btn {
    grid-row: 2;
    padding-inline: 14px;
  }
}
@media (max-width: 480px) {
  .wall img:nth-child(n + 4) {
    display: none;
  }
}
</style>
