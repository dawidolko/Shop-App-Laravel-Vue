<!-- One product: its pictures, the price on its label, the stock, the delivery and what costs about the same. -->
<template>
  <article v-if="product" class="wide product">
    <nav class="way" aria-label="Where you are">
      <RouterLink class="link" :to="{ name: 'products' }">All products</RouterLink>
      <span aria-hidden="true">/</span>
      <RouterLink class="link" :to="{ name: 'products', query: { category: product.category } }">{{ label(product.category) }}</RouterLink>
    </nav>

    <div class="pictures">
      <button class="stand" :aria-label="`Enlarge the picture of ${product.title}`" @click="enlarged = true">
        <ProductPicture :key="shown" :path="shown" :alt="product.title" now />
      </button>
      <div class="rail"></div>
      <div class="under">
        <ul v-if="pictures.length > 1" class="small" aria-label="Pictures">
          <li v-for="(path, number) in pictures" :key="path">
            <button :aria-pressed="index === number" :aria-label="`Picture ${number + 1} of ${pictures.length}`" @click="index = number"><ProductPicture :path="path" /></button>
          </li>
        </ul>
        <p v-if="credit" class="credit">
          The pictures show a similar thing. Photo by {{ credit.author }},
          <a class="link nowrap" :href="credit.page" target="_blank" rel="noopener">{{ credit.licence }}</a>
        </p>
      </div>
    </div>

    <div class="info">
      <h1>{{ product.title }}</h1>
      <p class="from">
        By <RouterLink class="link" :to="{ name: 'products', query: { brand: product.brand } }">{{ label(product.brand) }}</RouterLink>
      </p>
      <p class="about">{{ product.description }}</p>

      <div class="prices">
        <div class="tag" :class="{ red: flagged(product) }"><Price :amount="product.final_price" /></div>
        <p>
          <template v-if="product.final_price < product.price">
            <span class="hidden-text">Before </span><s>{{ money(product.price) }}</s>, {{ Math.round(product.discount_percentage) }}% off<br />
          </template>
          <template v-if="unitPrice(product)">{{ money(unitPrice(product).price) }} for {{ unitPrice(product).unit }}</template>
        </p>
      </div>

      <template v-if="product.stock > 0">
        <div class="buy">
          <Stepper :value="quantity" :most="Math.max(1, product.stock - inCart)" :name="product.title" @choose="quantity = $event" />
          <button class="btn" @click="add">Add to cart</button>
        </div>
        <p v-if="inCart" class="in-cart">
          <Icon name="check" :size="18" /> {{ inCart }} in the cart. <button class="text-button" @click="cart.open = true">Show the cart</button>
        </p>
      </template>
      <p v-else class="gone">Sold out. Look at the products below instead.</p>

      <dl class="facts">
        <div>
          <dt>Stock</dt>
          <dd :class="product.stock < 20 ? 'low' : 'enough'">{{ product.stock < 1 ? "None left" : product.stock < 20 ? `Only ${product.stock} left` : `${product.stock} pieces` }}</dd>
        </div>
        <div v-for="way in cart.ways" :key="way.key">
          <dt>{{ way.name }}</dt>
          <dd>
            {{ way.days[0] }} to {{ way.days[1] }} working days,
            {{ deliveryCost(way, product.final_price * quantity) ? `${money(way.price)}, free from ${money(way.free_from).replace(".00", "")}` : "free" }}
          </dd>
        </div>
        <div>
          <dt>Rating</dt>
          <dd class="rating">
            <span class="track" aria-hidden="true"><span :style="{ width: `${(product.rating / 5) * 100}%` }"></span></span>
            {{ Number(product.rating).toFixed(1) }} of 5, from the sample data
          </dd>
        </div>
      </dl>
    </div>

    <dialog ref="large" class="large" :aria-label="`Picture of ${product.title}`" @close="enlarged = false" @click="enlarged = false">
      <button class="square" aria-label="Close the picture"><Icon name="close" :size="28" /></button>
      <img v-if="enlarged" :src="picture(shown)" :alt="product.title" />
    </dialog>

    <section v-if="related.length" class="related" aria-labelledby="related">
      <div class="heading">
        <h2 id="related">{{ label(product.category) }} close in price</h2>
        <RouterLink class="link" :to="{ name: 'products', query: { category: product.category } }">The whole department</RouterLink>
      </div>
      <Shelf :products="related" />
    </section>
  </article>

  <ErrorView v-else-if="missing" title="This product is not in the shop" text="It may have been taken off the shelf, or the address has a mistake in it." />
  <div v-else class="wide loading" :role="failed ? 'alert' : 'status'">
    <template v-if="failed">
      <p>{{ failed }}</p>
      <button class="btn" @click="load">Try again</button>
    </template>
    <span v-else class="hidden-text">The product is loading</span>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from "vue";
import { RouterLink, useRoute } from "vue-router";
import Icon from "@/components/Icon.vue";
import Price from "@/components/Price.vue";
import ProductPicture from "@/components/ProductPicture.vue";
import Shelf from "@/components/Shelf.vue";
import Stepper from "@/components/Stepper.vue";
import ErrorView from "@/views/ErrorView.vue";
import credits from "@/pictures.json";
import { api, label, money, picture } from "@/api";
import { deliveryCost, flagged, unitPrice } from "@/shelf";
import { useCart } from "@/stores/cart";

