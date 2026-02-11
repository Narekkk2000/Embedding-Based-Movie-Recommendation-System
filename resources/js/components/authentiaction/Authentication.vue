<script setup lang="ts">
import {ref} from "vue";

import Register from "@/components/authentiaction/register/Register.vue";
import Login from "@/components/authentiaction/login/Login.vue";

type AuthView = "register" | "login";

const activeView = ref<AuthView>("register");

const switchToLogin = () => {
  activeView.value = "login";
};

const switchToRegister = () => {
  activeView.value = "register";
};

</script>

<template>
  <div class="w-[60%] flex justify-center">
    <Register
        v-if="activeView === 'register'"
        @switch-to-login="switchToLogin"
    />

    <Login
        v-else-if="activeView === 'login'"
        @switch-to-register="switchToRegister"
    />
  </div>
</template>
