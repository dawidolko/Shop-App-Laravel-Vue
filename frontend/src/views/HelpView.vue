<template>
  <div class="page-container">
    <h1 class="page-title">Help</h1>
    <p>
      Answers to frequent questions.
    </p>
    <div class="faq-section">
      <div v-for="(faq, index) in faqs" :key="index" class="faq-item">
        <button class="faq-question" :aria-expanded="faq.open" @click="toggleFaq(index)">
          <span>{{ faq.question }}</span>
          <i :class="faq.open ? 'fa fa-chevron-up' : 'fa fa-chevron-down'" aria-hidden="true"></i>
        </button>
        <div v-show="faq.open" class="faq-answer">
          <p>{{ faq.answer }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { DEMO } from "@/api";

const demoFaqs = [
  {
    question: "How do I get an account?",
    answer: "Open Login and choose 'Enter the demo'. You get a guest account of your own, without a password.",
    open: false,
  },
  {
    question: "How do I add products to my cart?",
    answer:
      "Browse our products and click on the 'Add to cart' button. You can adjust the quantity in your cart before you buy.",
    open: false,
  },
  {
    question: "What happens when I buy something?",
    answer: "The order appears in My panel. Nothing is charged, nothing is sent and nobody asks for your address.",
    open: false,
  },
  {
    question: "How long does the demo remember me?",
    answer: "Until the night. Then all guests, carts and orders are deleted.",
    open: false,
  },
];

const shopFaqs = [
  {
    question: "How do I register an account?",
    answer:
      "To register, click on the Register link in the navigation bar and fill in your details. Once registered, you'll receive a confirmation email.",
    open: false,
  },
  {
    question: "How can I reset my password?",
    answer:
      "If you forgot your password, click the 'Forgot Password' link on the login page and follow the instructions to reset it.",
    open: false,
  },
  {
    question: "How do I add products to my cart?",
    answer:
      "Browse our products and click on the 'Add to cart' button. You can adjust the quantity in your cart before checking out.",
    open: false,
  },
  {
    question: "What payment methods are accepted?",
    answer:
      "We accept major credit cards and Amex. For more details, please check our payment section in the footer.",
    open: false,
  },
  {
    question: "How do I contact support?",
    answer:
      "If you need assistance, click on the Support link in the navigation menu or send us a message using the contact form in the footer.",
    open: false,
  },
  {
    question: "How can I update my profile information?",
    answer:
      "Go to the Settings page from your user panel and update your name, password, and other details.",
    open: false,
  },
];

const faqs = ref(DEMO ? demoFaqs : shopFaqs);

function toggleFaq(index) {
  faqs.value[index].open = !faqs.value[index].open;
}
</script>

<style scoped>
.page-container {
  max-width: 860px;
}
.faq-section {
  margin-top: 24px;
  border-top: 1px solid #d4d4d4;
}
.faq-item {
  border-bottom: 1px solid #d4d4d4;
}
.faq-question {
  width: 100%;
  text-align: left;
  gap: 16px;
  padding: 16px 0;
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: bold;
}
.faq-answer {
  max-width: 68ch;
  padding: 0 0 18px;
}
.faq-answer p {
  margin: 0;
}
.faq-question i {
  font-size: 1rem;
}
</style>
