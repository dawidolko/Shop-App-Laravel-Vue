<!--
  The checkout of the public demo, in one step: the way of delivery and the order. It has no field for a name, an address
  or a card, and it says why. Whoever is not signed in gets a guest account on the way.
-->
<template>
  <div class="wide checkout">
    <h1>Check out</h1>
    <template v-if="cart.items.length">
      <form @submit.prevent="order">
        <DeliveryChoice />
        <div class="asked">
          <h2>Address and payment</h2>
          <p>A real shop would ask for your address and your card here. This one is a demo: it asks for neither, charges nothing and sends nothing.</p>
        </div>
        <div>
          <p class="due">Together <Price :amount="cart.total + cart.delivery" /></p>
          <button class="btn" :disabled="working">{{ working ? "Placing the order" : "Place the sample order" }}</button>
          <p v-if="failed" class="failed" role="alert">{{ failed }}</p>
        </div>
      </form>
      <aside aria-labelledby="yours">
        <h2 id="yours">Your order</h2>
        <ul>
          <li v-for="item in cart.items" :key="item.id">
            <span class="wall"><ProductPicture :path="item.thumbnail" /></span>
            <span>{{ item.title }}<br /><span class="soft">{{ item.pivot.quantity }} at {{ money(item.final_price) }}</span></span>
            <strong>{{ money(item.final_price * item.pivot.quantity) }}</strong>
          </li>
        </ul>
        <Sums />
        <RouterLink class="link" :to="{ name: 'cart' }">Change the cart</RouterLink>
      </aside>
    </template>
    <EmptyCart v-else-if="!working" />
  </div>
</template>

<script setup>
import { ref } from "vue";
import { RouterLink, useRouter } from "vue-router";
import DeliveryChoice from "@/components/DeliveryChoice.vue";
import EmptyCart from "@/components/EmptyCart.vue";
import Price from "@/components/Price.vue";
import ProductPicture from "@/components/ProductPicture.vue";
import Sums from "@/components/Sums.vue";
import { api, money } from "@/api";
import { useAuthStore } from "@/stores/auth";
import { useCart } from "@/stores/cart";

const router = useRouter();
const auth = useAuthStore();
const cart = useCart();
const working = ref(false);
const failed = ref("");

async function order() {
  working.value = true;
  failed.value = "";
  try {
    if (!auth.user) await auth.signIn("/demo/login");
    const { order_id: id } = await api("/cart/buy", { body: { delivery: cart.way } });
    await router.push({ name: "order", params: { id }, query: { placed: "1" } });
    cart.items = [];
  } catch (error) {
    failed.value = error.message;
    working.value = false;
  }
}
</script>

<style scoped>
.checkout {
  display: grid;
  grid-template-columns: minmax(0, 720px) minmax(300px, 440px);
  justify-content: space-between;
  align-items: start;
  gap: 20px clamp(28px, 5vw, 84px);
  padding-block: clamp(20px, 2.4vw, 32px) clamp(40px, 5vw, 72px);
}
h1 {
  grid-column: 1 / -1;
}
h2 {
  font-size: 1.25rem;
}
form {
  display: grid;
  gap: 28px;
}
.asked p {
  max-width: 58ch;
  margin-top: 8px;
}
.due {
  display: none;
}
form .btn {
  min-width: min(100%, 300px);
}
.failed {
  margin-top: 12px;
  color: var(--red-text);
  font-weight: 650;
}
aside {
  display: grid;
  gap: 14px;
  padding: 22px;
  background: var(--quiet);
}
li {
  display: grid;
  grid-template-columns: 56px minmax(0, 1fr) auto;
  gap: 12px;
  align-items: center;
  padding: 8px 0;
  line-height: 1.35;
}
.wall {
  width: 56px;
  height: 56px;
  background: var(--wall);
}
.soft {
  color: var(--soft);
  font-size: 0.9375rem;
}
@media (max-width: 900px) {
  .checkout {
    grid-template-columns: minmax(0, 1fr);
  }
  .due {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    margin-bottom: 14px;
    padding-top: 14px;
    border-top: 2px solid var(--ink);
    font-weight: 700;
  }
  .due > :last-child {
    font-size: 1.75rem;
  }
  form .btn {
    width: 100%;
  }
}
</style>
