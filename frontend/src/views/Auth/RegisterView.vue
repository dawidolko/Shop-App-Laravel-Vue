<template>
  <div class="auth-container">
    <h1 class="page-title">Register a new account</h1>
    <form @submit.prevent="submitRegister" class="auth-form">
      <div class="form-group">
        <input
          type="text"
          autocomplete="name"
          placeholder="Name"
          aria-label="Name"
          v-model="formData.name"
          class="input-field" />
        <p v-if="errors.name" class="error">{{ errors.name[0] }}</p>
      </div>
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
      <div class="form-group">
        <input
          type="password"
          placeholder="Confirm Password"
          aria-label="Confirm Password"
          v-model="formData.password_confirmation"
          class="input-field" />
      </div>
      <button type="submit" class="btn">Register</button>
    </form>
    <div class="info-link">
      <p>
        Already have an account?
        <RouterLink :to="{ name: 'login' }" class="link"
          >Login here.</RouterLink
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

const auth = useAuthStore();
const router = useRouter();
const message = useMessage();
const formData = reactive({ name: "", email: "", password: "", password_confirmation: "" });
const errors = computed(() => auth.errors);

async function submitRegister() {
  try {
    await auth.signIn("/register", formData);
    await router.push({ name: "home" });
    message.success("Registered successfully");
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
