<template>
  <div class="page-container">
    <h1 class="page-title">Contact</h1>
    <p v-if="DEMO">
      The contact and newsletter forms are off in the demo, because it keeps no personal data. Questions about the project
      are welcome on
      <a class="contact-link" href="https://github.com/dawidolko/Shop-App-Laravel-Vue/issues" target="_blank" rel="noopener"
        >GitHub</a
      >.
    </p>
    <div v-if="!DEMO" class="form-section">
      <h2>Subscribe</h2>
      <p>Get special offers and VIP treatment:</p>
      <form @submit.prevent="submitSubscribe">
        <input
          type="text"
          placeholder="Enter e-mail"
          aria-label="Enter e-mail"
          v-model="subscribeEmail"
          class="input-field" />
        <button type="submit" class="primary-btn">Subscribe</button>
      </form>
    </div>
    <div v-if="!DEMO" class="form-section">
      <h2>Contact Us</h2>
      <p>Send us a message for any inquiries:</p>
      <form @submit.prevent="submitContact">
        <input
          type="text"
          placeholder="Name"
          aria-label="Name"
          v-model="contactForm.name"
          class="input-field"
          required />
        <input
          type="text"
          placeholder="Email"
          aria-label="Email"
          v-model="contactForm.email"
          class="input-field"
          required />
        <input
          type="text"
          placeholder="Subject"
          aria-label="Subject"
          v-model="contactForm.subject"
          class="input-field"
          required />
        <input
          type="text"
          placeholder="Message"
          aria-label="Message"
          v-model="contactForm.message"
          class="input-field"
          required />
        <button type="submit" class="primary-btn">Send</button>
      </form>
    </div>
  </div>
</template>

<script setup>
import useForms from "@/forms";
import { DEMO } from "@/api";

const { subscribeEmail, contactForm, submitSubscribe, submitContact } = useForms();
</script>

<style scoped>
.page-container {
  padding: 20px;
  font-family: Arial, sans-serif;
  margin: 0 auto;
  max-width: 1200px;
}
@media (min-width: 640px) {
  .page-container {
    margin-left: 300px;
    margin-right: auto;
  }
}
.page-title {
  font-size: 2.5rem;
  font-weight: bold;
  margin-bottom: 20px;
}
.contact-link {
  color: #0b5ed7;
  text-decoration: underline;
}
.form-section {
  margin-bottom: 40px;
}
.form-section h2 {
  font-size: 2rem;
  margin-bottom: 10px;
}
.form-section p {
  font-size: 1.1rem;
  margin-bottom: 15px;
}
.input-field {
  width: 100%;
  padding: 10px;
  font-size: 1em;
  border: 1px solid #ccc;
  border-radius: 4px;
  margin-bottom: 10px;
}
.primary-btn {
  background-color: #0b5ed7;
  color: #fff;
  padding: 10px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1em;
}
.primary-btn:hover {
  background-color: #0056b3;
}
</style>
