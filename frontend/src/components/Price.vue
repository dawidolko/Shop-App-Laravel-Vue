<!-- A price as on a shelf label: large dollars, small cents. A screen reader hears it in one piece. -->
<template>
  <span class="price">
    <span class="hidden-text">{{ money(amount) }}</span>
    <span aria-hidden="true">${{ parts.whole }}<sup>{{ parts.cents }}</sup></span>
  </span>
</template>

<script setup>
import { computed } from "vue";
import { money } from "@/api";
import { priceParts } from "@/shelf";

const props = defineProps({ amount: { type: Number, required: true } });
const parts = computed(() => priceParts(props.amount));
</script>

<style scoped>
.price {
  position: relative;
  font-weight: 850;
  font-stretch: 116%;
  line-height: 1;
  letter-spacing: -0.03em;
  white-space: nowrap;
}
sup {
  position: relative;
  top: -0.52em;
  margin-left: 0.09em;
  font-size: 0.52em;
  line-height: 0;
  letter-spacing: 0;
  vertical-align: baseline;
}
</style>
