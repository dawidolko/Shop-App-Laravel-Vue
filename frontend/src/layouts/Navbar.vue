<!-- The bar at the top of every page: the mark, the pages, the account and the cart. A phone gets them in one menu. -->
<template>
  <header class="bar">
    <div class="bar-row wide">
      <RouterLink :to="{ name: 'home' }" class="logo">
        <img src="/shop.svg" alt="" width="36" height="36" />
        ShopApp
      </RouterLink>

      <nav class="desktop" aria-label="Pages">
        <RouterLink v-for="page in pages" :key="page.name" :to="{ name: page.name }" class="nav-link">{{ page.text }}</RouterLink>
        <span class="divider" aria-hidden="true"></span>
        <RouterLink v-if="!user" :to="{ name: 'login' }" class="nav-link">Login</RouterLink>
        <div v-else class="account">
          <button class="nav-link" aria-haspopup="true">
            Welcome back, {{ user.name }} <i class="fa fa-angle-down" aria-hidden="true"></i>
          </button>
          <div class="account-menu">
            <RouterLink to="/mypanel">My panel</RouterLink>
            <RouterLink v-if="!DEMO" to="/settings">Settings</RouterLink>
            <button @click="auth.logout()">Log out</button>
          </div>
        </div>
      </nav>

      <RouterLink :to="{ name: 'cart' }" class="cart" :aria-label="`Cart, ${cart.count} ${cart.count === 1 ? 'item' : 'items'}`">
        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
        <span v-if="cart.count > 0" class="badge" aria-hidden="true">{{ cart.count }}</span>
      </RouterLink>

      <button class="hamburger" aria-label="Menu" :aria-expanded="open" aria-controls="phone-menu" @click="open = !open">
        <i :class="open ? 'fa fa-times' : 'fa fa-bars'" aria-hidden="true"></i>
      </button>
    </div>

    <nav v-if="open" id="phone-menu" class="phone wide" aria-label="Menu" @click="closeOnLink">
      <div>
        <RouterLink v-for="page in pages" :key="page.name" :to="{ name: page.name }">{{ page.text }}</RouterLink>
        <RouterLink to="/contact">Contact</RouterLink>
      </div>
      <div>
        <h2>Categories</h2>
        <RouterLink v-for="category in categories" :key="category" :to="{ name: 'categoryProducts', params: { cat: category } }">{{
          label(category)
        }}</RouterLink>
      </div>
      <div class="phone-account">
        <RouterLink v-if="!user" :to="{ name: 'login' }">Login</RouterLink>
        <template v-else>
          <p>Welcome back, {{ user.name }}</p>
          <RouterLink to="/mypanel">My panel</RouterLink>
          <RouterLink v-if="!DEMO" to="/settings">Settings</RouterLink>
          <button class="logout-btn" @click="auth.logout()">Log out</button>
        </template>
      </div>
    </nav>
  </header>
</template>

<script setup>
import { computed, ref } from "vue";
import { RouterLink } from "vue-router";
import { useAuthStore } from "@/stores/auth";
import { useCart } from "@/stores/cart";
import { DEMO, label } from "@/api";

defineProps({ categories: { type: Array, required: true } });

const pages = [
  { name: "home", text: "Home" },
  { name: "about", text: "About us" },
  { name: "support", text: "Support" },
  { name: "help", text: "Help" },
];

const auth = useAuthStore();
const cart = useCart();
const user = computed(() => auth.user);
const open = ref(false);

function closeOnLink(event) {
  if (event.target.closest("a, button")) open.value = false;
}
</script>

<style scoped>
.bar {
  position: sticky;
  top: 0;
  z-index: 20;
  background: #000;
  color: #fff;
}
.bar-row {
  display: flex;
  align-items: center;
  gap: 16px;
  height: var(--bar);
}
.bar :focus-visible {
  outline-color: #facc15;
}
.bar a {
  color: inherit;
  text-decoration: none;
}
.logo {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-right: auto;
  font-size: 1.75rem;
}
.logo:hover,
.nav-link:hover,
.cart:hover,
.bar a.router-link-exact-active:not(.logo) {
  color: #facc15;
}
.desktop {
  display: flex;
  align-items: center;
}
.nav-link {
  padding: 10px 12px;
  font-size: 0.9375rem;
  font-weight: 500;
}
.divider {
  height: 20px;
  margin: 0 8px;
  border-left: 1px solid #737373;
}
.account {
  position: relative;
}
.account-menu {
  position: absolute;
  top: 100%;
  right: 0;
  display: none;
  min-width: 160px;
  padding: 6px;
  border: 1px solid #525252;
  background: #1c1c1c;
}
.account:hover .account-menu,
.account:focus-within .account-menu {
  display: block;
}
.account-menu a,
.account-menu button {
  display: block;
  width: 100%;
  padding: 10px 12px;
  text-align: left;
}
.account-menu a:hover,
.account-menu button:hover {
  background: #333;
}
.cart {
  position: relative;
  padding: 8px;
  font-size: 1.5rem;
  line-height: 1;
}
.badge {
  position: absolute;
  top: -3px;
  right: -7px;
  min-width: 22px;
  padding: 0 6px;
  border-radius: 11px;
  background: #facc15;
  color: #000;
  font-size: 0.75rem;
  font-weight: 700;
  line-height: 22px;
  text-align: center;
}
.hamburger {
  display: none;
  width: 44px;
  height: 44px;
  font-size: 1.5rem;
}
.phone {
  position: absolute;
  top: 100%;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  max-height: calc(100vh - var(--bar));
  padding-top: 8px;
  padding-bottom: 20px;
  overflow-y: auto;
  border-top: 1px solid #404040;
  background: #000;
}
.phone h2 {
  margin: 10px 0 2px;
  font-size: 0.875rem;
  color: #a3a3a3;
}
.phone a,
.phone button {
  display: block;
  padding: 10px 0;
}
.phone-account {
  grid-column: 1 / -1;
  padding-top: 12px;
  border-top: 1px solid #404040;
}
@media (max-width: 860px) {
  .desktop {
    display: none;
  }
  .hamburger {
    display: block;
  }
}
@media (min-width: 861px) {
  .phone {
    display: none;
  }
}
</style>
