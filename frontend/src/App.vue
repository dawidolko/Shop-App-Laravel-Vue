<!-- The frame of every page: the bar, the notice of the demo, the categories beside the page and the footer. -->
<template>
  <div class="app-wrapper">
    <a class="skip-link" href="#page">Skip to the content</a>
    <Navbar :categories="categories" />
    <DemoNotice v-if="DEMO" />
    <div class="app-shell wide">
      <Sidebar :categories="categories" />
      <main id="page" class="app-page" tabindex="-1">
        <RouterView :key="route.path" />
      </main>
    </div>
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
.app-shell {
  flex: 1;
  display: flex;
  align-items: flex-start;
  gap: 40px;
  padding-top: 24px;
  padding-bottom: 64px;
}
.app-page {
  flex: 1;
  min-width: 0;
  outline: none;
}
.skip-link {
  position: absolute;
  left: 8px;
  top: -60px;
  z-index: 100;
  padding: 10px 16px;
  background: #facc15;
  color: #000;
}
.skip-link:focus {
  top: 8px;
}
</style>
