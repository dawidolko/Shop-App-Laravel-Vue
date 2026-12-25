<template>
  <div class="w3-content">
    <h1 class="category-title">Category: {{ name }}</h1>
    <ProductGrid :products="products" />
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import ProductGrid from "@/components/ProductGrid.vue";
import { api } from "@/api";
import { useMessage } from "@/stores/message";

const name = useRoute().params.cat;
const products = ref([]);

onMounted(async () => {
  try {
    products.value = await api(`/products/category/${encodeURIComponent(name)}`);
  } catch (error) {
    useMessage().error(error.message);
  }
});
</script>

<style scoped>
.w3-content {
  flex: 1;
  min-width: 0;
  margin: 0 auto;
  max-width: 1200px;
  margin-bottom: 50px;
}
@media (min-width: 640px) {
  .w3-content {
    margin-left: 300px;
    margin-right: auto;
  }
}
.category-title {
  margin-top: 50px;
  padding: 10px;
  font-size: 1.8rem;
  font-weight: bold;
}
</style>
