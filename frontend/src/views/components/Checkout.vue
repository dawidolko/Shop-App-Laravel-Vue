<template>
  <div class="checkout-container">
    <h1 class="checkout-title">Checkout</h1>

    <!--
      Step 1: Shipping details
    -->
    <div v-if="currentStep === 1 && !cartEmpty" class="form-step">
      <h2>Shipping Details</h2>
      <form @submit.prevent="goToNextStep">
        <div class="form-group">
          <label for="first_name">First Name:</label>
          <input
            type="text"
            id="first_name"
            v-model="shipping.first_name"
            required />
        </div>
        <div class="form-group">
          <label for="last_name">Last Name:</label>
          <input
            type="text"
            id="last_name"
            v-model="shipping.last_name"
            required />
        </div>
        <div class="form-group">
          <label for="address">Address:</label>
          <input type="text" id="address" v-model="shipping.address" required />
        </div>
        <div class="form-group">
          <label for="city">City:</label>
          <input type="text" id="city" v-model="shipping.city" required />
        </div>
        <div class="form-group">
          <label for="state">State:</label>
          <input type="text" id="state" v-model="shipping.state" required />
        </div>
        <div class="form-group">
          <label for="postal_code">Postal Code:</label>
          <input
            type="text"
            id="postal_code"
            v-model="shipping.postal_code"
            placeholder="e.g. 37-415"
            pattern="^\d{2}-\d{3}$"
            title="Postal code must be in the format XX-XXX (e.g. 37-415)"
            required />
        </div>
        <div class="form-group">
          <label for="country">Country:</label>
          <input type="text" id="country" v-model="shipping.country" required />
        </div>
        <div class="form-group">
          <label for="phone">Phone:</label>
          <input
            type="text"
            id="phone"
            v-model="shipping.phone"
            placeholder="9 digits"
            pattern="^\d{9}$"
            title="Phone number must be exactly 9 digits"
            required />
        </div>
        <div class="button-group">
          <button type="submit" class="primary-btn">Next Step</button>
        </div>
      </form>
    </div>

    <!--
      Step 2: Invoice details
    -->
    <div v-else-if="currentStep === 2 && !cartEmpty" class="form-step">
      <h2>Invoice Details</h2>
      <form @submit.prevent="goToNextStep">
        <div class="form-group">
          <label for="company_name">Company Name:</label>
          <input
            type="text"
            id="company_name"
            v-model="invoice.company_name"
            required />
        </div>
        <div class="form-group">
          <label for="tax_id">Tax ID:</label>
          <input type="text" id="tax_id" v-model="invoice.tax_id" required />
        </div>
        <div class="form-group">
          <label for="inv_email">Email:</label>
          <input type="email" id="inv_email" :value="userEmail" disabled />
        </div>
        <div class="form-group">
          <label for="inv_address">Address:</label>
          <input
            type="text"
            id="inv_address"
            v-model="invoice.address"
            required />
        </div>
        <div class="form-group">
          <label for="inv_city">City:</label>
          <input type="text" id="inv_city" v-model="invoice.city" required />
        </div>
        <div class="form-group">
          <label for="inv_state">State:</label>
          <input type="text" id="inv_state" v-model="invoice.state" required />
        </div>
        <div class="form-group">
          <label for="inv_postal_code">Postal Code:</label>
          <input
            type="text"
            id="inv_postal_code"
            v-model="invoice.postal_code"
            placeholder="e.g. 37-415"
            pattern="^\d{2}-\d{3}$"
            title="Postal code must be in the format XX-XXX (e.g. 37-415)"
            required />
        </div>
        <div class="form-group">
          <label for="inv_country">Country:</label>
          <input
            type="text"
            id="inv_country"
            v-model="invoice.country"
            required />
        </div>
        <div class="form-group checkbox-group">
          <input
            type="checkbox"
            id="sameAsShipping"
            v-model="copyShipping"
            @change="copyShippingDetails" />
          <label for="sameAsShipping">Use shipping details</label>
        </div>
        <div class="button-group">
          <button type="button" class="secondary-btn" @click="goToPreviousStep">
            Back
          </button>
          <button type="submit" class="primary-btn">Next Step</button>
        </div>
      </form>
    </div>

    <!--
      Step 3: Payment details
    -->
    <div v-else-if="currentStep === 3 && !cartEmpty" class="form-step">
      <h2>Payment Details</h2>
      <form @submit.prevent="submitCheckout">
        <div class="form-group">
          <label for="card_number">Card Number:</label>
          <input
            type="text"
            id="card_number"
            v-model="payment.card_number"
            placeholder="16 digits"
            pattern="^\d{16}$"
            title="Card number must be exactly 16 digits (e.g. 1234123412341234)"
            maxlength="16"
            required />
        </div>
        <div class="form-group">
          <label for="card_holder">Card Holder:</label>
          <input
            type="text"
            id="card_holder"
            v-model="payment.card_holder"
            required />
        </div>
        <div class="form-group">
          <label for="expiration_date">Expiration Date (MM/YY):</label>
          <input
            type="text"
            id="expiration_date"
            v-model="payment.expiration_date"
            placeholder="MM/YY"
            pattern="(0[1-9]|1[0-2])\/\d{2}"
            title="Expiration date must be in MM/YY format and not in the past"
            required />
        </div>
        <div class="form-group">
          <label for="ccv">CCV:</label>
          <input
            type="text"
            id="ccv"
            v-model="payment.ccv"
            placeholder="3 digits"
            pattern="^\d{3}$"
            title="CCV must be exactly 3 digits (e.g. 123)"
            maxlength="3"
            required />
        </div>
        <div class="button-group">
          <button type="button" class="secondary-btn" @click="goToPreviousStep">
            Back
          </button>
          <button type="submit" class="primary-btn">Submit Payment</button>
        </div>
      </form>
    </div>

  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";
