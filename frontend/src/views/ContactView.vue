<!-- The contact form. The public demo has no such page, because it keeps no personal data. -->
<template>
  <div class="wide text-page">
    <h1>Contact</h1>
    <form class="fields" @submit.prevent="submitContact">
      <Field v-model="contactForm.name" text="Name" autocomplete="name" required />
      <Field v-model="contactForm.email" text="E-mail" type="email" autocomplete="email" required />
      <Field v-model="contactForm.subject" text="Subject" required />
      <Field v-model="contactForm.message" text="Message" long required />
      <button class="btn">Send the message</button>
    </form>
  </div>
</template>

<script setup>
import Field from "@/components/Field.vue";
import useForms from "@/forms";

const { contactForm, submitContact } = useForms();
</script>
