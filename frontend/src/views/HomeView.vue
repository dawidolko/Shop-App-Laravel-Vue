<!-- The home page asks for all products. -->
<template>
  <MainSection :products="products" />
</template>

<script setup>
import { onMounted, ref } from "vue";
import MainSection from "@/layouts/MainSection.vue";
import { api } from "@/api";
import { useMessage } from "@/stores/message";

const products = ref([]);

onMounted(async () => {
  try {
    products.value = await api("/products");
  } catch (error) {
    useMessage().error(error.message);
  }
});
</script>
