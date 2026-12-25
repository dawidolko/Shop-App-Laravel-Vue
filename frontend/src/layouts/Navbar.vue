<!--
  The bar at the top of every page. Wide screens get the search, the departments and the cart; a phone gets the same in
  a menu and a search that opens under the bar. Only the search with the class "in-bar" or "below" is shown at a time.
-->
<template>
  <header class="bar">
    <div class="row wide">
      <RouterLink :to="{ name: 'home' }" class="logo">
        <img src="/shop.svg" alt="" width="34" height="34" />
        ShopApp
      </RouterLink>

      <SearchField class="in-bar" />

      <div class="tools">
        <button class="square search-opener" :aria-expanded="searching" aria-controls="search-below" aria-label="Search" @click="openSearch">
          <Icon name="search" />
        </button>
        <RouterLink :to="{ name: 'orders' }" class="tool-link">Orders</RouterLink>
        <template v-if="!DEMO">
          <RouterLink v-if="!auth.user" :to="{ name: 'login' }" class="tool-link">Log in</RouterLink>
          <RouterLink v-else :to="{ name: 'settings' }" class="tool-link">{{ auth.user.name }}</RouterLink>
        </template>
        <button class="square theme" :aria-label="theme === 'dark' ? 'Use the light theme' : 'Use the dark theme'" @click="switchTheme">
          <Icon :name="theme === 'dark' ? 'sun' : 'moon'" />
        </button>
        <button class="cart" :aria-label="`Cart, ${cart.count} ${cart.count === 1 ? 'item' : 'items'}, ${money(cart.total)}`" @click="cart.open = true">
          <Icon name="cart" />
          <span class="cart-sum" aria-hidden="true">{{ money(cart.total) }}</span>
          <span v-if="cart.count" :key="cart.count" class="count" aria-hidden="true">{{ cart.count }}</span>
        </button>
        <button class="square menu-opener" :aria-expanded="menu" aria-controls="phone-menu" :aria-label="menu ? 'Close the menu' : 'Menu'" @click="menu = !menu">
          <Icon :name="menu ? 'close' : 'menu'" />
        </button>
      </div>
    </div>

    <nav class="departments wide" aria-label="Departments">
      <RouterLink :to="{ name: 'products' }" :class="{ here: route.name === 'products' && !route.query.category }">All products</RouterLink>
      <RouterLink
        v-for="category in categories"
        :key="category"
        :to="{ name: 'products', query: { category } }"
        :class="{ here: here === category }"
        :aria-current="here === category ? 'page' : undefined"
        >{{ label(category) }}</RouterLink
      >
    </nav>

    <div v-show="searching" id="search-below" class="below wide"><SearchField ref="field" @done="searching = false" /></div>

    <nav v-if="menu" id="phone-menu" class="phone wide" aria-label="Menu" @click="closeOnLink" @keydown.esc="menu = false">
      <RouterLink :to="{ name: 'products' }">All products</RouterLink>
      <RouterLink v-for="category in categories" :key="category" class="inner" :to="{ name: 'products', query: { category } }">{{ label(category) }}</RouterLink>
      <RouterLink :to="{ name: 'orders' }">Orders</RouterLink>
      <template v-if="!DEMO">
        <RouterLink v-if="!auth.user" :to="{ name: 'login' }">Log in</RouterLink>
        <RouterLink v-else :to="{ name: 'settings' }">Settings of {{ auth.user.name }}</RouterLink>
      </template>
      <RouterLink :to="{ name: 'help' }">Help</RouterLink>
      <RouterLink :to="{ name: 'about' }">About</RouterLink>
    </nav>
  </header>
</template>

<script setup>
import { computed, nextTick, ref, watch } from "vue";
import { RouterLink, useRoute } from "vue-router";
import Icon from "@/components/Icon.vue";
import SearchField from "@/components/SearchField.vue";
import { useAuthStore } from "@/stores/auth";
import { useCart } from "@/stores/cart";
import { switchTheme, theme } from "@/theme";
import { DEMO, label, money } from "@/api";

defineProps({ categories: { type: Array, required: true } });

const route = useRoute();
const auth = useAuthStore();
const cart = useCart();
const menu = ref(false);
const searching = ref(false);
const field = ref(null);
const here = computed(() => (route.name === "products" ? route.query.category : cart.department));

async function openSearch() {
  searching.value = !searching.value;
  menu.value = false;
  await nextTick();
  if (searching.value) field.value.focus();
}

function closeOnLink(event) {
  if (event.target.closest("a")) menu.value = false;
}

watch(menu, (open) => open && (searching.value = false));
watch(() => route.path, () => (menu.value = false));
</script>

<style scoped>
.bar {
  position: sticky;
  top: 0;
  z-index: 20;
  background: var(--page);
  border-bottom: 1px solid var(--line);
}
.row {
  display: flex;
  align-items: center;
  gap: clamp(12px, 3vw, 40px);
  height: var(--bar);
}
.logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 1.375rem;
  font-weight: 850;
  font-stretch: 122%;
  letter-spacing: -0.03em;
}
.in-bar {
  flex: 1;
  max-width: 720px;
}
.tools {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-left: auto;
}
.tool-link {
  display: flex;
  align-items: center;
  min-height: 48px;
  max-width: 180px;
  padding: 0 12px;
  font-weight: 600;
}
.tool-link:hover,
.square:hover,
.cart:hover {
  color: var(--red-text);
}
.tool-link.router-link-active,
.departments a.here {
  box-shadow: inset 0 -4px 0 var(--red);
}
.cart {
  position: relative;
  display: flex;
  align-items: center;
  gap: 10px;
  min-height: 48px;
  padding: 0 14px;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
}
.count {
  position: absolute;
  right: calc(100% - 42px);
  top: 2px;
  min-width: 20px;
  padding: 0 5px;
  background: var(--red);
  color: #fff;
  font-size: 0.75rem;
  line-height: 20px;
  text-align: center;
  animation: arrive 0.25s ease-out;
}
@keyframes arrive {
  from {
    transform: scale(1.7);
  }
}
.departments {
  display: flex;
  gap: 4px 28px;
}
.departments a {
  display: flex;
  align-items: center;
  height: 44px;
  font-weight: 600;
  white-space: nowrap;
}
.departments a:hover {
  color: var(--red-text);
}
.search-opener,
.menu-opener,
.below,
.phone {
  display: none;
}
@media (max-width: 860px) {
  .in-bar,
  .departments,
  .tool-link,
  .cart-sum {
    display: none;
  }
  .row {
    gap: 4px;
    padding-right: 4px;
  }
  .bar {
    --bar: 60px;
  }
  .tools {
    gap: 0;
  }
  .search-opener,
  .menu-opener {
    display: grid;
  }
  .square,
  .cart {
    width: 46px;
    padding: 0;
    justify-content: center;
  }
  .count {
    right: 3px;
  }
  .below {
    display: block;
    padding-bottom: 12px;
  }
  .phone {
    display: grid;
    max-height: calc(100dvh - 60px);
    padding-bottom: 20px;
    overflow-y: auto;
  }
  .phone a {
    display: flex;
    align-items: center;
    min-height: 48px;
    border-top: 1px solid var(--line);
    font-size: 1.125rem;
    font-weight: 700;
  }
  .phone .inner {
    min-height: 44px;
    padding-left: 18px;
    border: 0;
    font-size: 1rem;
    font-weight: 500;
  }
}
@media (max-width: 350px) {
  .logo {
    gap: 8px;
    font-size: 1rem;
  }
  .square,
  .cart {
    width: 40px;
  }
}
</style>
