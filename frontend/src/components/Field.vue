<!-- One field of a form with its label and, under it, what the server said about it. -->
<template>
  <div class="field">
    <label :for="id">{{ text }}</label>
    <component :is="long ? 'textarea' : 'input'" :id="id" :value="value" :rows="long ? 5 : undefined" :type="long ? undefined : 'text'" v-bind="$attrs" @input="value = $event.target.value" :aria-invalid="error ? true : undefined" :aria-describedby="error ? `${id}-error` : undefined" />
    <p v-if="error" :id="`${id}-error`" class="field-error" role="alert">{{ error }}</p>
  </div>
</template>

<script setup>
import { useId } from "vue";

defineOptions({ inheritAttrs: false });
defineProps({ text: { type: String, required: true }, error: { type: String, default: "" }, long: Boolean });
const value = defineModel({ type: String });
const id = useId();
</script>