const route = useRoute();
const cart = useCart();
const product = ref(null);
const related = ref([]);
const missing = ref(false);
const failed = ref("");
const index = ref(0);
const quantity = ref(1);
const enlarged = ref(false);
const large = ref(null);

const pictures = computed(() => (product.value.images?.length ? product.value.images : [product.value.thumbnail]));
const shown = computed(() => pictures.value[index.value]);
const credit = computed(() => product.value.thumbnail.startsWith("/products/") && credits[product.value.id]);
const inCart = computed(() => cart.pieces(product.value.id));

async function add() {
  if (await cart.add(product.value, quantity.value)) {
    quantity.value = 1;
    cart.open = true;
  }
}

async function load() {
  failed.value = "";
  try {
    if (!/^\d+$/.test(route.params.id)) throw Object.assign(new Error(), { status: 404 });
    product.value = await api(`/products/${route.params.id}`);
  } catch (error) {
    if (error.status === 404) missing.value = true;
    else failed.value = error.message;
    return;
  }
  cart.department = product.value.category;
  document.title = `${product.value.title}, ShopApp`;
  cart.loadWays();
  related.value = await api(`/products/${product.value.id}/related`).catch(() => []);
}

watch(enlarged, (open) => (open ? large.value.showModal() : large.value.close()));
onBeforeUnmount(() => (cart.department = ""));
load();
</script>

<style scoped>
.nowrap {
  white-space: nowrap;
}
.product {
  display: grid;
  grid-template-columns: minmax(0, 1.12fr) minmax(0, 1fr);
  gap: 14px clamp(28px, 4.5vw, 76px);
  align-items: start;
  padding-block: 16px clamp(40px, 5vw, 72px);
}
.way {
  grid-column: 1 / -1;
  display: flex;
  gap: 10px;
  font-size: 0.9375rem;
}
.way a {
  min-height: 25px;
}
.stand {
  display: block;
  width: 100%;
  height: clamp(320px, 62vh, 640px);
  background: var(--wall);
  cursor: zoom-in;
}
.rail {
  height: 16px;
  background: var(--rail);
}
.under {
  display: flex;
  align-items: flex-start;
  gap: 18px;
  padding-top: 12px;
}
.small {
  display: flex;
  flex: none;
  gap: 8px;
}
.small button {
  display: block;
  width: 84px;
  height: 84px;
  background: var(--wall);
}
.small button:hover {
  box-shadow: 0 0 0 1px var(--edge);
}
.small button[aria-pressed="true"] {
  box-shadow: 0 5px 0 var(--red);
}
.credit {
  max-width: 44ch;
  color: var(--soft);
  font-size: 0.875rem;
}
.from {
  margin: 8px 0 14px;
}
.about {
  max-width: 56ch;
  font-size: 1.0625rem;
}
.prices {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 10px 18px;
  margin: 24px 0 20px;
}
.prices p {
  color: var(--soft);
}
.tag {
  padding: 16px 20px 14px;
  background: #fff;
  color: #14171a;
  font-size: clamp(2.5rem, 1.8rem + 2.2vw, 3.5rem);
  box-shadow: 0 0 0 2px light-dark(#14171a, transparent);
}
.tag.red {
  background: var(--red);
  color: #fff;
  box-shadow: none;
}
.buy {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}
.buy .btn {
  flex: 0 1 280px;
}
.in-cart {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 4px 8px;
  margin-top: 12px;
  color: var(--good);
  font-weight: 650;
}
.gone {
  font-weight: 700;
}
.facts {
  max-width: 620px;
  margin-top: 26px;
  border-top: 2px solid var(--ink);
}
.facts div {
  display: grid;
  grid-template-columns: 180px minmax(0, 1fr);
  gap: 4px 16px;
  padding: 11px 0;
  border-bottom: 1px solid var(--line);
}
dt {
  font-weight: 650;
}
dd {
  color: var(--soft);
}
.enough {
  color: var(--good);
}
.low {
  color: var(--red-text);
}
.rating {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 4px 12px;
}
.track {
  width: 96px;
  height: 8px;
  background: var(--line);
}
.track span {
  display: block;
  height: 100%;
  background: var(--ink);
}
.large {
  width: 100vw;
  height: 100dvh;
  max-width: none;
  max-height: none;
  padding: 0;
  border: 0;
  background: light-dark(#e4e8eb, #555f67);
  cursor: zoom-out;
}
.large img {
  width: 100%;
  height: 100%;
  padding: 24px;
  object-fit: contain;
}
.large .square {
  position: absolute;
  right: 12px;
  top: 12px;
  background: #14171a;
  color: #fff;
}
.related {
  grid-column: 1 / -1;
  padding-top: clamp(26px, 3.4vw, 46px);
}
.heading {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  justify-content: space-between;
  gap: 4px 24px;
  margin-bottom: 18px;
}
.loading {
  display: grid;
  align-content: start;
  justify-items: start;
  gap: 16px;
  min-height: 70vh;
  padding-block: 40px;
}
@media (max-width: 860px) {
  .product {
    grid-template-columns: minmax(0, 1fr);
    gap: 14px;
  }
  .stand {
    height: min(86vw, 52vh);
  }
  .small button {
    width: 64px;
    height: 64px;
  }
  .buy .btn {
    flex: 1 1 170px;
  }
  .prices {
    margin: 18px 0;
  }
}
@media (max-width: 480px) {
  .facts div {
    grid-template-columns: minmax(0, 1fr);
    gap: 0;
  }
}
</style>
