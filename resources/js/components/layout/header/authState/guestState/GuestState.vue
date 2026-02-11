<script setup lang="ts">
import FlexContainer from "@/components/base/containers/FlexContainer.vue";
import BaseButton from "@/components/base/ui/BaseButton.vue";
import BaseModal from "@/components/base/overlays/modal/BaseModal.vue";
import Authentication from "@/components/authentiaction/Authentication.vue";

import {useModal} from "@/composables/global/useModal";

const { isOpen, open, close } = useModal()
</script>

<template>
  <FlexContainer>
    <BaseButton
        @click="open"
        size="xl"
    >
      Login
    </BaseButton>


    <BaseModal :is-open="isOpen" @close="close" width="lg">
      <Authentication />
    </BaseModal>
  </FlexContainer>
</template>
