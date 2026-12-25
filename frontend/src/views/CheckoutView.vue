<!--
  The checkout of the ordinary build in three steps: the delivery, the invoice and the payment. No payment is taken, and
  of the card only the last four digits are kept. The public demo is built with DemoCheckoutView.vue in its place.
-->
<template>
  <div class="wide checkout">
    <h1>Check out</h1>
    <template v-if="cart.items.length">
      <form class="fields" @submit.prevent="next">
        <p>Step {{ step + 1 }} of {{ steps.length }}</p>
        <h2>{{ steps[step].title }}</h2>
        <DeliveryChoice v-if="step === 0" />
        <label v-if="step === 1" class="same"><input v-model="same" type="checkbox" /> The address of the invoice is the delivery address</label>
        <template v-for="[name, text, rules] in steps[step].fields" :key="`${step}-${name}`">
          <Field v-if="!(step === 1 && same && name in data.shipping)" v-model="data[steps[step].part][name]" :text="text" :error="errors[`${steps[step].part}.${name}`]?.[0]" required v-bind="rules" />
        </template>
        <div class="walk">
          <button v-if="step" type="button" class="btn btn-plain" @click="step--">Back</button>
          <button class="btn" :disabled="working">{{ step < 2 ? "Next step" : "Place the order" }}</button>
        </div>
      </form>
      <aside aria-label="Sum"><Sums /></aside>
    </template>
    <EmptyCart v-else />
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import DeliveryChoice from "@/components/DeliveryChoice.vue";
import EmptyCart from "@/components/EmptyCart.vue";
import Field from "@/components/Field.vue";
import Sums from "@/components/Sums.vue";
import { api } from "@/api";
import { useCart } from "@/stores/cart";
import { useMessage } from "@/stores/message";

const POSTAL = { pattern: "\\d{2}-\\d{3}", title: "Two digits, a hyphen and three digits, such as 37-415", placeholder: "37-415" };
const place = (section) => [
  ["address", "Address", { autocomplete: `${section} street-address` }],
  ["postal_code", "Postal code", { ...POSTAL, autocomplete: `${section} postal-code` }],
  ["city", "City", { autocomplete: `${section} address-level2` }],
  ["state", "State", { autocomplete: `${section} address-level1` }],
  ["country", "Country", { autocomplete: `${section} country-name` }],
];
const steps = [
  {
    title: "Delivery",
    part: "shipping",
    fields: [
      ["first_name", "First name", { autocomplete: "shipping given-name" }],
      ["last_name", "Last name", { autocomplete: "shipping family-name" }],
      ...place("shipping"),
      ["phone", "Phone", { type: "tel", pattern: "\\d{9}", title: "Nine digits", autocomplete: "shipping tel-national" }],
    ],
  },
  { title: "Invoice", part: "invoice", fields: [["company_name", "Company", { autocomplete: "organization" }], ["tax_id", "Tax ID"], ...place("billing")] },
  {
    title: "Payment",
    part: "payment",
    fields: [
      ["card_number", "Card number", { inputmode: "numeric", pattern: "\\d{16}", maxlength: 16, title: "Sixteen digits", autocomplete: "cc-number" }],
      ["card_holder", "Card holder", { autocomplete: "cc-name" }],
      ["expiration_date", "Valid until", { pattern: "(0[1-9]|1[0-2])/\\d{2}", placeholder: "MM/YY", title: "Month and year, such as 09/30", autocomplete: "cc-exp" }],
      ["ccv", "Security code", { inputmode: "numeric", pattern: "\\d{3}", maxlength: 3, title: "Three digits", autocomplete: "cc-csc" }],
    ],
  },
];

const router = useRouter();
const cart = useCart();
const step = ref(0);
const same = ref(false);
const working = ref(false);
const errors = ref({});
const data = reactive(Object.fromEntries(steps.map(({ part, fields }) => [part, Object.fromEntries(fields.map(([name]) => [name, ""]))])));

async function next() {
  if (step.value < 2) {
    step.value++;
    return;
  }
  working.value = true;
  errors.value = {};
  const address = same.value ? Object.fromEntries(place("").map(([name]) => [name, data.shipping[name]])) : {};
  try {
    const { order_id: id } = await api("/checkout", { body: { delivery: cart.way, ...data, invoice: { ...data.invoice, ...address } } });
    await router.push({ name: "order", params: { id }, query: { placed: "1" } });
    cart.items = [];
  } catch (error) {
    errors.value = error.fields ?? {};
    const wrong = steps.findIndex(({ part }) => Object.keys(errors.value).some((name) => name.startsWith(`${part}.`)));
    if (wrong >= 0) step.value = wrong;
    useMessage().error(error.message);
  }
  working.value = false;
}
</script>

<style scoped>
.checkout {
  display: grid;
  grid-template-columns: minmax(0, 560px) minmax(280px, 400px);
  justify-content: space-between;
  align-items: start;
  gap: 18px clamp(28px, 5vw, 84px);
  padding-block: clamp(20px, 2.4vw, 32px) clamp(40px, 5vw, 72px);
}
h1 {
  grid-column: 1 / -1;
}
h2 {
  font-size: 1.25rem;
}
.same {
  display: flex;
  align-items: center;
  gap: 10px;
}
.walk {
  display: flex;
  gap: 12px;
}
aside {
  padding: 22px;
  background: var(--quiet);
}
@media (max-width: 900px) {
  .checkout {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
