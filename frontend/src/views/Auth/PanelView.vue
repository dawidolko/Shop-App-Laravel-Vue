<template>
  <div class="panel-container">
    <h1>User Panel</h1>
    <p>
      This is your personal panel. Below are your purchased products grouped by
      day:
    </p>

    <div
      v-for="(purchases, day) in groupedPurchases"
      :key="day"
      class="purchase-day-group">
      <h2>{{ day }}</h2>
      <table class="purchase-table">
        <thead>
          <tr>
            <th>Image</th>
            <th>Name</th>
            <th class="hide">Quantity</th>
            <th class="hide">Price</th>
            <th class="hide">Purchased At</th>
            <th v-if="!DEMO">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="purchase in purchases" :key="purchase.id">
            <td>
              <img
                :src="picture(purchase.product.thumbnail)"
                alt=""
                class="purchase-item-image" />
            </td>
            <td>
              <router-link
                :to="{ name: 'product', params: { id: purchase.product.id } }">
                {{ purchase.product.title }}
              </router-link>
            </td>
            <td class="hide">{{ purchase.quantity }}</td>
            <td class="hide">{{ money(purchase.price) }}</td>
            <td class="hide">{{ formatDate(purchase.created_at) }}</td>
            <td v-if="!DEMO">
              <button
                class="details-btn"
                @click="shipping = purchase.shipping ?? {}; details.showModal()">
                Shipping Details
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <p v-if="!hasPurchases" style="text-align: center; font-size: 1.5rem">
      You have no purchased products.
    </p>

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
      <button class="details-btn" @click="details.close()">Close</button>
    </dialog>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useMessage } from "@/stores/message";
import { api, DEMO, money, picture } from "@/api";

const purchases = ref([]);
const details = ref(null);
const shipping = ref({});

const formatDate = (date) => new Date(date).toLocaleString("en-GB");

const groupedPurchases = computed(() =>
  Object.groupBy(purchases.value, (purchase) => new Date(purchase.created_at).toLocaleDateString("en-GB"))
);
const hasPurchases = computed(() => purchases.value.length > 0);

onMounted(async () => {
  try {
    purchases.value = await api("/purchases");
  } catch (error) {
    useMessage().error(error.message);
  }
});
</script>

<style scoped>
.panel-container {
  margin: 0 auto;
  margin-bottom: 170px;
  font-family: Arial, sans-serif;
  padding: 20px;
}
@media screen and (min-width: 640px) {
  .panel-container {
    margin-left: 300px;
  }
}

@media screen and (max-width: 900px) {
  .purchase-table {
    max-width: 300px;
  }
  .hide {
    display: none;
  }
}

h1 {
  font-size: 2rem;
  text-align: center;
  margin-top: 50px;
}
.purchase-table {
  margin: 20px auto 0;
  border-collapse: collapse;
}
.purchase-table th,
.purchase-table td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: left;
}
.purchase-item-image {
  width: 70px;
  height: auto;
  border-radius: 4px;
  object-fit: cover;
}
.details-btn {
  padding: 6px 12px;
  background-color: #0b5ed7;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.3s;
}
.details-btn:hover {
  background-color: #0056b3;
}
.shipping-box {
  margin: auto;
  padding: 20px;
  border-radius: 4px;
  min-width: 300px;
  text-align: center;
  background-color: #d4edda;
  color: #155724;
}
.purchase-day-group {
  margin-bottom: 30px;
}
</style>
