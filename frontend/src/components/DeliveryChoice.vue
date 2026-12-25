<!-- The ways of delivery to choose from, with the price for the cart as it is now. -->
<template>
  <fieldset>
    <legend>Delivery</legend>
    <label v-for="way in cart.ways" :key="way.key">
      <input v-model="cart.way" type="radio" name="delivery" :value="way.key" />
      <span>
        <strong>{{ way.name }}</strong>
        {{ way.days[0] }} to {{ way.days[1] }} working days
      </span>
      <span class="cost">{{ deliveryCost(way, cart.total) ? money(way.price) : "Free" }}</span>
    </label>
  </fieldset>
</template>

<script setup>
import { money } from "@/api";
import { deliveryCost } from "@/shelf";
import { useCart } from "@/stores/cart";

const cart = useCart();
cart.loadWays();
</script>

<style scoped>
fieldset {
  border: 0;
}
legend {
  margin-bottom: 8px;
  font-size: 1.125rem;
  font-weight: 750;
  font-stretch: 112%;
}
label {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-top: -1px;
  padding: 12px 14px;
  border: 1px solid var(--edge);
  background: var(--raised);
  color: var(--soft);
  font-size: 0.9375rem;
  cursor: pointer;
}
label:has(input:checked) {
  position: relative;
  box-shadow: inset 5px 0 0 var(--red);
}
label:hover strong {
  text-decoration: underline;
  text-underline-offset: 4px;
}
strong {
  display: block;
  color: var(--ink);
  font-size: 1rem;
  font-weight: 650;
}
.cost {
  margin-left: auto;
  color: var(--ink);
  font-weight: 700;
}
</style>
