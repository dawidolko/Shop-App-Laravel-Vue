<!-- One order: what is in it, how it travels and what it cost. Right after the checkout it also says that it worked. -->
<template>
  <div v-if="order" class="wide order">
    <div>
      <h1>{{ route.query.placed ? "The order is placed" : `Order ${order.id}` }}</h1>
      <p class="when">
        <template v-if="route.query.placed">It has the number {{ order.id }}. </template>
        <template v-else>{{ day(order.created_at) }}. </template>
        <template v-if="DEMO">This is a demo, so nothing was charged and nothing will be sent.</template>
      </p>
    </div>
    <ul>
      <li v-for="line in order.lines" :key="line.product.id">
        <span class="wall"><ProductPicture :path="line.product.thumbnail" /></span>
        <span>
          <RouterLink :to="{ name: 'product', params: { id: line.product.id } }">{{ line.product.title }}</RouterLink>
          <span class="soft">{{ line.quantity }} at {{ money(line.price) }}</span>
        </span>
        <strong>{{ money(line.price * line.quantity) }}</strong>
      </li>
    </ul>
    <aside aria-label="Sum of the order">
      <dl>
        <div><dt>Products</dt><dd>{{ money(order.products_price) }}</dd></div>
        <div><dt>{{ order.delivery ?? "Delivery" }}</dt><dd>{{ order.delivery_price ? money(order.delivery_price) : "Free" }}</dd></div>
        <div class="all"><dt>Together</dt><dd><Price :amount="order.total" /></dd></div>
      </dl>
      <address v-if="order.shipping">
        {{ order.shipping.first_name }} {{ order.shipping.last_name }}<br />{{ order.shipping.address }}<br />{{ order.shipping.postal_code }} {{ order.shipping.city }}, {{ order.shipping.state }}<br />{{
          order.shipping.country
        }}<br />{{ order.shipping.phone }}
      </address>
      <RouterLink class="btn" :to="{ name: 'products' }">Go on shopping</RouterLink>
      <RouterLink class="link" :to="{ name: 'orders' }">All orders</RouterLink>
    </aside>
  </div>
  <ErrorView v-else-if="missing" title="There is no such order" text="Orders are visible only to the account that placed them, and the demo deletes them every night." />
  <p v-else class="wide loading" :role="failed ? 'alert' : 'status'">{{ failed || "Looking for the order" }}</p>
</template>

<script setup>
import { ref } from "vue";
import { RouterLink, useRoute } from "vue-router";
import Price from "@/components/Price.vue";
import ProductPicture from "@/components/ProductPicture.vue";
import ErrorView from "@/views/ErrorView.vue";
import { api, day, DEMO, money } from "@/api";
import { useAuthStore } from "@/stores/auth";

const route = useRoute();
const order = ref(null);
const missing = ref(!useAuthStore().user);
const failed = ref("");

if (!missing.value) {
  api(`/orders/${route.params.id}`)
    .then((found) => (order.value = found))
    .catch((error) => (error.status === 404 ? (missing.value = true) : (failed.value = error.message)));
}
</script>

<style scoped>
.order {
  display: grid;
  grid-template-columns: minmax(0, 860px) minmax(300px, 400px);
  justify-content: space-between;
  align-items: start;
  gap: 24px clamp(28px, 5vw, 84px);
  padding-block: clamp(20px, 2.4vw, 32px) clamp(40px, 5vw, 72px);
}
.order > div {
  grid-column: 1 / -1;
}
.when {
  margin-top: 10px;
  font-size: 1.0625rem;
}
.order > ul {
  border-top: 2px solid var(--ink);
}
li {
  display: grid;
  grid-template-columns: 84px minmax(0, 1fr) auto;
  gap: 16px;
  align-items: center;
  padding: 14px 0;
  border-bottom: 1px solid var(--line);
}
.wall {
  width: 84px;
  height: 84px;
  background: var(--wall);
  border-bottom: 5px solid var(--rail);
}
li a {
  font-size: 1.0625rem;
  font-weight: 650;
}
li a:hover {
  text-decoration: underline;
  text-underline-offset: 4px;
}
.soft {
  display: block;
  color: var(--soft);
}
aside {
  display: grid;
  gap: 16px;
  padding: 22px;
  background: var(--quiet);
}
dl div {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 16px;
  padding: 5px 0;
}
dd {
  font-weight: 650;
}
dl .all {
  margin-top: 6px;
  padding-top: 12px;
  border-top: 2px solid var(--ink);
}
.all dd {
  font-size: 1.75rem;
}
address {
  font-style: normal;
}
aside .link {
  justify-self: center;
}
.loading {
  min-height: 60vh;
  padding-block: 40px;
}
@media (max-width: 900px) {
  .order {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
