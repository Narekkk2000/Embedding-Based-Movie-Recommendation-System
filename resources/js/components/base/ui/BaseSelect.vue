<script setup lang="ts">
interface SelectOption {
  label: string;
  value: string | number;
}

interface Props {
  modelValue: string | number | null;
  options: SelectOption[];
  label?: string;
  placeholder?: string;
  disabled?: boolean;
  error?: string;
}

defineProps<Props>();

const emit = defineEmits<{
  (e: "update:modelValue", value: string | number): void;
}>();

const onChange = (event: Event) => {
  const target = event.target as HTMLSelectElement;
  emit("update:modelValue", target.value);
};
</script>

<template>
  <div class="w-full flex flex-col gap-1">
    <label
        v-if="label"
        class="text-lg text-gray-600"
    >
      {{ label }}
    </label>

    <select
        :value="modelValue ?? ''"
        @change="onChange"
        :disabled="disabled"
        class="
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
    >
      <option
          v-if="placeholder"
          selected
          value=""
      >
        {{ placeholder }}
      </option>

      <option
          v-for="option in options"
          :key="option.value"
          :value="option.value"
      >
        {{ option.label }}
      </option>
    </select>

    <p
        v-if="error"
        class="text-xs text-red-500"
    >
      {{ error }}
    </p>
  </div>
</template>
