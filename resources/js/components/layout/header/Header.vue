<script setup lang="ts">
import FlexContainer from "@/components/base/containers/FlexContainer.vue";
import HeaderLogo from "@/components/layout/header/headerLogo/HeaderLogo.vue";
import AuthState from "@/components/layout/header/authState/AuthState.vue";
</script>

<template>
  <header
      class="sticky top-0 z-50 w-full py-4 px-8 border-b bg-white/80 backdrop-blur"
  >
    <FlexContainer justify="between">
      <HeaderLogo />
      <AuthState />
    </FlexContainer>
  </header>
</template>
