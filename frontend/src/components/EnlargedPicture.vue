<!-- A picture over the whole window; Escape, the button and a click beside it close it. -->
<template>
  <dialog ref="box" class="enlarged" :aria-label="alt" @close="$emit('close')" @click.self="box.close()">
    <button class="close-btn" aria-label="Close the picture" @click="box.close()">&times;</button>
    <img :src="src" :alt="alt" class="enlarged-image" />
  </dialog>
</template>

<script setup>
import { onMounted, ref } from "vue";

defineProps({ src: { type: String, required: true }, alt: { type: String, required: true } });
defineEmits(["close"]);

const box = ref(null);
onMounted(() => box.value.showModal());
</script>

<style scoped>
.enlarged {
  margin: auto;
  max-width: 90vw;
  max-height: 90vh;
  overflow: visible;
  background: none;
}
.enlarged::backdrop {
  background: rgba(0, 0, 0, 0.9);
}
.enlarged-image {
  max-width: 100%;
  max-height: 90vh;
  border-radius: 4px;
}
.close-btn {
  position: absolute;
  top: 10px;
  right: 10px;
  background-color: #d50000;
  color: #fff;
  font-size: 1.5rem;
  padding: 5px 10px;
  border-radius: 5px;
}
</style>
