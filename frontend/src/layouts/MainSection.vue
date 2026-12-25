<!-- The home page: the banner and the whole catalogue. -->
<template>
  <div>
    <div class="hero">
      <img src="/hero.webp" alt="" width="1600" height="600" class="hero-picture" />
      <div class="hero-text">
        <h1>Phones, laptops, scents and groceries in one shop</h1>
        <p class="hero-line">{{ products.length ? `${products.length} products in ${categories} categories` : "\u00a0" }}</p>
        <a href="#products" class="btn btn-accent">See the products</a>
      </div>
    </div>
    <ProductGrid :products="products" />
  </div>
</template>

<script setup>
import { computed } from "vue";
import ProductGrid from "@/components/ProductGrid.vue";

const props = defineProps({ products: { type: Array, required: true } });

const categories = computed(() => new Set(props.products.map((product) => product.category)).size);
</script>

<style scoped>
.hero {
  position: relative;
  display: flex;
  align-items: center;
  min-height: 280px;
  margin-bottom: 28px;
  overflow: hidden;
  background: #14110f;
}
.hero-picture {
  position: absolute;
  top: 0;
  right: 0;
  width: 66%;
  height: 100%;
  object-fit: cover;
}
.hero::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, #14110f 34%, rgba(20, 17, 15, 0.8) 48%, rgba(20, 17, 15, 0) 72%);
}
.hero-text {
  position: relative;
  z-index: 1;
  max-width: 500px;
  padding: 28px 40px;
  color: #fff;
}
.hero-text h1 {
  margin: 0 0 8px;
  font-size: 2.25rem;
  line-height: 1.2;
}
.hero-line {
  margin: 0 0 20px;
}
@media (max-width: 860px) {
  .hero {
    min-height: 0;
  }
  .hero-picture {
    width: 100%;
  }
  .hero::after {
    background: rgba(20, 17, 15, 0.75);
  }
  .hero-text {
    padding: 24px 20px;
  }
  .hero-text h1 {
    font-size: 1.625rem;
  }
}
</style>
