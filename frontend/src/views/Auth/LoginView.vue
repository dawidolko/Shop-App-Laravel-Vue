<template>
  <div class="auth-container" style="margin-bottom: 170px">
    <h1 class="title">{{ DEMO ? "Look around as a guest" : "Login to your account" }}</h1>
    <form v-if="DEMO" @submit.prevent="submitLogin" class="auth-form">
      <button type="submit" class="primary-btn">Enter the demo</button>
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
      <button type="submit" class="primary-btn">Login</button>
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
  width: min(100%, 520px);
  margin: 0 auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

@media screen and (min-width: 640px) {
  .auth-container {
    margin-left: 300px !important;
  }
}

.title {
  text-align: center;
  font-size: 2em;
  margin-bottom: 20px;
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
  padding: 10px;
  font-size: 1em;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.error {
  color: #c00000;
  font-size: 0.8em;
  margin-top: 5px;
}

.primary-btn {
  padding: 10px;
  background-color: #0b5ed7;
  color: #fff;
  font-size: 1em;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.primary-btn:hover {
  background-color: #0056b3;
}

.info-link {
  text-align: center;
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
