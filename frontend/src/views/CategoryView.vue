<!-- The products of one category. -->
<template>
  <div>
    <h1 class="page-title">{{ label(name) }}</h1>
    <ProductGrid :products="products" />
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import ProductGrid from "@/components/ProductGrid.vue";
import { api, label } from "@/api";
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
