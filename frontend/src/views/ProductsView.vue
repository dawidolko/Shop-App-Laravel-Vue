<!--
  The list of products. The filters live in the address, so a list can be shared, reloaded and left with the back button.
  A wide screen shows them beside the shelves, a narrow one in a dialog.
  way: The first way out when nothing fits: the same words in the whole shop, and without words one filter
  less.
  load: Answers can come in another order than the questions; only the last question counts.
-->
<template>
  <div class="wide list">
    <header class="head">
      <h1>{{ title }}</h1>
      <p role="status">{{ failed ? "" : answer ? `${answer.total} ${answer.total === 1 ? "product" : "products"}` : "Looking on the shelves" }}</p>
      <div class="tools">
        <button v-if="!wide" class="btn btn-plain" @click="panel.showModal()"><Icon name="filter" :size="20" /> Filters{{ marks.length ? ` (${marks.length})` : "" }}</button>
        <label class="sort">
          <span>Sort by</span>
          <select class="picker" :value="filters.sort" @change="change({ sort: $event.target.value })">
            <option v-for="(text, key) in ORDERS" :key="key" :value="key">{{ text }}</option>
          </select>
        </label>
      </div>
    </header>

    <aside v-if="wide && answer" class="beside" aria-label="Filters">
      <Filters v-bind="choices" :filters="filters" @change="change" />
    </aside>

    <div class="shelves" :class="{ alone: !wide }">
      <ul v-if="marks.length" class="marks" aria-label="Chosen filters">
        <li v-for="mark in marks" :key="mark.text">
          <button :aria-label="`Remove the filter ${mark.text}`" @click="change(mark.without)">{{ mark.text }} <Icon name="close" :size="16" /></button>
        </li>
        <li><RouterLink class="link" :to="{ name: 'products' }">Clear all</RouterLink></li>
      </ul>

      <div v-if="failed" class="nothing" role="alert">
        <h2>The shelves did not load</h2>
        <p>{{ failed }}</p>
        <button class="btn" @click="load">Try again</button>
      </div>
      <template v-else-if="answer">
        <Shelf v-if="products.length" :products="products" heading="h2" :class="{ stale: loading }" now />
        <div v-else class="nothing">
          <h2>Nothing on the shelves fits</h2>
          <p>{{ filters.q ? `No product has "${filters.q}" in its name, brand or description${marks.length > 1 ? " and fits the other filters" : ""}.` : "No product fits all the chosen filters." }}</p>
          <button v-if="marks.length > 1" class="btn" @click="router.push(way.to)">{{ way.text }}</button>
          <RouterLink class="btn" :class="{ 'btn-plain': marks.length > 1 }" :to="{ name: 'products' }">See all products</RouterLink>
        </div>
        <button v-if="answer.page < answer.pages" class="btn btn-plain more" :disabled="loading" @click="more">Show more products</button>
      </template>
      <ul v-else class="waiting" aria-hidden="true">
        <li v-for="place in 8" :key="place"></li>
      </ul>
    </div>

    <dialog v-if="!wide" ref="panel" class="panel" aria-labelledby="panel-title">
      <div class="panel-head">
        <h2 id="panel-title">Filters</h2>
        <button class="square" aria-label="Close the filters" @click="panel.close()"><Icon name="close" /></button>
      </div>
      <Filters v-if="answer" v-bind="choices" :filters="filters" @change="change" />
      <div class="panel-foot">
        <button class="btn" @click="panel.close()">Show {{ answer?.total ?? 0 }} {{ answer?.total === 1 ? "product" : "products" }}</button>
      </div>
    </dialog>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from "vue";
import { RouterLink, useRoute, useRouter } from "vue-router";
import Filters from "@/components/Filters.vue";
import Icon from "@/components/Icon.vue";
import Shelf from "@/components/Shelf.vue";
import { api, label, money } from "@/api";
import { askApi, BANDS, ORDERS, readFilters, writeFilters } from "@/shelf";

const props = defineProps({ categories: { type: Array, required: true } });

const route = useRoute();
const router = useRouter();
const answer = ref(null);
const products = ref([]);
const loading = ref(false);
const failed = ref("");
const panel = ref(null);
let asked = 0;

const room = matchMedia("(min-width: 1000px)");
const wide = ref(room.matches);
const measure = () => (wide.value = room.matches);
room.addEventListener("change", measure);
onBeforeUnmount(() => room.removeEventListener("change", measure));

const filters = computed(() => readFilters(route.query));
const choices = computed(() => ({
  categories: (props.categories.length ? props.categories : answer.value.categories.map((one) => one.name)).map((name) => ({
    name,
    products: answer.value.categories.find((one) => one.name === name)?.products ?? 0,
  })),
  brands: answer.value.brands,
  prices: answer.value.prices,
}));

const title = computed(() => {
  const { q, category, brand } = filters.value;
  if (q) return `"${q}"`;
  if (category) return label(category);
  return brand.length === 1 ? label(brand[0]) : "All products";
});

