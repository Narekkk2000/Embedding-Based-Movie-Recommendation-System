<script setup lang="ts">
import { ref } from 'vue'
import { apiClient } from '@/utils/api'

import BaseButton from "@/components/base/ui/BaseButton.vue";
import BaseText from "@/components/base/ui/BaseText.vue";

const prompt = ref('')
const file = ref<File | null>(null)
const aiResponse = ref('')
const loading = ref(false)
const fileInput = ref<HTMLInputElement | null>(null)

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement
    const files = target.files

    if (!files || files.length === 0) return

    const selected = files[0]

    if (!selected) return // satisfies TS completely

    if (selected.type !== 'application/pdf') {
        alert('Only PDF files are allowed')
        return
    }

    file.value = selected
}


const sendPrompt = async () => {
    await apiClient("/sanctum/csrf-cookie", { method: "GET", withCredentials: true });

    if (!prompt.value.trim() && !file.value) return

    loading.value = true
    aiResponse.value = ''

    try {
        let res

        // ✅ If PDF exists → send multipart
        if (file.value) {
            const formData = new FormData()
            formData.append('file', file.value)
            formData.append('prompt', prompt.value) // optional extra instruction

            res = await apiClient('/ai/upload', {
                method: 'POST',
                body: formData,
                withCredentials: true
            })

        } else {
            // ✅ Otherwise send normal JSON
            res = await apiClient('/ai/upload', {
                method: 'POST',
                body: JSON.stringify({
                    prompt: prompt.value,
                }),
                withCredentials: true
            })
        }

        const data = await res.json()
        aiResponse.value = data.data.answer

        // reset
        prompt.value = ''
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

        <!-- Input Wrapper -->
        <div class="relative w-96">

            <!-- Hidden File Input -->
            <input
                ref="fileInput"
                type="file"
                accept="application/pdf"
                @change="handleFileChange"
                class="hidden"
            />

            <!-- Upload Button (Left Inside) -->
            <button
                type="button"
                @click="fileInput?.click()"
                class="absolute left-3 top-3 text-gray-400 hover:text-white transition"
            >
                📎
            </button>

            <!-- Textarea -->
            <textarea
                v-model="prompt"
                placeholder="Write something or upload PDF..."
                rows="4"
                class="w-full pl-12 pr-4 py-3 border border-gray-600 bg-gray-900 rounded-xl text-lg text-white outline-none focus:ring-2 focus:ring-blue-500 resize-none"
            />

        </div>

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

        <BaseButton @click="sendPrompt" :disabled="loading">
            {{ loading ? 'Thinking...' : 'Send' }}
        </BaseButton>

        <BaseText v-if="aiResponse">
            <strong>AI:</strong> {{ aiResponse }}
        </BaseText>

    </div>
</template>
