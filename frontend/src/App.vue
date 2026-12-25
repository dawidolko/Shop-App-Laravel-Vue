<!-- The frame of every page: the notice of the demo, the bar, the page, the footer, the cart drawer and the message box. -->
<template>
  <a class="skip-link" href="#page">Skip to the content</a>
  <aside v-if="DEMO" class="notice" aria-label="About this demo">Demo shop: nothing is charged and nothing is sent.</aside>
  <Navbar :categories="categories" />
  <main id="page" tabindex="-1">
    <RouterView :key="route.meta.keep ?? route.path" v-bind="route.meta.keep ? { categories } : {}" />
  </main>
  <Footer :categories="categories" />
  <CartDrawer />
  <MessageBox v-if="!cart.open" />
</template>

<script setup>
import { onMounted, ref } from "vue";
import { RouterView, useRoute } from "vue-router";
import CartDrawer from "@/components/CartDrawer.vue";
import MessageBox from "@/components/MessageBox.vue";
import Navbar from "@/layouts/Navbar.vue";
import Footer from "@/layouts/Footer.vue";
import { api, DEMO } from "@/api";
import { useCart } from "@/stores/cart";

const route = useRoute();
const cart = useCart();
const categories = ref([]);

onMounted(async () => {
  categories.value = await api("/products/categories").catch(() => []);
});
</script>

<style>
#app {
  display: flex;
  flex-direction: column;
  min-height: 100dvh;
}
#page {
  flex: 1;
  outline: none;
}
.notice {
  padding: 5px var(--side);
  background: var(--quiet);
  color: var(--soft);
  font-size: 0.8125rem;
  text-align: center;
}
.skip-link {
  position: absolute;
  left: 8px;
  top: -80px;
  z-index: 100;
  padding: 12px 18px;
  background: var(--ink);
  color: var(--page);
}
.skip-link:focus {
  top: 8px;
}
</style>
