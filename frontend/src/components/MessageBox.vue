<!-- The message at the bottom of the window. It leaves by itself after a while, but not while someone is on it.
  While the drawer of the cart is open it stands in the drawer (docked), because nothing behind a dialog can be pressed. -->
<template>
  <div class="place" :class="{ docked }" aria-live="polite">
    <div v-if="message.text" :key="message.text" class="box" :class="message.type" :role="message.type === 'error' ? 'alert' : undefined" @mouseenter="stay" @mouseleave="leave" @focusin="stay" @focusout="leave">
      <p>{{ message.text }}</p>
      <button v-if="message.action" class="act" @click="act">{{ message.action.text }}</button>
      <button class="square" aria-label="Close the message" @click="message.close()"><Icon name="close" :size="18" /></button>
    </div>
  </div>
</template>

<script setup>
import { onBeforeUnmount, watch } from "vue";
import Icon from "@/components/Icon.vue";
import { useMessage } from "@/stores/message";

defineProps({ docked: Boolean });
const message = useMessage();
let timer;

const stay = () => clearTimeout(timer);
function leave() {
  stay();
  timer = setTimeout(() => message.close(), 6000);
}

function act() {
  const { act: work } = message.action;
  message.close();
  work();
}

watch(
  () => message.text,
  (text) => (text ? leave() : stay()),
  { immediate: true }
);
onBeforeUnmount(stay);
</script>

<style scoped>
.place {
  position: fixed;
  left: 50%;
  bottom: 20px;
  z-index: 60;
  width: max-content;
  max-width: calc(100vw - 32px);
  translate: -50% 0;
}
.place.docked {
  position: static;
  width: auto;
  max-width: none;
  translate: none;
}
.docked .box {
  box-shadow: none;
}
.docked .box p {
  margin-right: auto;
}
.box {
  display: flex;
  align-items: center;
  gap: 6px 18px;
  padding-left: 20px;
  background: var(--ink);
  color: var(--page);
  box-shadow: 0 12px 30px rgb(0 0 0 / 0.28);
  animation: rise 0.2s ease-out;
}
.box p {
  padding: 13px 0;
  font-weight: 600;
}
.box.error {
  background: var(--red);
  color: #fff;
}
.act {
  flex: none;
  min-height: 44px;
  font-weight: 700;
  text-decoration: underline;
  text-underline-offset: 4px;
}
.box :focus-visible {
  outline-color: currentColor;
  outline-offset: -4px;
}
@keyframes rise {
  from {
    transform: translateY(12px);
    opacity: 0;
  }
}
</style>
