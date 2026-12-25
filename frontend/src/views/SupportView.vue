<!-- How to reach the shop. The public demo has no such page: it leads to the help. -->
<template>
  <div class="wide text-page">
    <h1>Support</h1>
    <div>
      <p>The <RouterLink class="link" :to="{ name: 'help' }">help page</RouterLink> answers the usual questions about products, delivery and orders.</p>
      <h2>Talk to us</h2>
      <p>
        Write to <a class="link" :href="`mailto:${company.email}`">{{ company.email }}</a>, call {{ company.phone }} or use the
        <RouterLink class="link" :to="{ name: 'contact' }">contact form</RouterLink>.
      </p>
    </div>
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";
import company from "@/company";
</script>
