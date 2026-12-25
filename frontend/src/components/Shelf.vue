<!--
  Products on a shelf: one wall behind them, one rail under them and a price label on its edge. The rail runs on from one
  product to the next, so a row reads as one shelf. The start page, the list and "Close in price" share it.
-->
<template>
  <ul class="shelf" :class="{ sliding, four: products.length === 4 }" :style="{ '--most': columns }">
    <li v-for="(product, index) in products" :key="product.id" class="place">
      <div class="wall">
        <ProductPicture :path="product.thumbnail" :now="now && index < 6" />
        <span v-if="product.stock < 1" class="gone">Sold out</span>
      </div>
      <div class="rail"></div>
      <div class="label">
        <div class="tag" :class="{ red: flagged(product) }"><Price :amount="product.final_price" /></div>
        <button class="add" :class="{ taken: cart.pieces(product.id) }" :disabled="product.stock < 1" :aria-label="addText(product)" @click="add(product)">
          <span v-if="cart.pieces(product.id)" aria-hidden="true">{{ cart.pieces(product.id) }}</span>
          <Icon v-else name="plus" />
        </button>
      </div>
      <div class="text">
        <component :is="heading" class="name">
          <RouterLink :to="{ name: 'product', params: { id: product.id } }">{{ product.title }}</RouterLink>
        </component>
        <p class="small">
          <template v-if="product.final_price < product.price"><span class="hidden-text">Before </span><span><s>{{ money(product.price) }}</s><template v-if="flagged(product)">, {{ Math.round(product.discount_percentage) }}% off</template></span></template>
          <span v-if="unitPrice(product)">{{ money(unitPrice(product).price) }} for {{ unitPrice(product).unit }}</span>
        </p>
      </div>
    </li>
  </ul>
</template>

<script setup>
import { RouterLink } from "vue-router";
import Icon from "@/components/Icon.vue";
import Price from "@/components/Price.vue";
import ProductPicture from "@/components/ProductPicture.vue";
import { money } from "@/api";
import { flagged, unitPrice } from "@/shelf";
import { useCart } from "@/stores/cart";
import { useMessage } from "@/stores/message";

defineProps({
  products: { type: Array, required: true },
  columns: { type: Number, default: 4 },
  heading: { type: String, default: "h3" },
  sliding: Boolean,
  now: Boolean,
});

const cart = useCart();

function addText(product) {
  const pieces = cart.pieces(product.id);
  if (product.stock < 1) return `Sold out: ${product.title}`;
  return pieces ? `Add another ${product.title}, ${pieces} in the cart` : `Add to cart: ${product.title}`;
}

async function add(product) {
  if (await cart.add(product)) useMessage().success(`${product.title} is in the cart.`, { text: "Show the cart", act: () => (cart.open = true) });
}
</script>

<style scoped>
.shelf {
  display: grid;
  grid-template-columns: repeat(var(--most), minmax(0, 1fr));
  row-gap: 34px;
}
.place {
  position: relative;
  display: flex;
  flex-direction: column;
}
.wall {
  position: relative;
  aspect-ratio: 1;
  overflow: hidden;
  background: var(--wall);
}
.wall img {
  transform-origin: bottom;
  transition: transform 0.25s;
}
.place:hover .wall img {
  transform: scale(1.05);
}
.rail {
  height: 12px;
  background: var(--rail);
}
.label {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 8px;
  margin-top: -20px;
  padding: 0 12px;
  pointer-events: none;
}
.tag {
  padding: 9px 12px 8px;
  background: #fff;
  color: #14171a;
  font-size: clamp(1.375rem, 1rem + 0.9vw, 1.75rem);
  box-shadow: 0 0 0 1px light-dark(#14171a, transparent);
}
.tag.red {
  background: var(--red);
  color: #fff;
  box-shadow: none;
}
.add {
  pointer-events: auto;
  display: grid;
  place-items: center;
  flex: none;
  width: 46px;
  height: 46px;
  background: var(--ink);
  color: var(--page);
  font-weight: 800;
}
.add:hover {
  background: var(--red);
  color: #fff;
}
.add.taken {
  background: var(--good);
}
.add.taken:hover {
  background: var(--red);
}
.add:disabled {
  background: var(--edge);
}
.gone {
  position: absolute;
  left: 0;
  top: 14px;
  padding: 4px 10px;
  background: #14171a;
  color: #fff;
  font-size: 0.875rem;
  font-weight: 750;
}
.text {
  padding: 10px 12px 0;
}
.name {
  font-size: 1.0625rem;
  font-weight: 650;
  font-stretch: 100%;
  letter-spacing: 0;
  line-height: 1.3;
}
.name a::after {
  content: "";
  position: absolute;
  inset: 0;
}
.name a:focus-visible {
  outline: none;
}
.name a:focus-visible::after {
  outline: 3px solid var(--ink);
  outline-offset: 2px;
}
.place:hover .name a {
  text-decoration: underline;
  text-decoration-color: var(--red-text);
  text-decoration-thickness: 2px;
  text-underline-offset: 4px;
}
.small {
  display: flex;
  flex-wrap: wrap;
  gap: 0 14px;
  margin-top: 3px;
  color: var(--soft);
  font-size: 0.875rem;
}
@media (max-width: 1180px) {
  .shelf:not(.sliding, .four) {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}
@media (max-width: 1100px) {
  .sliding {
    grid-template-columns: none;
    grid-auto-flow: column;
    grid-auto-columns: minmax(210px, 30vw);
    overflow-x: auto;
    padding-bottom: 6px;
    scroll-snap-type: x proximity;
    scrollbar-width: thin;
  }
  .sliding .place {
    scroll-snap-align: start;
  }
}
@media (min-width: 641px) and (max-width: 860px) {
  .four .label {
    padding: 0 6px;
  }
  .four .tag {
    padding: 8px 8px 7px;
    font-size: 1.25rem;
  }
}
@media (max-width: 640px) {
  .shelf:not(.sliding) {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .sliding {
    grid-auto-columns: 44vw;
  }
  .rail {
    height: 10px;
  }
  .label {
    padding: 0 8px;
  }
  .text {
    padding: 8px 8px 0;
  }
  .tag {
    padding: 8px 8px 7px;
    font-size: 1.1875rem;
  }
  .name {
    font-size: 1rem;
  }
}
@media (max-width: 360px) {
  .label {
    gap: 4px;
    padding: 0 4px;
  }
  .tag {
    padding: 7px 5px 6px;
    font-size: 1rem;
  }
  .add {
    width: 40px;
    height: 40px;
  }
}
</style>
