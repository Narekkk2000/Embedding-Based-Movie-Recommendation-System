<script setup lang="ts">
import { computed } from "vue";

interface Props {
  modelValue?: string;
  id?: string;
  placeholder?: string;
  autocomplete?: string;
  disabled?: boolean;
  error?: string | null;
  variant?: "primary" | "secondary";
  rows?: number;
}

const props = withDefaults(defineProps<Props>(), {
  variant: "primary",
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

const textareaClasses = computed(() => {
  const base =
      "w-full text-xl rounded-md border px-3 py-2 transition-all duration-300 outline-none focus:px-5 resize-none disabled:bg-gray-100";

  const borderColor = props.error
      ? "border-red-500"
      : props.variant === "primary"
          ? "border-gray-300"
          : "border-black";

  const bgColor =
      props.variant === "secondary"
          ? "bg-gray-900 text-white placeholder:text-gray-400"
          : "bg-white text-black placeholder:text-gray-500";

  return [base, borderColor, bgColor].join(" ");
});
</script>

<template>
  <div class="flex flex-col w-full">
    <textarea
        :id="id"
        :rows="rows"
        :placeholder="placeholder"
        :autocomplete="autocomplete ?? 'off'"
        :disabled="disabled"
        v-model.trim="value"
        @blur="$emit('blur')"
        :class="textareaClasses"
    />

    <span
        v-if="props.error"
        class="mt-1 text-lg font-semibold text-red-700"
    >
      {{ props.error }}
    </span>
  </div>
</template>
