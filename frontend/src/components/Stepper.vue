<!-- The number of pieces: two buttons and a field that stays between one and the stock. -->
<template>
  <div class="stepper" role="group" :aria-label="`Pieces: ${name}`">
    <button :aria-label="`One less: ${name}`" :disabled="value < 2" @click="$emit('choose', value - 1)"><Icon name="minus" :size="18" /></button>
    <input type="number" inputmode="numeric" :value="value" min="1" :max="most" :aria-label="`Pieces of ${name}`" @change="typed($event.target)" />
    <button :aria-label="`One more: ${name}`" :disabled="value >= most" @click="$emit('choose', value + 1)"><Icon name="plus" :size="18" /></button>
  </div>
</template>

<script setup>
import Icon from "@/components/Icon.vue";

const props = defineProps({ value: { type: Number, required: true }, most: { type: Number, required: true }, name: { type: String, required: true } });
const emit = defineEmits(["choose"]);

function typed(field) {
  const wanted = Math.min(Math.max(Math.floor(field.valueAsNumber) || 1, 1), props.most);
  field.value = wanted;
  emit("choose", wanted);
}
</script>

<style scoped>
.stepper {
  display: inline-flex;
  border: 1px solid var(--edge);
}
.stepper button {
  display: grid;
  place-items: center;
  width: 44px;
  height: 44px;
}
.stepper button:hover:not(:disabled) {
  background: var(--ink);
  color: var(--page);
}
.stepper button:disabled {
  color: var(--edge);
}
.stepper input {
  width: 48px;
  min-height: 44px;
  padding: 0;
  border: 0;
  font-weight: 700;
  text-align: center;
  appearance: textfield;
}
.stepper input::-webkit-inner-spin-button {
  display: none;
}
</style>
