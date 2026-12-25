<!-- The orders of the signed-in user, by day. -->
<template>
  <div class="panel">
    <h1 class="page-title">My panel</h1>
    <p v-if="purchases?.length" class="lead">What you bought, the newest day first.</p>

    <section v-for="(orders, day) in groupedPurchases" :key="day">
      <h2>{{ day }}</h2>
      <ul>
        <li v-for="purchase in orders" :key="purchase.id">
          <img :src="picture(purchase.product.thumbnail)" alt="" width="64" height="64" />
          <div class="name">
            <RouterLink :to="{ name: 'product', params: { id: purchase.product.id } }">{{ purchase.product.title }}</RouterLink>
            <p>{{ purchase.quantity }} &times; {{ money(purchase.price) }}, bought at {{ time(purchase.created_at) }}</p>
            <button v-if="!DEMO" class="link" @click="shipping = purchase.shipping ?? {}; details.showModal()">Shipping details</button>
          </div>
          <p class="sum">{{ money(purchase.quantity * purchase.price) }}</p>
        </li>
      </ul>
    </section>

    <template v-if="purchases && !purchases.length">
      <p class="lead">You have not bought anything yet.</p>
      <RouterLink class="btn" to="/">See the products</RouterLink>
    </template>

    <dialog ref="details" class="shipping-box">
      <h3>Shipping Details</h3>
      <div v-if="shipping.address">
        <p><strong>Name:</strong> {{ shipping.first_name }} {{ shipping.last_name }}</p>
        <p><strong>Address:</strong> {{ shipping.address }}</p>
        <p><strong>City:</strong> {{ shipping.city }}</p>
        <p><strong>State:</strong> {{ shipping.state }}</p>
        <p><strong>Postal Code:</strong> {{ shipping.postal_code }}</p>
        <p><strong>Country:</strong> {{ shipping.country }}</p>
        <p><strong>Phone:</strong> {{ shipping.phone }}</p>
      </div>
      <p v-else>No shipping details available.</p>
      <button class="btn" @click="details.close()">Close</button>
    </dialog>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { RouterLink } from "vue-router";
import { useMessage } from "@/stores/message";
import { api, DEMO, money, picture } from "@/api";

const purchases = ref(null);
const details = ref(null);
const shipping = ref({});

const time = (date) => new Date(date).toLocaleTimeString("en-GB", { hour: "2-digit", minute: "2-digit" });

const groupedPurchases = computed(() =>
  Object.groupBy(purchases.value ?? [], (purchase) => new Date(purchase.created_at).toLocaleDateString("en-GB", { day: "numeric", month: "long", year: "numeric" }))
);

onMounted(async () => {
  try {
    purchases.value = await api("/purchases");
  } catch (error) {
    useMessage().error(error.message);
  }
});
</script>

<style scoped>
.panel {
  max-width: 760px;
}
.lead {
  margin: 0 0 24px;
}
section {
  margin-bottom: 32px;
}
section h2 {
  margin: 0 0 8px;
  font-size: 1.125rem;
}
section ul {
  margin: 0;
  padding: 0;
  list-style: none;
  border-top: 1px solid #d4d4d4;
}
section li {
  display: grid;
  grid-template-columns: 64px minmax(0, 1fr) auto;
  gap: 16px;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #d4d4d4;
}
section li img {
  width: 64px;
  height: 64px;
  object-fit: cover;
}
.name a {
  font-weight: 600;
}
.name a:hover {
  text-decoration: underline;
}
.name p {
  margin: 0;
  color: #525252;
}
.sum {
  margin: 0;
  font-weight: 700;
}
.shipping-box {
  margin: auto;
  min-width: min(320px, 90vw);
  padding: 24px;
  border-radius: 5px;
}
.shipping-box h3 {
  margin-top: 0;
}
</style>
