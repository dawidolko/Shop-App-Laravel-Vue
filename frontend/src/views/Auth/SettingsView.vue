<template>
  <div class="auth-container">
    <h1 class="page-title">Update Profile</h1>
    <form @submit.prevent="submitUpdate" class="auth-form">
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
          type="password"
          autocomplete="current-password"
          placeholder="Current password (only for a new password)"
          aria-label="Current password (only for a new password)"
          v-model="formData.current_password"
          class="input-field" />
        <p v-if="errors.current_password" class="error">{{ errors.current_password[0] }}</p>
      </div>
      <div class="form-group">
        <input
          type="password"
          placeholder="New password (optional)"
          aria-label="New password (optional)"
          v-model="formData.password"
          class="input-field" />
      </div>
      <div class="form-group">
        <input
          type="password"
          placeholder="Confirm new password"
          aria-label="Confirm new password"
          v-model="formData.password_confirmation"
          class="input-field" />
        <p v-if="errors.password" class="error">{{ errors.password[0] }}</p>
      </div>
      <button type="submit" class="btn">Save changes</button>
    </form>

  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import { useAuthStore } from "@/stores/auth";
import { useMessage } from "@/stores/message";
import { api } from "@/api";

const auth = useAuthStore();
const message = useMessage();
const noPasswords = { current_password: "", password: "", password_confirmation: "" };
const formData = reactive({ name: auth.user?.name ?? "", ...noPasswords });
const errors = ref({});

async function submitUpdate() {
  errors.value = {};
  try {
    auth.user = (await api("/user/update", { body: formData })).user;
    Object.assign(formData, noPasswords);
    message.success("Profile updated successfully");
  } catch (error) {
    errors.value = error.fields;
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







</style>
