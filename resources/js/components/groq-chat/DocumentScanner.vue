<script setup lang="ts">
import FlexContainer from "@/components/base/containers/FlexContainer.vue";
import BaseDivider from "@/components/base/ui/BaseDivider.vue";
import DocumentUpload from "@/components/groq-chat/DocumentUpload.vue";
import SemanticSearchChat from "@/components/groq-chat/SemanticSearchChat.vue";
</script>

<template>
    <FlexContainer class="w-full h-80 gap-2.5">
        <DocumentUpload />
        <BaseDivider />
        <SemanticSearchChat />
    </FlexContainer>
</template>