const marks = computed(() => {
  const { q, category, brand, min, max, rating } = filters.value;
  const band = BANDS.find((one) => (one.min ?? "") === min && (one.max ?? "") === max);
  const price = min && max ? `${money(min)} to ${money(max)}` : min ? `From ${money(min)}` : `Up to ${money(max)}`;
  return [
    category && { text: label(category), without: { category: "", brand: [] } },
    q && { text: `"${q}"`, without: { q: "" } },
    (min || max) && { text: band?.text ?? price, without: { min: "", max: "" } },
    rating && { text: `${rating} and better`, without: { rating: "" } },
    ...brand.map((name) => ({ text: label(name), without: { brand: brand.filter((one) => one !== name) } })),
  ].filter(Boolean);
});

const way = computed(() => {
  const { q } = filters.value;
  if (q) return { text: "Search the whole shop", to: { name: "products", query: { q } } };
  const last = marks.value.at(-1);
  return { text: `Remove ${last.text}`, to: { name: "products", query: writeFilters({ ...filters.value, ...last.without }) } };
});

const change = (part) => router.push({ name: "products", query: writeFilters({ ...filters.value, ...part }) });

async function load(page = 1) {
  const mine = ++asked;
  loading.value = true;
  failed.value = "";
  try {
    const found = await api(`/catalogue?${askApi(filters.value, page)}`);
    if (mine !== asked) return;
    products.value = page > 1 ? [...products.value, ...found.products] : found.products;
    answer.value = found;
    document.title = `${title.value}, ShopApp`;
  } catch (error) {
    if (mine === asked) failed.value = error.message;
  }
  if (mine === asked) loading.value = false;
}

const more = () => load(answer.value.page + 1);

watch(() => askApi(filters.value), () => route.name === "products" && load(), { immediate: true });
</script>

<style scoped>
.list {
  display: grid;
  grid-template-columns: 236px minmax(0, 1fr);
  align-items: start;
  gap: 18px clamp(24px, 3vw, 44px);
  padding-block: clamp(20px, 2.4vw, 32px) clamp(40px, 5vw, 72px);
}
.head {
  grid-column: 1 / -1;
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  gap: 8px 22px;
}
.head h1 {
  max-width: 100%;
}
.head p {
  padding-bottom: 0.3em;
  color: var(--soft);
}
.tools {
  display: flex;
  align-items: flex-end;
  gap: 10px;
  margin-left: auto;
}
.sort {
  display: flex;
  align-items: center;
  gap: 12px;
}
.sort span {
  flex: none;
  color: var(--soft);
}
.sort select {
  width: 214px;
}
.beside {
  position: sticky;
  top: calc(var(--bar) + 60px);
  max-height: calc(100dvh - var(--bar) - 76px);
  padding: 0 14px 40px 3px;
  mask-image: linear-gradient(#000 calc(100% - 44px), transparent);
  overflow-y: auto;
  scrollbar-width: thin;
}
.shelves {
  min-width: 0;
}
.alone {
  grid-column: 1 / -1;
}
.marks {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
  margin-bottom: 16px;
}
.marks button {
  display: flex;
  align-items: center;
  gap: 8px;
  min-height: 38px;
  padding: 4px 10px 4px 14px;
  background: var(--quiet);
  font-weight: 600;
  overflow-wrap: anywhere;
  text-align: left;
}
.marks button:hover {
  background: var(--ink);
  color: var(--page);
}
.marks .link {
  margin-left: 6px;
}
.stale {
  opacity: 0.55;
  transition: opacity 0.2s 0.15s;
}
.nothing {
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
  padding: 34px 0;
}
.nothing h2,
.nothing p {
  flex: 1 1 100%;
  overflow-wrap: anywhere;
}
.more {
  display: flex;
  margin: 36px auto 0;
}
.waiting {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  row-gap: 130px;
}
.waiting li {
  aspect-ratio: 1;
  border-bottom: 12px solid var(--rail);
  background: var(--wall);
}
.panel {
  width: 100vw;
  max-width: 480px;
  height: 100dvh;
  max-height: none;
  margin: 0 0 0 auto;
  padding: 0 20px;
  border: 0;
  background: var(--page);
  color: var(--ink);
}
.panel::backdrop {
  background: rgb(8 10 12 / 0.55);
}
.panel-head,
.panel-foot {
  position: sticky;
  z-index: 1;
  background: var(--page);
}
.panel-head {
  top: 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-right: -14px;
  padding: 8px 0;
}
.panel-foot {
  bottom: 0;
  padding: 14px 0 18px;
}
.panel-foot .btn {
  width: 100%;
}
@media (max-width: 1180px) {
  .waiting {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}
@media (max-width: 640px) {
  .tools {
    width: 100%;
    margin: 0;
  }
  .tools > * {
    flex: 1 1 0;
    min-width: 0;
  }
  .sort span {
    position: absolute;
    clip-path: inset(50%);
  }
  .sort select {
    width: 100%;
    min-height: 48px;
  }
  .tools .btn {
    padding-inline: 10px;
  }
  .waiting {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
</style>
