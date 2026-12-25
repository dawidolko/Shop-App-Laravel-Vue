<!-- The search of the bar. It opens the list of products; on that list it keeps the filters and searches while one types. -->
<template>
  <form class="search" role="search" @submit.prevent="search">
    <label :for="id" class="hidden-text">Search the shop</label>
    <input :id="id" ref="field" v-model="words" type="search" maxlength="100" autocomplete="off" placeholder="Search by name, brand or department" @input="wait" />
    <button type="submit" aria-label="Search"><Icon name="search" /></button>
  </form>
</template>

<script setup>
import { onBeforeUnmount, ref, useId, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import Icon from "@/components/Icon.vue";
import { readFilters, writeFilters } from "@/shelf";

const emit = defineEmits(["done"]);
const id = useId();
const route = useRoute();
const router = useRouter();
const field = ref(null);
const words = ref("");
let timer;

const onList = () => route.name === "products";

function go(method) {
  clearTimeout(timer);
  const kept = onList() ? readFilters(route.query) : {};
  router[method]({ name: "products", query: writeFilters({ ...kept, q: words.value.trim() }) });
}

function wait() {
  clearTimeout(timer);
  if (onList()) timer = setTimeout(() => go("replace"), 300);
}

function search() {
  go("push");
  field.value.blur();
  emit("done");
}

watch(
  () => (onList() ? String(route.query.q ?? "") : ""),
  (asked) => {
    if (asked !== words.value.trim()) words.value = asked;
  },
  { immediate: true }
);
onBeforeUnmount(() => clearTimeout(timer));
defineExpose({ focus: () => field.value.focus() });
</script>

<style scoped>
.search {
  display: flex;
}
.search input {
  border-right: 0;
}
.search button {
  display: grid;
  place-items: center;
  flex: none;
  width: 52px;
  background: var(--ink);
  color: var(--page);
}
.search button:hover {
  background: var(--red);
  color: #fff;
}
input::-webkit-search-cancel-button {
  cursor: pointer;
}
</style>
