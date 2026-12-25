<!-- The lines of the cart, in the drawer and on the page of the cart. -->
<template>
  <ul class="lines">
    <li v-for="item in cart.items" :key="item.id" class="line">
      <RouterLink :to="{ name: 'product', params: { id: item.id } }" class="wall" tabindex="-1" aria-hidden="true"><ProductPicture :path="item.thumbnail" /></RouterLink>
      <div class="about">
        <component :is="heading" class="name">
          <RouterLink :to="{ name: 'product', params: { id: item.id } }">{{ item.title }}</RouterLink>
        </component>
        <p class="each">{{ money(item.final_price) }} each</p>
        <p v-if="item.pivot.quantity >= item.stock" class="each">That is all there is in stock.</p>
      </div>
      <p class="sum"><Price :amount="item.final_price * item.pivot.quantity" /></p>
      <div class="change">
        <Stepper :value="item.pivot.quantity" :most="item.stock" :name="item.title" @choose="cart.setQuantity(item, $event)" />
        <button class="text-button" :aria-label="`Remove: ${item.title}`" @click="cart.remove(item)">Remove</button>
      </div>
    </li>
  </ul>
</template>

<script setup>
import { RouterLink } from "vue-router";
import Price from "@/components/Price.vue";
import ProductPicture from "@/components/ProductPicture.vue";
import Stepper from "@/components/Stepper.vue";
import { money } from "@/api";
import { useCart } from "@/stores/cart";

defineProps({ heading: { type: String, default: "h3" } });
const cart = useCart();
</script>

<style scoped>
.line {
  display: grid;
  grid-template-columns: 92px minmax(0, 1fr) auto;
  gap: 4px 16px;
  padding: 18px 0;
  border-bottom: 1px solid var(--line);
}
.wall {
  grid-row: 1 / 3;
  width: 92px;
  height: 92px;
  background: var(--wall);
  border-bottom: 5px solid var(--rail);
}
.name {
  font-size: 1.0625rem;
  font-weight: 650;
  font-stretch: 100%;
  letter-spacing: 0;
}
.name a:hover {
  text-decoration: underline;
  text-underline-offset: 4px;
}
.each {
  color: var(--soft);
  font-size: 0.9375rem;
}
.sum {
  font-size: 1.25rem;
}
.change {
  grid-column: 2 / -1;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 6px 18px;
}
</style>
