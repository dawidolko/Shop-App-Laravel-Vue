<!-- What the shop is. The demo tells the truth about itself instead of the sample text. -->
<template>
  <div class="about">
    <h1 class="page-title">About us</h1>
    <template v-if="DEMO">
      <p>
        ShopApp is a sample shop, built with Laravel and Vue during an internship. The shop does not exist: the products,
        prices and brands are sample data, and nothing can be bought here.
      </p>
      <p>
        You can still use all of it. Search the products, fill the cart, change the number of pieces and place an order with
        one click. An order needs no name, no address and no card.
      </p>
      <p>
        Everything visitors do is deleted every night. The
        <a class="link" href="https://github.com/dawidolko/Shop-App-Laravel-Vue" target="_blank" rel="noopener">source code</a>
        is public.
      </p>
    </template>
    <template v-else>
      <p>
        Welcome to ShopApp, a shop with electronics, fragrances, skincare, groceries and things for your home. We want
        shopping here to be convenient, affordable and pleasant.
      </p>
      <p>Whether you need details of a product or advice, this website should help you choose.</p>
      <p>Thank you for choosing ShopApp.</p>
    </template>
  </div>
</template>

<script setup>
import { DEMO } from "@/api";
</script>

<style scoped>
.about p {
  max-width: 68ch;
  margin: 0 0 16px;
  line-height: 1.7;
}
</style>
