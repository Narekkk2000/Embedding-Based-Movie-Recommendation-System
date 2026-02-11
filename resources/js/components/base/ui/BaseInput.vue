<script setup lang="ts">
import { computed } from "vue";

interface Props {
  modelValue?: string;
  type?: 'text' | 'email' | 'password' | 'number' | 'tel' | 'url';
  id?: string;
  placeholder?: string;
  autocomplete?: string;
  disabled?: boolean;
  error?: string | null; // Show validation error
  variant?: 'primary' | 'secondary'; // New variant prop
}

const props = withDefaults(defineProps<Props>(), {
  variant: 'primary',
});

const emit = defineEmits<{
  (e: "update:modelValue", value: string): void;
  (e: "blur"): void; // Trigger validation on blur
}>();

const value = computed({
  get: () => props.modelValue,
  set: (val: string) => emit("update:modelValue", val),
});

// Compute classes based on variant and error
const inputClasses = computed(() => {
  const base = 'w-full font-poppins text-xl rounded-md border px-3 py-2 transition-all duration-300 outline-none focus:px-5 disabled:bg-gray-100';
  const borderColor = props.error
      ? 'border-red-500'
      : props.variant === 'primary'
          ? 'border-gray-300'
          : 'border-black';
  const bgColor = props.variant === 'secondary' ? 'bg-gray-900 text-white placeholder:text-gray-400' : 'bg-white text-black placeholder:text-gray-500';

  return [base, borderColor, bgColor].join(' ');
});
</script>

<template>
  <div class="flex flex-col w-full">
    <input
        :id="id"
        :type="type ?? 'text'"
        :placeholder="placeholder"
        :autocomplete="autocomplete ?? 'off'"
        :disabled="disabled"
        v-model.trim="value"
        @blur="$emit('blur')"
        :class="inputClasses"
    />
    <span v-if="props.error" class="text-red-700 text-lg font-semibold mt-1">{{ props.error }}</span>
  </div>
</template>
