<template>
  <div v-if="product" class="product-detail-box">
    <div class="image-container">
      <div class="slider">
        <button v-if="pictures.length > 1" class="arrow-btn left-arrow" aria-label="Previous picture" @click="turn(-1)">
          &#10094;
        </button>
        <button :aria-label="`Enlarge: ${product.title}`" @click="enlarged = true">
          <img :src="picture(pictures[index])" :alt="product.title" class="slider-image" />
        </button>
        <button v-if="pictures.length > 1" class="arrow-btn right-arrow" aria-label="Next picture" @click="turn(1)">
          &#10095;
        </button>
      </div>
    </div>
    <div class="info-container">
      <h1 class="product-title">{{ product.title }}</h1>
      <p class="brand-category">
        <strong>Brand:</strong> {{ product.brand }} &nbsp;|&nbsp;
        <strong>Category:</strong> {{ product.category }}
      </p>
      <p class="product-description">{{ product.description }}</p>
      <div class="prices">
        <s v-if="Number(product.discount_percentage)" class="old-price">{{ money(product.price) }}</s>
        <span class="new-price">{{ money(product.final_price) }}</span>
      </div>
      <div class="quantity-control">
        <button class="quantity-btn" aria-label="One less" @click="choose(quantity - 1)">-</button>
        <input
          type="number"
          :value="quantity"
          min="1"
          :max="product.stock"
          aria-label="Quantity"
          @change="choose($event.target.valueAsNumber, $event.target)" />
        <button class="quantity-btn" aria-label="One more" @click="choose(quantity + 1)">+</button>
      </div>
      <button class="primary-btn" @click="add">Add to cart</button>
    </div>
    <EnlargedPicture v-if="enlarged" :src="picture(pictures[index])" :alt="product.title" @close="enlarged = false" />
  </div>
  <ErrorView v-else-if="missing" />
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import EnlargedPicture from "@/components/EnlargedPicture.vue";
import ErrorView from "@/views/ErrorView.vue";
import { useCart } from "@/stores/cart";
import { useMessage } from "@/stores/message";
import { api, money, picture } from "@/api";

const route = useRoute();
const message = useMessage();
const product = ref(null);
const missing = ref(false);
const index = ref(0);
const quantity = ref(1);
const enlarged = ref(false);

const pictures = computed(() => (product.value.images?.length ? product.value.images : [product.value.thumbnail]));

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
.product-detail-box {
  max-width: 1200px;
  min-height: 700px;
  padding: 20px;
  margin-bottom: 10px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-start;
  background-color: #fff;
  border: 1px solid #ccc;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

@media screen and (max-width: 1200px) {
  .product-detail-box {
    max-width: 350px;
  }
  .slider-image {
    max-width: 250px;
  }
}

@media screen and (min-width: 640px) {
  .product-detail-box {
    margin: 20px 40px 20px 300px;
  }
}

.image-container {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 20px;
}
.info-container {
  width: 100%;
  max-width: 600px;
  text-align: center;
  margin-bottom: 10px;
}
.product-title {
  font-size: 2.2rem;
  margin-bottom: 10px;
}
.brand-category {
  margin-bottom: 10px;
  color: #555;
}
.product-description {
  margin-top: 10px;
  font-size: 1.1rem;
  line-height: 1.6;
  margin-bottom: 20px;
}
.prices {
  font-size: 1.6rem;
  margin-bottom: 20px;
}
.old-price {
  text-decoration: line-through;
  color: #666;
  margin-right: 10px;
}
.new-price {
  color: #806000;
  font-weight: bold;
}
.quantity-control {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 10px;
}
.quantity-btn {
  background-color: #28a745;
  color: #fff;
  border: none;
  padding: 8px 12px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: bold;
  margin: 0 5px;
}
.quantity-btn:hover {
  background-color: #218838;
}
.quantity-control input[type="number"] {
  width: 60px;
  text-align: center;
  font-size: 1rem;
  padding: 5px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
.primary-btn {
  padding: 12px 24px;
  background: linear-gradient(45deg, #000000, #181818);
  color: #fff;
  border: none;
  border-radius: 25px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.2s, box-shadow 0.2s;
}
.primary-btn:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
  transform: scale(1.03);
}
.slider {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}
.slider-image {
  border-radius: 8px;
  max-width: 250px;
  max-height: 320px;
  transition: transform 0.3s;
}
.slider-image:hover {
  transform: scale(1.05);
}
.arrow-btn {
  background: none;
  border: none;
  color: #333;
  font-size: 2rem;
  cursor: pointer;
  font-weight: bold;
  transition: color 0.2s;
}
.arrow-btn:hover {
  color: #ff3c00;
}
.left-arrow {
  position: absolute;
  left: -40px;
}
.right-arrow {
  position: absolute;
  right: -40px;
}
</style>
