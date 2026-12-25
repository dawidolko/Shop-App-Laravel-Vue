<template>
  <div class="flex flex-col min-h-screen flex-grow min-w-0">
    <div class="flex flex-grow">
      <MainSection :products="products" />
    </div>
  </div>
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

<style scoped>
.flex {
  display: flex;
}
.flex-col {
  flex-direction: column;
}
.min-h-screen {
  min-height: 100vh;
}
.flex-grow {
  flex-grow: 1;
}
</style>
