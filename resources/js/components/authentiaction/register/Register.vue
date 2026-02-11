<script setup lang="ts">
import { useAuthStore } from "@/stores/authSlice/authStore";
import {useForm} from "@/composables/global/useForm";
import {authValidators} from "@/utils/validation";
import {INITIAL_REGISTER_FORM} from "@/constants/forms/auth";

import BaseHeading from "@/components/base/ui/BaseHeading.vue";
import BaseInput from "@/components/base/ui/BaseInput.vue";
import BaseButton from "@/components/base/ui/BaseButton.vue";
import SwitchToLogin from "@/components/authentiaction/switch/SwitchToLogin.vue";

defineEmits<{
  (e: "switch-to-login"): void;
}>();

const authStore = useAuthStore();

// useForm instance with validators
const {
  formState,
  errors,
  validateField,
  validateForm,
  setBackendErrors,
  submitting
} = useForm(INITIAL_REGISTER_FORM, authValidators);

// handle submit
const handleSubmit = async () => {
  if (!validateForm()) return;

  submitting.value = true;
  try {
    await authStore.handleRegister(formState);
  } catch (err: any) {
    // err.errors exists if backend validation failed
    if (err?.errors) {
      setBackendErrors(err.errors);
    } else {
      console.log(err); // other errors
    }
  } finally {
    submitting.value = false;
  }
};
</script>

<template>
  <form @submit.prevent="handleSubmit" class="flex flex-col justify-center items-center gap-5">
    <BaseHeading size="3xl" color="black">Register</BaseHeading>
    <BaseInput
        v-model="formState.name"
        :error="errors.name"
        @blur="validateField('name')"
        placeholder="Name"
        variant="secondary"
    />
<!--    <BaseInput-->
<!--        v-model="formState.surname"-->
<!--        :error="errors.surname"-->
<!--        @blur="validateField('surname')"-->
<!--        placeholder="Surname"-->
<!--        variant="secondary"-->
<!--    />-->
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
      Register
    </BaseButton>

    <SwitchToLogin @switch-to-login="$emit('switch-to-login')" />
  </form>
</template>
