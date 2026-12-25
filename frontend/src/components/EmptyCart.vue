<!-- What stands in the place of the lines when there are none: the cart is empty, or it could not be read. -->
<template>
  <div class="empty">
    <template v-if="cart.failed">
      <p role="alert">The cart did not load. {{ cart.failed }}</p>
      <button class="btn" type="button" @click="cart.load().catch(() => {})">Load the cart</button>
    </template>
    <template v-else>
      <p>The cart is empty. The plus on every price label puts a product in it.</p>
      <RouterLink :to="{ name: 'products' }" class="btn">See all products</RouterLink>
    </template>
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";
import { useCart } from "@/stores/cart";

const cart = useCart();
</script>

<style scoped>
.empty {
  display: grid;
  justify-items: start;
  gap: 18px;
  grid-column: 1 / -1;
}
</style>
