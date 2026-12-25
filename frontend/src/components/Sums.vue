<!-- What the cart costs: the products, the delivery and the sum of both. -->
<template>
  <dl class="sums">
    <div>
      <dt>Products</dt>
      <dd>{{ money(cart.total) }}</dd>
    </div>
    <div v-if="cart.chosenWay">
      <dt>{{ cart.chosenWay.name }}</dt>
      <dd>{{ cart.delivery ? money(cart.delivery) : "Free" }}</dd>
    </div>
    <div class="all">
      <dt>Together</dt>
      <dd><Price :amount="cart.total + cart.delivery" /></dd>
    </div>
  </dl>
  <p v-if="cart.delivery" class="missing">{{ money(cart.chosenWay.free_from - cart.total) }} more and the delivery is free.</p>
</template>

<script setup>
import Price from "@/components/Price.vue";
import { money } from "@/api";
import { useCart } from "@/stores/cart";

const cart = useCart();
cart.loadWays();
</script>

<style scoped>
.sums div {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 16px;
  padding: 5px 0;
}
dd {
  font-weight: 650;
  font-variant-numeric: tabular-nums;
}
.all {
  margin-top: 6px;
  border-top: 2px solid var(--ink);
}
.sums .all {
  padding-top: 12px;
}
.all dt {
  font-weight: 750;
}
.all dd {
  font-size: 1.75rem;
}
.missing {
  color: var(--soft);
  font-size: 0.9375rem;
}
</style>
