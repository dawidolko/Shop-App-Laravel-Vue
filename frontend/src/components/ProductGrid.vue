<!-- The products of a page with a search field, an order and their number. Home, category and brand pages share it. -->
<template>
  <section id="products" aria-label="Products">
    <form class="toolbar" role="search" @submit.prevent="showResults">
      <div class="search">
        <label for="product-search">Search products</label>
        <div class="search-row">
          <input id="product-search" ref="field" v-model="words" type="search" autocomplete="off" placeholder="Name or brand" />
          <button class="btn btn-accent search-button" type="submit">
            <i class="fa fa-search" aria-hidden="true"></i> Search
          </button>
        </div>
      </div>
      <div class="sort">
        <label for="product-order">Sort by</label>
        <select id="product-order" v-model="order">
          <option v-for="(one, key) in orders" :key="key" :value="key">{{ one.name }}</option>
        </select>
      </div>
      <p class="count" role="status">{{ shown.length }} {{ shown.length === 1 ? "product" : "products" }}</p>
    </form>

    <ul v-if="shown.length" ref="list" class="grid">
      <li v-for="product in shown" :key="product.id" class="card">
        <div class="frame"><img :src="picture(product.thumbnail)" alt="" loading="lazy" width="400" height="400" /></div>
        <div class="text">
          <h2 class="name">
            <RouterLink :to="{ name: 'product', params: { id: product.id } }">{{ product.title }}</RouterLink>
          </h2>
          <p class="prices">
            <span class="price">{{ money(product.final_price) }}</span>
            <s v-if="product.final_price < product.price" class="old-price">{{ money(product.price) }}</s>
          </p>
        </div>
        <button class="add" :aria-label="`Add to cart: ${product.title}`" @click="cart.add(product)">
          <i class="fa fa-cart-plus" aria-hidden="true"></i>
        </button>
      </li>
    </ul>
    <div v-else-if="products.length" class="nothing">
      <p>Nothing here matches "{{ words.trim() }}".</p>
      <button class="btn" @click="clear">Show all products</button>
    </div>
  </section>
</template>

<script setup>
import { computed, ref } from "vue";
import { RouterLink } from "vue-router";
import { useCart } from "@/stores/cart";
import { money, picture } from "@/api";

const props = defineProps({ products: { type: Array, required: true } });

const orders = {
  shop: { name: "Shop order", by: () => 0 },
  cheap: { name: "Price, low to high", by: (a, b) => a.final_price - b.final_price },
  dear: { name: "Price, high to low", by: (a, b) => b.final_price - a.final_price },
  discount: { name: "Biggest discount", by: (a, b) => b.discount_percentage - a.discount_percentage },
  name: { name: "Name, A to Z", by: (a, b) => a.title.localeCompare(b.title, "en") },
};

const cart = useCart();
const field = ref(null);
const list = ref(null);
const words = ref("");
const order = ref("shop");

const shown = computed(() => {
  const query = words.value.trim().toLowerCase();
  return props.products
    .filter((product) => ["title", "description", "category", "brand"].some((name) => product[name].toLowerCase().includes(query)))
    .sort(orders[order.value].by);
});

function showResults() {
  field.value.blur();
  list.value?.scrollIntoView({ block: "nearest" });
}

function clear() {
  words.value = "";
  field.value.focus();
}
</script>

<style scoped>
#products {
  scroll-margin-top: calc(var(--bar) + 16px);
}
.toolbar {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  gap: 12px 24px;
  margin-bottom: 24px;
}
.search {
  flex: 1 1 320px;
  max-width: 520px;
}
.search-row {
  display: flex;
}
.search-row input {
  min-height: 44px;
  border-radius: 5px 0 0 5px;
}
.search-button {
  gap: 8px;
  padding: 0 18px;
  border-radius: 0 5px 5px 0;
}
.sort select {
  min-height: 44px;
  padding: 0 12px;
  border: 1px solid #64748b;
  border-radius: 5px;
  background: #fff;
}
.count {
  margin: 0 0 0 auto;
  line-height: 44px;
  color: #525252;
}
.grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 28px 16px;
  margin: 0;
  padding: 0;
  list-style: none;
}
.card {
  position: relative;
}
.frame {
  aspect-ratio: 1;
  overflow: hidden;
  background: #f1f1f1;
}
.frame img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s;
}
.card:hover .frame img {
  transform: scale(1.04);
}
.text {
  padding: 10px 52px 0 0;
}
.name {
  margin: 0;
  font-size: 1rem;
  font-weight: 500;
  line-height: 1.35;
  overflow-wrap: break-word;
}
.name a {
  text-decoration: none;
}
.name a::after {
  content: "";
  position: absolute;
  inset: 0;
}
.name a:focus-visible {
  outline: none;
}
.name a:focus-visible::after {
  outline: 3px solid #0056b3;
  outline-offset: 4px;
}
.card:hover .name a {
  text-decoration: underline;
}
.prices {
  display: flex;
  flex-wrap: wrap;
  gap: 0 8px;
  margin: 2px 0 0;
}
.price {
  font-weight: 700;
}
.add {
  position: absolute;
  right: 0;
  top: calc(100% - 52px);
  width: 44px;
  height: 44px;
  border-radius: 5px;
  background: #000;
  color: #fff;
  font-size: 1.2rem;
  cursor: pointer;
}
.add:hover {
  background: #333;
  color: #facc15;
}
.nothing {
  padding: 48px 0;
}
.nothing p {
  margin-bottom: 16px;
}
@media (min-width: 980px) {
  .grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 36px 24px;
  }
}
@media (min-width: 1240px) {
  .grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }
}
@media (max-width: 480px) {
  .search {
    flex-basis: 100%;
  }
  .old-price {
    font-size: 0.875rem;
  }
}
</style>
