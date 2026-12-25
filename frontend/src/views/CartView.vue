<!-- The page of the cart: the lines, the way of delivery and the sum. -->
<template>
  <div class="wide cart-page">
    <h1>Cart</h1>
    <template v-if="cart.items.length">
      <CartLines heading="h2" />
      <aside aria-label="Sum">
        <DeliveryChoice />
        <Sums />
        <RouterLink class="btn" :to="{ name: 'checkout' }">Check out</RouterLink>
        <RouterLink class="link" :to="{ name: 'products' }">Go on shopping</RouterLink>
      </aside>
    </template>
    <EmptyCart v-else />
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";
import CartLines from "@/components/CartLines.vue";
import DeliveryChoice from "@/components/DeliveryChoice.vue";
import EmptyCart from "@/components/EmptyCart.vue";
import Sums from "@/components/Sums.vue";
import { useCart } from "@/stores/cart";

const cart = useCart();
</script>

<style scoped>
.cart-page {
  display: grid;
  grid-template-columns: minmax(0, 860px) minmax(300px, 400px);
  justify-content: space-between;
  align-items: start;
  gap: 18px clamp(28px, 5vw, 84px);
  padding-block: clamp(20px, 2.4vw, 32px) clamp(40px, 5vw, 72px);
}
h1 {
  grid-column: 1 / -1;
}
.cart-page > .lines {
  border-top: 2px solid var(--ink);
}
aside {
  position: sticky;
  top: calc(var(--bar) + 64px);
  display: grid;
  gap: 16px;
  padding: 22px;
  background: var(--quiet);
}
aside .link {
  justify-self: center;
}
@media (max-width: 900px) {
  .cart-page {
    grid-template-columns: minmax(0, 1fr);
  }
  aside {
    position: static;
  }
}
</style>
