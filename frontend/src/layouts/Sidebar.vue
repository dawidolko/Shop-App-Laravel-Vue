<!-- The categories beside the page. The one that is open is marked and shows its brands. On a phone they are in the menu. -->
<template>
  <nav class="sidebar" aria-labelledby="sidebar-title">
    <h2 id="sidebar-title">Categories</h2>
    <ul>
      <li v-for="category in categories" :key="category">
        <RouterLink
          class="category"
          :class="{ current: category === current }"
          :to="{ name: 'categoryProducts', params: { cat: category } }"
          >{{ label(category) }}</RouterLink
        >
        <ul v-if="category === current && brands.length" class="brands">
          <li v-for="brand in brands" :key="brand">
            <RouterLink class="brand" :to="{ name: 'brandProducts', params: { brandName: brand } }">{{ label(brand) }}</RouterLink>
          </li>
        </ul>
      </li>
    </ul>
    <RouterLink class="contact" to="/contact">Contact</RouterLink>
  </nav>
</template>

<script setup>
import { ref, watch } from "vue";
import { RouterLink, useRoute } from "vue-router";
import { api, label } from "@/api";

defineProps({ categories: { type: Array, default: () => [] } });

const route = useRoute();
const current = ref("");
const brands = ref([]);

async function open({ cat, brandName }) {
  if (brandName && brands.value.includes(brandName)) return;
  const category = cat ?? (brandName && (await api(`/products/brand/${encodeURIComponent(brandName)}`))[0]?.category) ?? "";
  brands.value = category ? await api(`/products/brands/${encodeURIComponent(category)}`) : [];
  current.value = category;
}

watch(
  () => route.path,
  () => open(route.params).catch(() => {}),
  { immediate: true }
);
</script>

<style scoped>
.sidebar {
  position: sticky;
  top: calc(var(--bar) + 24px);
  flex: 0 0 200px;
  max-height: calc(100vh - var(--bar) - 48px);
  overflow-y: auto;
}
.sidebar h2 {
  margin: 0 0 8px;
  padding-left: 15px;
  font-size: 1.125rem;
}
.sidebar ul {
  margin: 0;
  padding: 0;
  list-style: none;
}
.sidebar a {
  display: block;
  text-decoration: none;
}
.sidebar a:hover {
  text-decoration: underline;
}
.sidebar a:focus-visible {
  outline-offset: -3px;
}
.category,
.contact {
  padding: 8px 12px;
  border-left: 3px solid transparent;
}
.category.current {
  border-left-color: #facc15;
  font-weight: 600;
}
.brands {
  padding-bottom: 8px !important;
}
.brand {
  padding: 4px 12px 4px 27px;
  font-size: 0.9rem;
  color: #525252;
}
.brand.router-link-active {
  color: #000;
  font-weight: 600;
}
.contact {
  margin-top: 12px;
  border-top: 1px solid #e5e5e5;
}
@media (max-width: 860px) {
  .sidebar {
    display: none;
  }
}
</style>
