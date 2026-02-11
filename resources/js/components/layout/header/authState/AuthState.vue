<script setup lang="ts">
import {useAuthStore} from "@/stores/authSlice/authStore";

import GuestState from "@/components/layout/header/authState/guestState/GuestState.vue";
import AuthenticatedState from "@/components/layout/header/authState/authenticatedState/AuthenticatedState.vue";

const authStore = useAuthStore();
</script>

<template>
    <AuthenticatedState v-if="authStore.isAuthenticated"/>
    <GuestState v-else/>
</template>