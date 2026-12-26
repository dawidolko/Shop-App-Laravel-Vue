<!-- The filters of the list. Every change goes to the address at once; the page asks the API again from there.
     shownBrands: The brands somebody has ticked stay in view, whatever the length of the list. -->
<template>
  <div class="filters">
    <fieldset>
      <legend>Department</legend>
      <label v-for="one in [{ name: '', products: null }, ...categories]" :key="one.name" class="choice">
        <input type="radio" name="department" :value="one.name" :checked="filters.category === one.name" @change="set({ category: one.name, brand: [] })" />
        <span>{{ one.name ? label(one.name) : "All departments" }}</span>
        <span v-if="one.name" class="number">{{ one.products }}</span>
      </label>
    </fieldset>

    <fieldset>
      <legend>Price</legend>
      <label v-for="band in [{ text: 'Any price' }, ...BANDS]" :key="band.text" class="choice">
        <input type="radio" name="price" :checked="(band.min ?? '') === filters.min && (band.max ?? '') === filters.max" @change="set({ min: band.min ?? '', max: band.max ?? '' })" />
        <span>{{ band.text }}</span>
      </label>
      <div class="own">
        <label>From<input type="text" inputmode="decimal" maxlength="10" :value="filters.min" :placeholder="prices.highest ? Math.floor(prices.lowest) : ''" @change="own('min', $event.target)" /></label>
        <label>To<input type="text" inputmode="decimal" maxlength="10" :value="filters.max" :placeholder="prices.highest ? Math.ceil(prices.highest) : ''" @change="own('max', $event.target)" /></label>
      </div>
      <p v-if="wrong" class="wrong" role="alert">Write the price as a number, such as 25 or 19.99.</p>
    </fieldset>

    <fieldset>
      <legend>Rating</legend>
      <label v-for="one in ['', ...RATINGS]" :key="one" class="choice">
        <input type="radio" name="rating" :checked="filters.rating === one" @change="set({ rating: one })" />
        <span>{{ one ? `${one} of 5 and better` : "Any rating" }}</span>
      </label>
    </fieldset>

    <fieldset v-if="brands.length">
      <legend>Brand</legend>
      <label v-for="one in shownBrands" :key="one.name" class="choice">
        <input type="checkbox" :value="one.name" :checked="filters.brand.includes(one.name)" @change="turn(one.name)" />
        <span>{{ label(one.name) }}</span>
        <span class="number">{{ one.products }}</span>
      </label>
      <button v-if="brands.length > FEW" class="text-button" :aria-expanded="every" @click="every = !every">{{ every ? "Fewer brands" : `All ${brands.length} brands` }}</button>
    </fieldset>
  </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { label } from "@/api";
import { BANDS, RATINGS } from "@/shelf";

const FEW = 8;

const props = defineProps({
  filters: { type: Object, required: true },
  categories: { type: Array, required: true },
  brands: { type: Array, required: true },
  prices: { type: Object, required: true },
});
const emit = defineEmits(["change"]);

const every = ref(false);
const wrong = ref(false);
const set = (change) => emit("change", change);

const shownBrands = computed(() => {
  const ticked = props.brands.filter((one) => props.filters.brand.includes(one.name));
  const rest = props.brands.filter((one) => !props.filters.brand.includes(one.name));
  return every.value || props.brands.length <= FEW ? props.brands : [...ticked, ...rest].slice(0, Math.max(FEW, ticked.length));
});

function turn(name) {
  const { brand } = props.filters;
  set({ brand: brand.includes(name) ? brand.filter((one) => one !== name) : [...brand, name] });
}

function own(end, field) {
  const typed = field.value.trim().replace(",", ".");
  wrong.value = typed !== "" && !/^\d{1,7}(\.\d{1,2})?$/.test(typed);
  if (!wrong.value) set({ [end]: typed });
}
</script>

<style scoped>
.filters {
  display: grid;
  gap: 22px;
}
fieldset {
  min-width: 0;
  border: 0;
}
legend {
  margin-bottom: 4px;
  font-weight: 750;
  font-stretch: 112%;
}
.choice {
  display: flex;
  align-items: center;
  gap: 10px;
  min-height: 34px;
  cursor: pointer;
}
.choice:hover span:first-of-type {
  text-decoration: underline;
  text-underline-offset: 4px;
}
.number {
  margin-left: auto;
  color: var(--soft);
  font-size: 0.875rem;
  font-variant-numeric: tabular-nums;
}
.own {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
  margin-top: 8px;
}
.own label {
  color: var(--soft);
  font-size: 0.875rem;
}
.own input {
  color: var(--ink);
  font-size: 1rem;
}
.wrong {
  margin-top: 6px;
  color: var(--red-text);
  font-size: 0.875rem;
}
</style>
