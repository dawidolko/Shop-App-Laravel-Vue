<!-- The grid of products shared by the home, category and brand pages. -->
<template>
  <div>
    <div id="products" class="w3-container w3-text-grey">
      <p>{{ products.length }} items</p>
    </div>
    <div class="w3-row w3-grayscale">
      <div v-for="product in products" :key="product.id" class="w3-col l3 s6 product-card">
        <div class="w3-container product-container" style="min-height: 200px">
          <button class="picture-button enlarge-on-hover" :aria-label="`Enlarge: ${product.title}`" @click="enlarged = product">
            <img :src="picture(product.thumbnail)" alt="" loading="lazy" />
          </button>
          <RouterLink :to="{ name: 'product', params: { id: product.id } }" class="product-text-link">
            <p>
              <span class="product-title-hover">{{ product.title }}</span><br />
              <b>{{ money(product.final_price) }}</b>
            </p>
          </RouterLink>
          <button class="cart-button" :aria-label="`Add to cart: ${product.title}`" @click="cart.add(product)">
            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>
    <EnlargedPicture v-if="enlarged" :src="picture(enlarged.thumbnail)" :alt="enlarged.title" @close="enlarged = null" />
  </div>
</template>

<script setup>
import { ref } from "vue";
import { RouterLink } from "vue-router";
import EnlargedPicture from "@/components/EnlargedPicture.vue";
import { useCart } from "@/stores/cart";
import { money, picture } from "@/api";

defineProps({ products: { type: Array, required: true } });

const cart = useCart();
const enlarged = ref(null);
</script>

<style scoped>
.product-card {
  position: relative;
}
.product-container {
  position: relative;
}
.cart-button {
  position: absolute;
  top: 8px;
  right: 70px;
  background-color: black;
  border: none;
  font-size: 1.5rem;
  color: #ffffff;
  opacity: 0;
  transition: opacity 0.3s, color 0.3s;
  cursor: pointer;
  border-radius: 5px;
  padding: 5px 10px;
  z-index: 100;
}
.cart-button:hover {
  color: #ffa500;
}
.product-container:hover .cart-button,
.cart-button:focus-visible {
  opacity: 1;
}
@media (hover: none) {
  .cart-button {
    opacity: 1;
  }
}
.product-title-hover {
  transition: text-decoration 0.3s;
}
.product-title-hover:hover {
  text-decoration: underline;
}
.enlarge-on-hover {
  transition: transform 0.3s;
  cursor: pointer;
}
.enlarge-on-hover:hover {
  transform: scale(1.05);
}
.picture-button {
  display: block;
  width: 80%;
  height: 130px;
}
.picture-button img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
</style>
