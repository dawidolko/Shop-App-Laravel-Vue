<template>
  <div class="page-container">
    <h1 class="page-title">Support</h1>
    <p class="intro">
      Short answers to the questions people ask most.
    </p>
    <div v-if="!DEMO" class="support-info">
      <h2>Contact Our Support Team</h2>
      <p>
        You can reach us via email at
        <a :href="`mailto:${company.email}`"> {{ company.email }}</a>
        or call us at <strong>{{ company.phone }}</strong>.
      </p>
      <p>
        For immediate assistance, use our live chat available on our website
        during business hours.
      </p>
    </div>
    <div class="help-guides">
      <h2>Guides</h2>
      <ul>
        <li v-for="guide in guides" :key="guide.title">
          <RouterLink to="/help" class="link">{{ guide.title }}</RouterLink>
          <p>{{ guide.text }}</p>
        </li>
      </ul>
    </div>

    <div v-if="!DEMO" class="contact-section">
      <h2>Need further assistance?</h2>
      <p>
        If you cannot find the answer you're looking for, please contact our
        support team at
        <a :href="`mailto:${company.email}`">{{ company.email }}</a>
      </p>
    </div>
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";
import company from "@/company";
import { DEMO } from "@/api";

const guides = [
  {
    title: "Getting started",
    text: DEMO ? "How to enter as a guest and place an order." : "How to set up your account.",
  },
  {
    title: "Account",
    text: DEMO ? "What the demo remembers and for how long." : "How to change your name and your password.",
  },
  { title: "Cart and orders", text: "How to choose products and where to find your orders." },
];
</script>

<style scoped>
.page-container {
  max-width: 860px;
}
.intro {
  font-size: 1.1rem;
  margin-bottom: 30px;
}
.support-info {
  background-color: #f7f7f7;
  padding: 20px;
  border-radius: 5px;
  margin-bottom: 30px;
}
.support-info h2 {
  font-size: 1.375rem;
  margin-bottom: 10px;
}
.support-info a {
  color: #0b5ed7;
  text-decoration: none;
}
.support-info a:hover {
  text-decoration: underline;
}
.help-guides {
  margin-bottom: 30px;
}
.help-guides h2 {
  margin: 0 0 12px;
  font-size: 1.375rem;
}
.help-guides ul {
  margin: 0;
  padding: 0;
  list-style: none;
  border-top: 1px solid #d4d4d4;
}
.help-guides li {
  padding: 14px 0;
  border-bottom: 1px solid #d4d4d4;
}
.help-guides li p {
  margin: 2px 0 0;
}
.contact-section {
  margin-top: 40px;
}
.contact-section h2 {
  font-size: 1.375rem;
  margin-bottom: 10px;
}
.contact-section a {
  color: #0b5ed7;
  text-decoration: none;
}
.contact-section a:hover {
  text-decoration: underline;
}
</style>
