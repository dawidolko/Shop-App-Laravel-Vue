<!-- The cart at the side of the page, over whatever is open. A dialog of the browser: Esc and a click beside it close it.
     closed: The button that opened the drawer may be gone, as the one in a message is; then the cart in the
     bar takes the focus. -->
<template>
  <dialog ref="drawer" class="drawer" aria-labelledby="drawer-title" @close="closed" @click="beside">
    <div class="inside">
      <header>
        <h2 id="drawer-title">Cart</h2>
        <button class="square" aria-label="Close the cart" @click="cart.open = false"><Icon name="close" /></button>
      </header>
      <template v-if="cart.items.length">
        <div class="scroll"><CartLines /></div>
        <footer>
          <Sums />
          <RouterLink :to="{ name: 'checkout' }" class="btn">Check out</RouterLink>
          <RouterLink :to="{ name: 'cart' }" class="btn btn-plain">Open the cart</RouterLink>
        </footer>
      </template>
      <EmptyCart v-else class="without" />
      <MessageBox v-if="cart.open" docked />
    </div>
  </dialog>
</template>

<script setup>
import { ref, watch } from "vue";
import { RouterLink, useRoute } from "vue-router";
import CartLines from "@/components/CartLines.vue";
import EmptyCart from "@/components/EmptyCart.vue";
import Icon from "@/components/Icon.vue";
import MessageBox from "@/components/MessageBox.vue";
import Sums from "@/components/Sums.vue";
import { useCart } from "@/stores/cart";

const route = useRoute();
const cart = useCart();
const drawer = ref(null);

function closed() {
  cart.open = false;
  if (document.activeElement === document.body) document.querySelector("header .cart")?.focus();
}

function beside(event) {
  if (event.target === drawer.value) cart.open = false;
}

watch(
  () => cart.open,
  (open) => (open ? drawer.value.showModal() : drawer.value.close())
);
watch(() => route.fullPath, () => (cart.open = false));
</script>

<style scoped>
.drawer {
  width: min(460px, 100vw);
  height: 100dvh;
  max-width: none;
  max-height: none;
  margin: 0 0 0 auto;
  padding: 0;
  border: 0;
  background: var(--page);
  color: var(--ink);
}
.drawer::backdrop {
  background: rgb(8 10 12 / 0.55);
}
.drawer[open] {
  animation: slide 0.22s ease-out;
}
@keyframes slide {
  from {
    transform: translateX(60px);
    opacity: 0;
  }
}
.inside {
  display: flex;
  flex-direction: column;
  height: 100%;
}
header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 10px 10px 22px;
  border-bottom: 1px solid var(--line);
}
.scroll {
  flex: 1;
  overflow-y: auto;
  padding: 0 22px;
}
footer {
  display: grid;
  gap: 10px;
  padding: 14px 22px 20px;
  border-top: 1px solid var(--line);
}
.without {
  padding: 26px 22px;
}
@media (max-height: 560px) {
  .inside {
    height: auto;
  }
}
</style>
