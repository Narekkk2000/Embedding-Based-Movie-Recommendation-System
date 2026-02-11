<script setup lang="ts">
import FlexContainer from "@/components/base/containers/FlexContainer.vue";
import UserGreeting from "@/components/layout/header/authState/authenticatedState/UserGreeting.vue";
import BaseIcon from "@/components/base/icons/BaseIcon.vue";
import AuthActions from "@/components/layout/header/authState/authenticatedState/AuthActions.vue";
</script>

<template>
  <FlexContainer gap="5">
    <UserGreeting/>
    <BaseIcon variant="profile" size="xl"/>
    <AuthActions/>
  </FlexContainer>
</template>