<script setup lang="ts">
import {useAuthStore} from "@/stores/authSlice/authStore.ts";
import { useForm } from "@/composables/global/useForm";
import {loginValidators} from "@/utils/validation";
import {INITIAL_LOGIN_FORM} from "@/constants/forms/auth";

import BaseHeading from "@/components/base/ui/BaseHeading.vue";
import BaseInput from "@/components/base/ui/BaseInput.vue";
import BaseButton from "@/components/base/ui/BaseButton.vue";
import SwitchToRegister from "@/components/authentiaction/switch/SwitchToRegister.vue";

defineEmits<{
  (e: "switch-to-register"): void;
}>();

const authStore = useAuthStore();

// --- useForm instance ---
const {
  formState,
  errors,
  validateField,
  validateForm,
  setBackendErrors,
  submitting
} = useForm(INITIAL_LOGIN_FORM, loginValidators);

// --- handle submit ---
const handleSubmit = async () => {
  if (!validateForm()) return;

  submitting.value = true;
  try {
    await authStore.handleLogin(formState);
  } catch (err: any) {
    // backend validation errors
    console.log(err, 'inlofff');
    if (err?.errors) {
      setBackendErrors(err.errors);
    }
    console.log(err);
  } finally {
    submitting.value = false;
  }
};
</script>

<template>
  <form @submit.prevent="handleSubmit" class="flex flex-col justify-center items-center gap-5">
    <BaseHeading size="3xl" color="black">Login</BaseHeading>
    <BaseInput
        v-model="formState.email"
        :error="errors.email"
        @blur="validateField('email')"
        type="email"
        placeholder="Email"
        variant="secondary"
    />
    <BaseInput
        v-model="formState.password"
        :error="errors.password"
        @blur="validateField('password')"
        type="password"
        placeholder="Password"
        variant="secondary"
    />

    <BaseButton type="submit" size="xl" :loading="submitting">
      Login
    </BaseButton>

    <SwitchToRegister @switch-to-register="$emit('switch-to-register')" />
  </form>
</template>
