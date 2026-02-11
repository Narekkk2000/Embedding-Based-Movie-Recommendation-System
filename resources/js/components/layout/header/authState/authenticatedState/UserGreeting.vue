<script setup lang="ts">
import { computed } from "vue";
import {useAuthStore} from "@/stores/authSlice/authStore";

import BaseText from "@/components/base/ui/BaseText.vue";
import FlexContainer from "@/components/base/containers/FlexContainer.vue";

const authStore = useAuthStore();
const userName = computed(() => authStore.user?.name);
</script>

<template>
  <FlexContainer gap="1">
      <BaseText color="secondary" size="xl">
        Welcome,
      </BaseText>
      <BaseText bold color="secondary" size="xl">{{ userName }}!</BaseText>
  </FlexContainer>
</template>