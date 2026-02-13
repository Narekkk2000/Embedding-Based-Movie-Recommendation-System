<script setup lang="ts">
import { ref } from 'vue'
import { apiClient } from '@/utils/api'
import {useModal} from "@/composables/global/useModal.ts";

import BaseHeading from "@/components/base/ui/BaseHeading.vue";
import BaseButton from "@/components/base/ui/BaseButton.vue";
import BaseGrokTextarea from "@/components/base/ui/BaseGrokTextarea.vue";
import BaseModal from "@/components/base/overlays/modal/BaseModal.vue";
import StreamingText from "@/components/base/ui/StreamingText.vue";

const prompt = ref('')
const aiResponse = ref('')
const loading = ref(false)

const {isOpen, open, close} = useModal()

const sendPrompt = async () => {
    await apiClient("/sanctum/csrf-cookie", { method: "GET", withCredentials: true });

    if (!prompt.value.trim()) return

    loading.value = true
    aiResponse.value = ''

    try {
        const res = await apiClient('/movie-chat', {
            method: 'POST',
            body: JSON.stringify({
                prompt: prompt.value,
            }),
            withCredentials: true
        })

        const data = await res.json()
        aiResponse.value = data.answer;
        open();

        // reset
        prompt.value = ''

    } catch (e) {
        console.error(e)
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="w-full flex justify-center items-center flex-col gap-6">
        <BaseHeading>Ask any question about your provided document</BaseHeading>
        <!-- Input Wrapper -->
        <div class="relative w-96">
            <!-- Textarea -->
<!--            <textarea-->
<!--                v-model="prompt"-->
<!--                placeholder="Write something..."-->
<!--                rows="4"-->
<!--                class="w-full px-4 py-3 border border-gray-600 bg-gray-900 rounded-xl text-lg text-white outline-none focus:ring-2 focus:ring-blue-500 resize-none"-->
<!--            />-->
            <BaseGrokTextarea
                v-model="prompt"
                placeholder="Ask your question"
                variant="secondary"
                :rows="4"
            />
        </div>

        <BaseButton @click="sendPrompt" :disabled="loading">
            {{ loading ? 'Thinking...' : 'Ask' }}
        </BaseButton>
        <BaseModal :is-open="isOpen" @close="close" width="lg">
            <StreamingText
                :text="aiResponse"
                :speed="20"
                :cursor="true"
            />
        </BaseModal>
    </div>
</template>
