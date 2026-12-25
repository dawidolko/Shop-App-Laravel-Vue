<template>
  <div class="auth-container">
    <h1 class="page-title">{{ DEMO ? "Look around as a guest" : "Login to your account" }}</h1>
    <form v-if="DEMO" @submit.prevent="submitLogin" class="auth-form">
      <button type="submit" class="btn">Enter the demo</button>
      <p class="info-link">
        No password is needed. You get an account of your own with one past order, and it is deleted tonight.
      </p>
    </form>
    <form v-else @submit.prevent="submitLogin" class="auth-form">
      <div class="form-group">
        <input
          type="email"
          autocomplete="email"
          placeholder="Email"
          aria-label="Email"
          v-model="formData.email"
          class="input-field" />
        <p v-if="errors.email" class="error">{{ errors.email[0] }}</p>
      </div>
      <div class="form-group">
        <input
          type="password"
          placeholder="Password"
          aria-label="Password"
          v-model="formData.password"
          class="input-field" />
        <p v-if="errors.password" class="error">{{ errors.password[0] }}</p>
      </div>
      <button type="submit" class="btn">Login</button>
    </form>
    <div v-if="!DEMO" class="info-link">
      <p>
        Don't have an account?
        <RouterLink :to="{ name: 'register' }" class="link"
          >Register here.</RouterLink
        >
      </p>
    </div>

  </div>
</template>

<script setup>
import { computed, reactive } from "vue";
import { RouterLink, useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";
import { useMessage } from "@/stores/message";
import { DEMO } from "@/api";

const auth = useAuthStore();
const router = useRouter();
const message = useMessage();
const formData = reactive({ email: "", password: "" });
const errors = computed(() => auth.errors);

async function submitLogin() {
  try {
    await auth.signIn(DEMO ? "/demo/login" : "/login", DEMO ? {} : formData);
    await router.push({ name: "home" });
    message.success(DEMO ? "Welcome! You are a guest with an account of your own." : "Logged in successfully");
  } catch (error) {
    message.error(error.message);
  }
}
</script>

<style scoped>
.auth-container {
  max-width: 440px;
}


.auth-form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.input-field {
  min-height: 44px;
}

.error {
  color: #c00000;
  font-size: 0.8em;
  margin-top: 5px;
}



.info-link {
  margin-top: 15px;
}

.info-link .link {
  color: #0b5ed7;
  text-decoration: none;
  font-weight: bold;
}

.info-link .link:hover {
  text-decoration: underline;
}





</style>
