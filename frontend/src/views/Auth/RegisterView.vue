<!-- A new account. The public demo has no such page. -->
<template>
  <div class="wide text-page">
    <h1>New account</h1>
    <form class="fields" @submit.prevent="submit">
      <Field v-model="form.name" text="Name" autocomplete="name" :error="auth.errors.name?.[0]" />
      <Field v-model="form.email" text="E-mail" type="email" autocomplete="email" :error="auth.errors.email?.[0]" />
      <Field v-model="form.password" text="Password" type="password" autocomplete="new-password" :error="auth.errors.password?.[0]" />
      <Field v-model="form.password_confirmation" text="Password once more" type="password" autocomplete="new-password" />
      <button class="btn">Open the account</button>
      <p>You have an account? <RouterLink class="link" :to="{ name: 'login' }">Log in</RouterLink></p>
    </form>
  </div>
</template>

<script setup>
import { reactive } from "vue";
import { RouterLink, useRouter } from "vue-router";
import Field from "@/components/Field.vue";
import { useAuthStore } from "@/stores/auth";
import { useMessage } from "@/stores/message";

const auth = useAuthStore();
const router = useRouter();
const message = useMessage();
const form = reactive({ name: "", email: "", password: "", password_confirmation: "" });

async function submit() {
  try {
    await auth.signIn("/register", form);
    await router.push({ name: "home" });
    message.success("The account is open and you are logged in.");
  } catch (error) {
    message.error(error.message);
  }
}
</script>
