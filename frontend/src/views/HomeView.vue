<!--
  The start page: one thing from every department on the front shelf, the departments with their photos, the largest
  reductions and the bands of the budget. Every number comes from the catalogue.
  FRONT: The six things at the front: one from every department, chosen for their pictures.
-->
<template>
  <section class="front">
    <div class="wide opening">
      <h1>{{ total ? `${total} things on ${categories.length} shelves` : "Everything on the shelves" }}</h1>
      <div class="beside">
        <p>Phones, laptops, scents, skincare, groceries and things for the home. Fill the cart and place a sample order in a minute.</p>
        <RouterLink class="btn" :to="{ name: 'products' }">See all products</RouterLink>
      </div>
    </div>
    <Shelf v-if="front.length" class="front-shelf" :products="front" :columns="6" heading="h2" sliding now />
    <div v-else class="waiting" :class="{ failed }">
      <p v-if="failed" role="alert">{{ failed }} <button class="text-button" @click="load">Try again</button></p>
    </div>
  </section>

  <section v-if="departments.length" class="wide" aria-labelledby="departments">
    <h2 id="departments">Departments</h2>
    <ul class="departments">
      <li v-for="one in departments" :key="one.name">
        <RouterLink :to="{ name: 'products', query: { category: one.name } }">
          <img :src="`/departments/${one.name}.webp`" alt="" width="1000" height="750" loading="lazy" />
          <span class="plate"
            ><strong>{{ label(one.name) }}</strong> {{ one.products }} products from {{ money(one.lowest) }}</span
          >
        </RouterLink>
      </li>
    </ul>
  </section>

  <section v-if="reduced.length" class="wide" aria-labelledby="reduced">
    <div class="heading">
      <h2 id="reduced">Reduced the most</h2>
      <RouterLink class="link" :to="{ name: 'products', query: { sort: 'discount' } }">All reductions</RouterLink>
    </div>
    <Shelf :products="reduced" />
  </section>

  <section v-if="bands.length" class="wide" aria-labelledby="budget">
    <h2 id="budget">What fits the budget</h2>
    <ul class="bands">
      <li v-for="band in bands" :key="band.text">
        <RouterLink :to="{ name: 'products', query: band.query }">
          <span class="band-text">{{ band.text }}</span>
          <span class="band-count">{{ band.count }} {{ band.count === 1 ? "product" : "products" }}</span>
          <span class="band-wall"><ProductPicture v-for="one in band.shown" :key="one.id" :path="one.thumbnail" /></span>
        </RouterLink>
      </li>
    </ul>
  </section>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { RouterLink } from "vue-router";
import ProductPicture from "@/components/ProductPicture.vue";
import Shelf from "@/components/Shelf.vue";
import { api, label, money } from "@/api";
import { BANDS } from "@/shelf";

const FRONT = [3, 10, 12, 20, 24, 29];

const products = ref([]);
const categories = ref([]);
const total = ref(0);
const failed = ref("");

const front = computed(() => FRONT.flatMap((id) => products.value.find((one) => one.id === id) ?? []));
const reduced = computed(() => [...products.value].sort((a, b) => b.discount_percentage - a.discount_percentage).filter((one) => !FRONT.includes(one.id)).slice(0, 4));
const departments = computed(() =>
  categories.value.map((one) => ({ ...one, lowest: Math.min(...products.value.filter((product) => product.category === one.name).map((product) => product.final_price)) }))
);
const bands = computed(() =>
  BANDS.map(({ text, min, max }) => {
    const inside = products.value.filter((one) => one.final_price >= Number(min ?? 0) && one.final_price <= Number(max ?? Infinity));
    return { text, count: inside.length, shown: inside.filter((one) => !FRONT.includes(one.id)).slice(0, 3), query: { ...(min && { min }), ...(max && { max }) } };
  }).filter((band) => band.count)
);

async function load() {
  failed.value = "";
  try {
    const answer = await api("/catalogue?per_page=60");
    products.value = answer.products;
    categories.value = answer.categories;
    total.value = answer.total;
  } catch (error) {
    failed.value = error.message;
  }
}

onMounted(load);
</script>

