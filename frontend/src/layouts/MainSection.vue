<!-- The home page: the banner, the search and the whole catalogue. -->
<template>
  <main class="flex-1 min-w-0 ml-0 sm:ml-64 pt-4">
    <div class="w3-content" style="max-width: 1200px">
      <div class="w3-display-container w3-container">
        <img src="/hero.webp" alt="" width="1200" height="600" class="hero-picture" />
        <div class="w3-display-topleft w3-text-white" style="padding: 24px 48px">
          <h1 class="w3-jumbo hero-title">New arrivals</h1>
          <p class="w3-hide-small hero-line">COLLECTION 2016</p>
          <p>
            <a href="#products" class="w3-button w3-black w3-padding-large w3-large">SHOP NOW</a>
          </p>
        </div>
      </div>
      <div class="search-container">
        <input
          ref="field"
          type="text"
          v-model="searchQuery"
          placeholder="Search products..."
          aria-label="Search products"
          class="search-input"
          :class="{ expanded }"
          :tabindex="expanded ? 0 : -1"
          @blur="expanded = Boolean(searchQuery)" />
        <button class="search-icon" aria-label="Search" @click="openSearch">
          <i class="fa fa-search" aria-hidden="true"></i>
        </button>
      </div>
      <ProductGrid :products="found" />
    </div>
  </main>
</template>

<script setup>
import { computed, ref } from "vue";
import ProductGrid from "@/components/ProductGrid.vue";

const props = defineProps({ products: { type: Array, required: true } });

const field = ref(null);
const searchQuery = ref("");
const expanded = ref(false);

function openSearch() {
  expanded.value = true;
  field.value.focus();
}

const found = computed(() => {
  const query = searchQuery.value.trim().toLowerCase();
  if (!query) return props.products;
  return props.products.filter((product) =>
    ["title", "description", "category", "brand"].some((name) => product[name].toLowerCase().includes(query))
  );
});
</script>

<style scoped>
.hero-picture {
  width: 100%;
  filter: brightness(0.6);
}
.search-container {
  display: flex;
  flex-direction: row-reverse;
  align-items: center;
  border-radius: 5px;
  width: fit-content;
  transition: all 0.3s;
  margin-bottom: 5px;
  margin-top: 5px;
  margin-left: 15px;
  padding: 10px;
  background: #facc15;
}
.search-icon {
  color: black;
  cursor: pointer;
  font-size: 1.2rem;
  margin-right: 15px;
  transition: transform 0.3s, color 0.3s;
}
.search-icon:hover {
  color: orange;
  transform: scale(0.9);
}
.search-input {
  border: none;
  background-color: white;
  color: black;
  font-size: 1rem;
  outline: none;
  width: 0;
  transition: width 0.3s;
  padding: 0;
  margin-right: 10px;
}
.search-input.expanded {
  width: 200px;
}
.hero-line {
  font-size: 36px;
}
@media (max-width: 600px) {
  .hero-title {
    font-size: 36px !important;
  }
}
</style>
