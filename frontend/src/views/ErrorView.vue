<!-- The page for an address that leads nowhere. -->
<template>
  <div>
    <h1 class="page-title">Page not found</h1>
    <p class="line">There is nothing at this address. The product may be gone or the link may have a typo.</p>
    <RouterLink class="btn" to="/">See the products</RouterLink>
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";
</script>

<style scoped>
.line {
  margin: 0 0 20px;
}
</style>
