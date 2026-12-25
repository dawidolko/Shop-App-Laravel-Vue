<template>
  <div class="app-wrapper">
    <Navbar :categories="categories" />
    <DemoNotice v-if="DEMO" />
    <main class="app-main">
      <Sidebar :categories="categories" />
      <RouterView :key="route.path" />
    </main>
    <Footer />
    <MessageBox />
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { RouterView, useRoute } from "vue-router";
import DemoNotice from "@/components/DemoNotice.vue";
import MessageBox from "@/components/MessageBox.vue";
import Navbar from "@/layouts/Navbar.vue";
import Sidebar from "@/layouts/Sidebar.vue";
import Footer from "@/layouts/Footer.vue";
import { api, DEMO } from "@/api";

const route = useRoute();
const categories = ref([]);

onMounted(async () => {
  categories.value = await api("/products/categories").catch(() => []);
});
</script>

<style scoped>
.app-wrapper {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.app-main {
  display: flex;
  flex: 1;
}
</style>
