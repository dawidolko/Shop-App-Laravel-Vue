<!-- Signing in. The public demo has no such page: its guests get an account with their first order. -->
<template>
  <div class="wide text-page">
    <h1>Log in</h1>
    <form class="fields" @submit.prevent="submit">
      <Field v-model="form.email" text="E-mail" type="email" autocomplete="email" :error="auth.errors.email?.[0]" />
      <Field v-model="form.password" text="Password" type="password" autocomplete="current-password" :error="auth.errors.password?.[0]" />
      <button class="btn">Log in</button>
      <p>No account yet? <RouterLink class="link" :to="{ name: 'register' }">Open a new one</RouterLink></p>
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
const form = reactive({ email: "", password: "" });

async function submit() {
  try {
    await auth.signIn("/login", form);
    await router.push({ name: "home" });
    message.success("You are logged in.");
  } catch (error) {
    message.error(error.message);
  }
}
</script>
