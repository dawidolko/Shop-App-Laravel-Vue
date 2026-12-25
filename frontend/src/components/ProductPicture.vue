<!-- A product on the wall of the shelf. A cut-out stands on the line at the bottom, a whole photo fills its place. -->
<template>
  <img :src="picture(path)" :alt="alt" width="900" height="900" :loading="now ? 'eager' : 'lazy'" :class="cutOut ? 'cut-out' : 'photo'" />
</template>

<script setup>
import { computed } from "vue";
import { picture } from "@/api";

const props = defineProps({ path: { type: String, required: true }, alt: { type: String, default: "" }, now: Boolean });
const cutOut = computed(() => /^\/products\/\d+\.webp$/.test(props.path));
</script>

<style scoped>
img {
  display: block;
  width: 100%;
  height: 100%;
}
.cut-out {
  object-fit: contain;
  object-position: bottom;
}
.photo {
  object-fit: cover;
}
</style>
