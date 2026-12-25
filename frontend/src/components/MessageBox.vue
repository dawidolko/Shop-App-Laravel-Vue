<!-- The message box of the whole application (stores/message.js). -->
<template>
  <dialog ref="box" class="message-box" :class="message.type" @close="message.close()" @click.self="box.close()">
    <p role="status">{{ message.text }}</p>
    <button class="message-close" @click="box.close()">Close</button>
  </dialog>
</template>

<script setup>
import { ref, watch } from "vue";
import { useMessage } from "@/stores/message";

const message = useMessage();
const box = ref(null);

watch(
  () => message.text,
  (text) => {
    if (text && !box.value.open) box.value.showModal();
    if (!text && box.value.open) box.value.close();
  }
);
</script>

<style scoped>
.message-box {
  margin: auto;
  padding: 20px;
  border-radius: 4px;
  min-width: min(300px, 90vw);
  max-width: min(90vw, 480px);
  text-align: center;
}
.message-box::backdrop {
  background: rgba(0, 0, 0, 0.5);
}
.message-box.error {
  background-color: #f8d7da;
  color: #721c24;
}
.message-box.success {
  background-color: #d4edda;
  color: #155724;
}
.message-close {
  margin-top: 10px;
  padding: 6px 12px;
  background: #ccc;
  color: #212529;
}
</style>