import { useCart } from "@/stores/cart";
import { useMessage } from "@/stores/message";
import { api } from "@/api";

const router = useRouter();
const authStore = useAuthStore();
const cart = useCart();
const message = useMessage();
const userEmail = computed(() => (authStore.user ? authStore.user.email : ""));

const currentStep = ref(1);
const copyShipping = ref(false);
const cartEmpty = ref(false);

const shipping = reactive({
  first_name: "",
  last_name: "",
  address: "",
  city: "",
  state: "",
  postal_code: "",
  country: "",
  phone: "",
});
const invoice = reactive({
  company_name: "",
  tax_id: "",
  address: "",
  city: "",
  state: "",
  postal_code: "",
  country: "",
});
const payment = reactive({
  card_number: "",
  card_holder: "",
  expiration_date: "",
  ccv: "",
});

function goToNextStep() {
  if (currentStep.value === 2 && copyShipping.value) {
    invoice.address = shipping.address;
    invoice.city = shipping.city;
    invoice.state = shipping.state;
    invoice.postal_code = shipping.postal_code;
    invoice.country = shipping.country;
  }
  currentStep.value++;
}

function goToPreviousStep() {
  currentStep.value--;
}

function copyShippingDetails() {
  if (copyShipping.value) {
    invoice.address = shipping.address;
    invoice.city = shipping.city;
    invoice.state = shipping.state;
    invoice.postal_code = shipping.postal_code;
    invoice.country = shipping.country;
  }
}

async function submitCheckout() {
  /*
   * Check the card expiry date
   */
  const [expMonth, expYear] = payment.expiration_date.split("/");
  const currentDate = new Date();
  const currentMonth = currentDate.getMonth() + 1;
  const currentYear = parseInt(currentDate.getFullYear().toString().slice(-2));
  if (
    parseInt(expYear) < currentYear ||
    (parseInt(expYear) === currentYear && parseInt(expMonth) < currentMonth)
  ) {
    message.error("Card expiration date cannot be in the past");
    return;
  }
  try {
    await api("/checkout", { body: { shipping, invoice, payment } });
    await cart.load();
    await router.push({ name: "home" });
    message.success("Purchase successful!");
  } catch (error) {
    message.error(error.message);
  }
}

onMounted(() => {
  if (cart.items.length) return;
  cartEmpty.value = true;
  message.error("Cart is empty");
  router.push({ name: "cart" });
});
</script>

<style scoped>
.checkout-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}
@media (min-width: 640px) {
  .checkout-container {
    margin-left: 300px;
    margin-right: auto;
  }
}
@media (min-width: 950px) {
  .form-step {
    min-width: 600px;
  }
}
.checkout-title {
  text-align: center;
  font-size: 2.5rem;
  margin-bottom: 20px;
}
.form-step {
  margin-bottom: 40px;
  background: #fff;
  padding: 20px;
  border: 1px solid #ccc;
  border-radius: 8px;
}
.form-group {
  margin-bottom: 15px;
  display: flex;
  flex-direction: column;
}
.form-group label {
  margin-bottom: 5px;
  font-weight: bold;
}
.form-group input[type="text"],
.form-group input[type="number"],
.form-group input[type="email"] {
  padding: 10px;
  font-size: 1rem;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.form-group input[disabled] {
  background-color: rgba(128, 128, 128, 0.8);
  color: #fff;
  cursor: not-allowed;
}

.checkbox-group {
  display: flex;
  align-items: center;
}
.checkbox-group input[type="checkbox"] {
  margin-right: 10px;
}
.button-group {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
}
.primary-btn {
  padding: 10px 20px;
  background-color: #000;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
  transition: background 0.3s;
}
.primary-btn:hover {
  background-color: #333;
}
.secondary-btn {
  padding: 10px 20px;
  background-color: #ccc;
  color: #000;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
  transition: background 0.3s;
}
.secondary-btn:hover {
  background-color: #bbb;
}
</style>
