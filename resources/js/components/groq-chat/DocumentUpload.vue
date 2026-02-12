<script setup lang="ts">
import { ref } from 'vue'
import { apiClient } from '@/utils/api'

import BaseButton from "@/components/base/ui/BaseButton.vue";
import BaseText from "@/components/base/ui/BaseText.vue";

const file = ref<File | null>(null)
const aiResponse = ref('')
const loading = ref(false)
const fileInput = ref<HTMLInputElement | null>(null)

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement
    const files = target.files

    if (!files || files.length === 0) return

    const selected = files[0]

    if (!selected) return

    if (selected.type !== 'application/pdf') {
        alert('Only PDF files are allowed')
        return
    }

    file.value = selected
}

const sendPrompt = async () => {
    await apiClient("/sanctum/csrf-cookie", { method: "GET", withCredentials: true });

    if (!file.value) return

    loading.value = true
    aiResponse.value = ''

    try {
        const formData = new FormData()
        formData.append('file', file.value)

        const res = await apiClient('/ai/upload', {
            method: 'POST',
            body: formData,
            withCredentials: true
        })

        const data = await res.json()
        aiResponse.value = data.message

        // reset
        file.value = null

    } catch (e) {
        console.error(e)
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="w-full flex justify-center items-center flex-col gap-6">

        <!-- Hidden File Input -->
        <input
            ref="fileInput"
            type="file"
            accept="application/pdf"
            @change="handleFileChange"
            class="hidden"
        />

        <!-- Upload Button -->
        <button
            type="button"
            @click="fileInput?.click()"
            class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-white rounded-xl transition"
        >
            📎 Upload PDF
        </button>

        <!-- Selected File Preview -->
        <div
            v-if="file"
            class="flex items-center gap-3 bg-gray-800 px-4 py-2 rounded-lg text-sm text-white"
        >
            📄 {{ file.name }}

            <button
                @click="file = null"
                class="text-red-400 hover:text-red-600"
            >
                ✕
            </button>
        </div>

        <BaseButton @click="sendPrompt" :disabled="loading || !file">
            {{ loading ? 'Uploading...' : 'Upload Document' }}
        </BaseButton>

        <BaseText v-if="aiResponse">
            <strong>Response:</strong> {{ aiResponse }}
        </BaseText>
    </div>
</template>
