<!-- One product: its pictures, the price, the stock and the number to buy. -->
<template>
  <article v-if="product" class="product">
    <div class="pictures">
      <button class="picture" :aria-label="`Enlarge: ${product.title}`" @click="enlarged = true">
        <img :src="picture(pictures[index])" :alt="product.title" />
      </button>
      <template v-if="pictures.length > 1">
        <button class="turn turn-back" aria-label="Previous picture" @click="turn(-1)">
          <i class="fa fa-chevron-left" aria-hidden="true"></i>
        </button>
        <button class="turn turn-on" aria-label="Next picture" @click="turn(1)">
          <i class="fa fa-chevron-right" aria-hidden="true"></i>
        </button>
      </template>
    </div>
    <div class="info">
      <h1 class="page-title">{{ product.title }}</h1>
      <p class="from">
        <RouterLink class="link" :to="{ name: 'brandProducts', params: { brandName: product.brand } }">{{ label(product.brand) }}</RouterLink>
        in
        <RouterLink class="link" :to="{ name: 'categoryProducts', params: { cat: product.category } }">{{
          label(product.category)
        }}</RouterLink>
      </p>
      <p class="prices">
        <span class="price">{{ money(product.final_price) }}</span>
        <template v-if="reduced">
          <s class="old-price">{{ money(product.price) }}</s>
          <span class="discount">{{ Math.round(product.discount_percentage) }}% off</span>
        </template>
      </p>
      <p class="description">{{ product.description }}</p>
      <p class="stock" :class="{ low: product.stock < 20 }">
        <template v-if="product.stock < 1">Sold out</template>
        <template v-else-if="product.stock < 20">Only {{ product.stock }} left</template>
        <template v-else>{{ product.stock }} in stock</template>
      </p>
      <div v-if="product.stock > 0" class="buy">
        <div class="stepper">
          <button aria-label="One less" :disabled="quantity < 2" @click="choose(quantity - 1)">&minus;</button>
          <input
            type="number"
            :value="quantity"
            min="1"
            :max="product.stock"
            aria-label="Quantity"
            @change="choose($event.target.valueAsNumber, $event.target)" />
          <button aria-label="One more" :disabled="quantity >= product.stock" @click="choose(quantity + 1)">+</button>
        </div>
        <button class="btn add" @click="add">Add to cart</button>
      </div>
    </div>
    <EnlargedPicture v-if="enlarged" :src="picture(pictures[index])" :alt="product.title" @close="enlarged = false" />
  </article>
  <ErrorView v-else-if="missing" />
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { RouterLink, useRoute } from "vue-router";
import EnlargedPicture from "@/components/EnlargedPicture.vue";
import ErrorView from "@/views/ErrorView.vue";
import { useCart } from "@/stores/cart";
import { useMessage } from "@/stores/message";
import { api, label, money, picture } from "@/api";

const route = useRoute();
const message = useMessage();
const product = ref(null);
const missing = ref(false);
const index = ref(0);
const quantity = ref(1);
const enlarged = ref(false);

const pictures = computed(() => (product.value.images?.length ? product.value.images : [product.value.thumbnail]));

const reduced = computed(() => product.value.final_price < product.value.price);

function turn(step) {
  index.value = (index.value + step + pictures.value.length) % pictures.value.length;
}

function choose(number, field) {
  if (number > product.value.stock) message.error("No more products available");
  quantity.value = Math.min(Math.max(Math.floor(number) || 1, 1), product.value.stock);
  if (field) field.value = quantity.value;
}

async function add() {
  await useCart().add(product.value, quantity.value);
  quantity.value = 1;
}

onMounted(async () => {
  try {
    product.value = await api(`/products/${route.params.id}`);
  } catch (error) {
    if (error.status === 404) missing.value = true;
    else message.error(error.message);
  }
});
</script>

<style scoped>
.product {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: 48px;
  align-items: start;
}
.pictures {
  position: relative;
}
.picture {
  display: block;
  width: 100%;
  aspect-ratio: 1;
  overflow: hidden;
  background: #f1f1f1;
  cursor: zoom-in;
}
.picture img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.turn {
  position: absolute;
  top: calc(50% - 22px);
  width: 44px;
  height: 44px;
  background: #000;
  color: #fff;
}
.turn:hover {
  color: #facc15;
}
.turn-back {
  left: 0;
}
.turn-on {
  right: 0;
}
.info .page-title {
  margin-bottom: 4px;
}
.from {
  margin: 0 0 20px;
}
.prices {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  gap: 4px 12px;
  margin: 0 0 16px;
  font-size: 1.125rem;
}
.price {
  font-size: 1.75rem;
  font-weight: 700;
}
.discount {
  padding: 1px 8px;
  background: #facc15;
  font-size: 0.9375rem;
  font-weight: 600;
}
.description {
  max-width: 60ch;
  margin: 0 0 20px;
  line-height: 1.65;
}
.stock {
  margin: 0 0 10px;
  color: #15603a;
  font-weight: 500;
}
.stock.low {
  color: #a11616;
}
.buy {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}
.buy .add {
  flex: 0 1 240px;
}
@media (max-width: 720px) {
  .product {
    grid-template-columns: minmax(0, 1fr);
    gap: 20px;
  }
  .buy .add {
    flex: 1 1 160px;
  }
}
</style>
