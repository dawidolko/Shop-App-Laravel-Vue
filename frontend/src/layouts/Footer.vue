<!-- The end of every page. The public demo has no forms, no contact details and no payment methods here. -->
<template>
  <footer>
    <form v-if="!DEMO" class="subscribe wide" @submit.prevent="submitSubscribe">
      <label for="footer-subscribe">Special offers by e-mail</label>
      <input id="footer-subscribe" v-model="subscribeEmail" type="email" autocomplete="email" placeholder="you@example.com" required />
      <button type="submit" class="btn">Subscribe</button>
    </form>

    <div class="columns wide">
      <div class="who">
        <p class="name">ShopApp</p>
        <p v-if="DEMO">A sample shop built with Laravel and Vue. Products, prices, brands and ratings are sample data, and everything visitors do is deleted every night.</p>
        <p v-else>{{ company.name }}<br />{{ company.phone }}<br />{{ company.email }}</p>
      </div>

      <nav aria-label="Departments in the footer">
        <h2>Departments</h2>
        <ul class="two">
          <li v-for="category in categories" :key="category"><RouterLink :to="{ name: 'products', query: { category } }">{{ label(category) }}</RouterLink></li>
        </ul>
      </nav>

      <nav aria-label="About the shop">
        <h2>Shop</h2>
        <ul>
          <li><RouterLink :to="{ name: 'orders' }">Orders</RouterLink></li>
          <li><RouterLink :to="{ name: 'help' }">Help</RouterLink></li>
          <li><RouterLink :to="{ name: 'about' }">About</RouterLink></li>
          <template v-if="!DEMO">
            <li><RouterLink :to="{ name: 'support' }">Support</RouterLink></li>
            <li><RouterLink :to="{ name: 'contact' }">Contact</RouterLink></li>
            <li>Amex and credit cards</li>
          </template>
        </ul>
      </nav>

      <nav aria-label="Project">
        <h2>Project</h2>
        <ul>
          <li><a :href="REPO" target="_blank" rel="noopener">Source code on GitHub</a></li>
          <li><a :href="`${REPO}/blob/main/CREDITS.md`" target="_blank" rel="noopener">Authors of the pictures</a></li>
          <li><a href="https://github.com/sponsors/dawidolko" target="_blank" rel="noopener">Support on GitHub Sponsors</a></li>
          <li><a href="https://buycoffee.to/dawidolko" target="_blank" rel="noopener">Support on buycoffee.to</a></li>
        </ul>
      </nav>
    </div>
  </footer>
</template>

<script setup>
import { RouterLink } from "vue-router";
import useForms from "@/forms";
import company from "@/company";
import { DEMO, label, REPO } from "@/api";

defineProps({ categories: { type: Array, required: true } });
const { subscribeEmail, submitSubscribe } = useForms();
</script>

<style scoped>
footer {
  border-top: 12px solid var(--rail);
  background: var(--quiet);
}
.subscribe {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 10px 14px;
  padding-top: 24px;
}
.subscribe label {
  font-weight: 750;
}
.subscribe input {
  flex: 1 1 240px;
  max-width: 380px;
}
.columns {
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) minmax(0, 1.4fr) minmax(0, 0.8fr) minmax(0, 1.1fr);
  gap: 24px clamp(24px, 4vw, 64px);
  padding-block: 28px 44px;
}
.name {
  margin-bottom: 6px;
  font-size: 1.25rem;
  font-weight: 850;
  font-stretch: 122%;
  letter-spacing: -0.03em;
}
.who p:last-child {
  max-width: 46ch;
  color: var(--soft);
}
h2 {
  margin-bottom: 4px;
  font-size: 1rem;
}
.two {
  columns: 2;
}
li {
  break-inside: avoid;
}
li a {
  display: inline-block;
  padding: 4px 0;
}
li a:hover {
  text-decoration: underline;
  text-decoration-color: var(--red-text);
  text-decoration-thickness: 2px;
  text-underline-offset: 4px;
}
@media (max-width: 1000px) {
  .columns {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
@media (max-width: 480px) {
  .who,
  .columns nav:nth-of-type(1) {
    grid-column: 1 / -1;
  }
}
</style>
