<!-- What the shop is. The demo tells the truth about itself instead of the sample text. -->
<template>
  <div class="wide text-page">
    <h1>{{ DEMO ? "A shop that is not a shop" : "About ShopApp" }}</h1>
    <div v-if="DEMO">
      <p>ShopApp is a sample shop, built with Laravel and Vue during an internship. The products, prices, brands and ratings are sample data, and nothing can be bought here.</p>
      <p>You can still use all of it. Search and filter the shelves, fill the cart, choose a delivery, place an order and find it again in your orders. An order needs no name, no address and no card.</p>
      <h2>What happens to what you do</h2>
      <p>The cart stays in your browser until you order. The first order makes a guest account, and the shop deletes all guests and orders every night.</p>
      <h2>Pictures</h2>
      <p>
        The photos come from Wikimedia Commons and show a similar thing, not the exact product. For the shelves the things were cut out of their photos. The
        <a class="link" :href="`${REPO}/blob/main/CREDITS.md`" target="_blank" rel="noopener">list of authors and licences</a> is part of the source.
      </p>
      <h2>Questions about the project</h2>
      <p>
        They are welcome <a class="link" :href="`${REPO}/issues`" target="_blank" rel="noopener">on GitHub</a>, next to the
        <a class="link" :href="REPO" target="_blank" rel="noopener">source code</a>.
      </p>
    </div>
    <div v-else>
      <p>ShopApp is a shop with electronics, fragrances, skincare, groceries and things for your home.</p>
      <p>The filters beside the shelves help you choose, and the <RouterLink class="link" :to="{ name: 'help' }">help page</RouterLink> answers the usual questions.</p>
    </div>
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";
import { DEMO, REPO } from "@/api";
</script>
