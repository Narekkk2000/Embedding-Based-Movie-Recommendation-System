<script setup lang="ts">
import { ref, watch, onMounted } from 'vue'

import BaseText from "@/components/base/ui/BaseText.vue";

interface Props {
    text: string
    speed?: number // milliseconds per character
    cursor?: boolean // show blinking cursor while typing
    onComplete?: () => void
}

const props = withDefaults(defineProps<Props>(), {
    speed: 30,
    cursor: true,
})

const displayedText = ref('')
const isTyping = ref(false)
const showCursor = ref(true)

let typingInterval: ReturnType<typeof setInterval> | null = null

const startTyping = () => {
    // Reset
    displayedText.value = ''
    isTyping.value = true
    showCursor.value = true

    let currentIndex = 0

    if (typingInterval) {
        clearInterval(typingInterval)
    }

    typingInterval = setInterval(() => {
        if (currentIndex < props.text.length) {
            displayedText.value += props.text[currentIndex]
            currentIndex++
        } else {
            isTyping.value = false
            clearInterval(typingInterval!)
            typingInterval = null

            // Hide cursor after typing completes
            setTimeout(() => {
                showCursor.value = false
            }, 500)

            if (props.onComplete) {
                props.onComplete()
            }
        }
    }, props.speed)
}

// Watch for text changes
watch(() => props.text, (newText) => {
    if (newText) {
        startTyping()
    }
}, { immediate: true })

onMounted(() => {
    if (props.text) {
        startTyping()
    }
})
</script>

<template>
  <span class="inline-block font-poppins">
    {{ displayedText }}
    <BaseText
        v-if="cursor && showCursor"
        class="inline-block w-0.5 h-5 bg-current ml-0.5 animate-blink"
    />
  </span>
</template>

<style scoped>
@keyframes blink {
    0%, 49% {
        opacity: 1;
    }
    50%, 100% {
        opacity: 0;
    }
}

.animate-blink {
    animation: blink 1s infinite;
}
</style>
