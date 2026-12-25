<!-- The products of one brand. -->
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

const name = useRoute().params.brandName;
const products = ref([]);

onMounted(async () => {
  try {
    products.value = await api(`/products/brand/${encodeURIComponent(name)}`);
  } catch (error) {
    useMessage().error(error.message);
  }
});
</script>
