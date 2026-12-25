<!-- The name and the password of the account. The public demo has no such page. -->
<template>
  <div class="wide text-page">
    <h1>Settings</h1>
    <form class="fields" @submit.prevent="submit">
      <Field v-model="form.name" text="Name" autocomplete="name" :error="errors.name?.[0]" />
      <h2>New password</h2>
      <p>Leave these fields empty to keep the password.</p>
      <Field v-model="form.current_password" text="Current password" type="password" autocomplete="current-password" :error="errors.current_password?.[0]" />
      <Field v-model="form.password" text="New password" type="password" autocomplete="new-password" :error="errors.password?.[0]" />
      <Field v-model="form.password_confirmation" text="New password once more" type="password" autocomplete="new-password" />
      <button class="btn">Save the changes</button>
      <p><button type="button" class="text-button" @click="auth.logout()">Log out</button></p>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import Field from "@/components/Field.vue";
import { api } from "@/api";
import { useAuthStore } from "@/stores/auth";
import { useMessage } from "@/stores/message";

const auth = useAuthStore();
const message = useMessage();
const noPasswords = { current_password: "", password: "", password_confirmation: "" };
const form = reactive({ name: auth.user?.name ?? "", ...noPasswords });
const errors = ref({});

async function submit() {
  errors.value = {};
  try {
    auth.user = (await api("/user/update", { body: form })).user;
    Object.assign(form, noPasswords);
    message.success("The changes are saved.");
  } catch (error) {
    errors.value = error.fields;
    message.error(error.message);
  }
}
</script>
