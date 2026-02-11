<script setup lang="ts">
import FlexContainer from "@/components/base/containers/FlexContainer.vue";
import BaseText from "@/components/base/ui/BaseText.vue";
import BaseButton from "@/components/base/ui/BaseButton.vue";

defineEmits<{
  (e: "switch-to-register"): void;
}>();
</script>

<template>
  <FlexContainer gap="3" class="flex-col md:flex-row">

    <BaseText size="xl" color="black">
      Already have an account?
    </BaseText>

    <BaseButton
        @click="$emit('switch-to-register')"
        variant="secondary"
        size="xl"
    >
      Go To Register
    </BaseButton>

  </FlexContainer>
</template>