<style scoped>
section {
  padding-block: clamp(30px, 4vw, 52px) 0;
}
section:last-child {
  padding-bottom: clamp(40px, 5vw, 72px);
}
h2 {
  margin-bottom: 18px;
}
.front {
  padding-top: clamp(20px, 2.4vw, 34px);
}
.opening {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 16px 48px;
  padding-bottom: clamp(18px, 2vw, 28px);
}
.opening h1 {
  max-width: 13ch;
  font-size: clamp(2.125rem, 1.4rem + 3.1vw, 4rem);
}
.beside {
  display: flex;
  align-items: center;
  gap: 16px 32px;
  max-width: 660px;
}
.beside .btn {
  flex: none;
}
.waiting {
  display: grid;
  place-items: center;
  height: clamp(230px, 17vw, 300px);
  border-bottom: 12px solid var(--rail);
  background: var(--wall);
}
.waiting.failed {
  color: #14171a;
}
.waiting .text-button {
  color: inherit;
}
.departments {
  display: grid;
  grid-template-columns: repeat(12, 1fr);
  gap: 12px;
}
.departments li {
  grid-column: span 4;
}
.departments li:nth-child(1),
.departments li:nth-child(5) {
  grid-column: span 5;
}
.departments li:nth-child(2),
.departments li:nth-child(6) {
  grid-column: span 4;
}
.departments li:nth-child(3),
.departments li:nth-child(4) {
  grid-column: span 3;
}
.departments a {
  position: relative;
  display: block;
  height: clamp(200px, 19vw, 310px);
  overflow: hidden;
}
.departments img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.35s;
}
.departments a:hover img {
  transform: scale(1.05);
}
.plate {
  position: absolute;
  left: 0;
  bottom: 0;
  padding: 9px 16px 9px 14px;
  background: #fff;
  color: #14171a;
  font-size: 0.9375rem;
  transition: background 0.15s;
}
.plate strong {
  display: block;
  font-size: 1.1875rem;
  font-weight: 800;
  font-stretch: 116%;
  letter-spacing: -0.01em;
  line-height: 1.2;
}
.departments a:hover .plate {
  background: var(--red);
  color: #fff;
}
.heading {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  justify-content: space-between;
  gap: 4px 24px;
  margin-bottom: 18px;
}
.heading h2 {
  margin: 0;
}
.bands {
  border-top: 3px solid var(--ink);
}
.bands a {
  display: grid;
  grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.7fr) 288px;
  align-items: center;
  gap: 24px;
  border-bottom: 1px solid var(--line);
  transition: background 0.15s;
}
.bands a:hover {
  background: var(--quiet);
}
.bands a:hover .band-text {
  color: var(--red-text);
}
.band-text {
  font-size: clamp(1.25rem, 0.9rem + 1.5vw, 2rem);
  font-weight: 800;
  font-stretch: 118%;
  letter-spacing: -0.02em;
  line-height: 1.1;
}
.band-count {
  color: var(--soft);
}
.band-wall {
  display: flex;
  background: var(--wall);
}
.band-wall img {
  width: 96px;
  height: 84px;
}
@media (max-width: 1100px) {
  .front-shelf {
    padding-inline: var(--side);
  }
  .opening {
    display: grid;
    align-items: start;
  }
  .opening h1 {
    max-width: none;
  }
}
@media (max-width: 860px) {
  .departments li:nth-child(n) {
    grid-column: span 6;
  }
}
@media (max-width: 640px) {
  .beside {
    display: grid;
    justify-items: start;
  }
  .departments {
    gap: 8px;
  }
  .departments a {
    height: 46vw;
  }
  .plate {
    padding: 7px 10px;
    font-size: 0.8125rem;
  }
  .plate strong {
    font-size: 1rem;
  }
  .bands a {
    grid-template-columns: minmax(0, 1fr) 148px;
    gap: 0 12px;
  }
  .band-text {
    align-self: end;
  }
  .band-count {
    grid-row: 2;
    align-self: start;
    font-size: 0.9375rem;
  }
  .band-wall {
    grid-area: 1 / 2 / 3 / 3;
  }
  .band-wall img {
    width: 74px;
    height: 74px;
  }
  .band-wall img:nth-child(n + 3) {
    display: none;
  }
}
</style>
