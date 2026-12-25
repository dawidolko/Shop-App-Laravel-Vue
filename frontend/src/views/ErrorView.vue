<!-- A page that does not exist. It says so and shows the way back. -->
<template>
  <div class="wide missing">
    <h1>{{ title }}</h1>
    <p>{{ text }}</p>
    <div>
      <RouterLink class="btn" :to="{ name: 'products' }">See all products</RouterLink>
      <RouterLink class="btn btn-plain" :to="{ name: 'home' }">Start page</RouterLink>
    </div>
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";

defineProps({
  title: { type: String, default: "There is no such page" },
  text: { type: String, default: "The address has a mistake in it, or the page has moved. The search at the top finds every product." },
});
</script>

<style scoped>
.missing {
  display: grid;
  gap: 16px;
  padding-block: clamp(32px, 6vw, 84px);
}
.missing p {
  max-width: 60ch;
}
.missing div {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 8px;
}
</style>
