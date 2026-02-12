<script setup lang="ts">
import { computed } from "vue";

interface Props {
    modelValue?: string;
    placeholder?: string;
    disabled?: boolean;
    error?: string | null;
    rows?: number;
    maxLength?: number;
    variant?: 'primary' | 'secondary';
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'primary',
    rows: 4,
});

const emit = defineEmits<{
    (e: "update:modelValue", value: string): void;
    (e: "blur"): void;
}>();

const value = computed({
    get: () => props.modelValue,
    set: (val: string) => emit("update:modelValue", val),
});

// Compute classes based on variant and error (Grok chat style)
const textareaClasses = computed(() => {
    const base = 'w-full font-sans text-base rounded-3xl border px-5 py-3 transition-all duration-200 outline-none resize-none disabled:opacity-50 disabled:cursor-not-allowed';

    const borderColor = props.error
        ? 'border-red-500'
        : props.variant === 'primary'
            ? 'border-gray-300 hover:border-gray-400 focus:border-gray-500'
            : 'border-gray-800 hover:border-gray-600 focus:border-gray-600';

    const bgColor = props.variant === 'secondary'
        ? 'bg-[#212121] text-white placeholder:text-gray-500'
        : 'bg-white text-black placeholder:text-gray-400';

    return [base, borderColor, bgColor].join(' ');
});
</script>

<template>
    <div class="flex flex-col w-full">
    <textarea
        :placeholder="placeholder"
        :disabled="disabled"
        :rows="rows"
        :maxlength="maxLength"
        v-model.trim="value"
        @blur="$emit('blur')"
        :class="textareaClasses"
    />
        <span v-if="props.error" class="text-red-500 text-sm font-medium mt-2 ml-1">
      {{ props.error }}
    </span>
    </div>
</template>

<style scoped>
/* Custom scrollbar for Grok-style textarea */
textarea::-webkit-scrollbar {
    width: 6px;
}

textarea::-webkit-scrollbar-track {
    background: transparent;
}

textarea::-webkit-scrollbar-thumb {
    background: #4b5563;
    border-radius: 3px;
}

textarea::-webkit-scrollbar-thumb:hover {
    background: #6b7280;
}
</style>
