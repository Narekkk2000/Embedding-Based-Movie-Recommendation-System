<script setup lang="ts">
interface Props {
  modelValue: string | null; // YYYY-MM-DD
  label?: string;
  min?: string;
  max?: string;
  disabled?: boolean;
  error?: string;
}

defineProps<Props>();

const emit = defineEmits<{
  (e: "update:modelValue", value: string | null): void;
}>();

const onInput = (event: Event) => {
  const value = (event.target as HTMLInputElement).value;
  emit("update:modelValue", value || null);
};
</script>
<template>
  <div class="w-full flex flex-col gap-1">
    <label
        v-if="label"
        class="text-lg font-poppins text-gray-600"
    >
      {{ label }}
    </label>

    <input
        type="date"
        :value="modelValue ?? ''"
        @input="onInput"
        :min="min"
        :max="max"
        :disabled="disabled"
        class="
        font-poppins
        w-full
        h-11
        rounded-md
        border
        border-gray-300
        bg-white
        px-3
        py-2
        text-lg
        text-gray-800
        outline-none
        transition
        focus:border-gray-400
        focus:ring-2
        focus:ring-gray-200
        disabled:cursor-not-allowed
        disabled:bg-gray-100
      "
        :class="{
        'border-red-400 focus:ring-red-200': error,
      }"
    />

    <p
        v-if="error"
        class="text-xs text-red-500"
    >
      {{ error }}
    </p>
  </div>
</template>
