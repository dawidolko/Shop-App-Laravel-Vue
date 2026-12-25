<!-- The usual questions with short answers. -->
<template>
  <div class="wide text-page">
    <h1>Help</h1>
    <div class="questions">
      <details v-for="[question, answer] in questions" :key="question" name="help">
        <summary>{{ question }} <Icon name="plus" :size="20" /></summary>
        <p>{{ answer }}</p>
      </details>
    </div>
  </div>
</template>

<script setup>
import Icon from "@/components/Icon.vue";
import { DEMO } from "@/api";

const both = [
  ["How do I find a product?", "Write a name, a brand or a department in the search at the top. On the list you can narrow the result by department, price, rating and brand. The filters stay in the address, so you can save or send the link."],
  ["How do I put something in the cart?", "Press the plus on its price label, or open the product and choose the number of pieces. The cart opens from the bar at the top."],
  ["What does the delivery cost?", "The courier takes 1 to 2 working days and a parcel point 2 to 3. From $100 both are free. The price stands on every product page and in the cart."],
];

const questions = DEMO
  ? [
      ...both,
      ["What happens when I place an order?", "You get an order number, and the order shows up under Orders. Nothing is charged, nothing is sent and nobody asks for your address."],
      ["Do I need an account?", "No. The first order makes a guest account for you, without a name and a password."],
      ["How long does the shop remember me?", "Until the night. Then all guests and orders are deleted. The cart stays in your browser."],
    ]
  : [
      ...both,
      ["How do I register?", "Choose Log in at the top and then the link to a new account. A name, an e-mail address and a password are enough."],
      ["Which payments do you accept?", "Amex and credit cards. This is a demonstration, so no payment is taken."],
      ["How do I change my name or password?", "Choose your name at the top. A new password needs the current one and ends your other sessions."],
      ["Where are my orders?", "Under Orders at the top, the newest first."],
    ];
</script>

<style scoped>
.questions {
  gap: 0;
  border-top: 2px solid var(--ink);
}
details {
  border-bottom: 1px solid var(--line);
}
summary {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  min-height: 58px;
  font-size: 1.0625rem;
  font-weight: 700;
  list-style: none;
  cursor: pointer;
}
summary::-webkit-details-marker {
  display: none;
}
summary:hover {
  color: var(--red-text);
}
summary svg {
  flex: none;
  transition: rotate 0.15s;
}
details[open] summary svg {
  rotate: 45deg;
}
details p {
  padding: 0 36px 20px 0;
}
</style>
