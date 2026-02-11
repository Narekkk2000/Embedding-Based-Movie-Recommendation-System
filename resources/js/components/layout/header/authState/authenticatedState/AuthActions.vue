<script setup lang="ts">
import {useAuthStore} from "@/stores/authSlice/authStore";

import BaseButton from "@/components/base/ui/BaseButton.vue";

const authStore = useAuthStore();
</script>

<template>
  <BaseButton
      @click="authStore.handleLogout"
      size="xl"
  >
    Logout
  </BaseButton>
</template>