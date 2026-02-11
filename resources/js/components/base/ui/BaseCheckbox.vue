<!-- src/components/base/ui/BaseTaskCheckbox.vue -->
<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
  modelValue: boolean
  size?: 'sm' | 'md' | 'lg'
  disabled?: boolean
  label?: string
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', value: boolean): void
}>()

const isChecked = computed({
  get: () => props.modelValue,
  set: (value: boolean) => emit('update:modelValue', value)
})

const sizeClasses = computed(() => {
  return {
    sm: 'h-4 w-4',
    md: 'h-5 w-5',
    lg: 'h-6 w-6'
  }[props.size ?? 'md']
})

const iconSizeClasses = computed(() => {
  return {
    sm: 'w-3 h-3',
    md: 'w-4 h-4',
    lg: 'w-5 h-5'
  }[props.size ?? 'md']
})
</script>

<template>
  <label
      class="group inline-flex items-center gap-2 cursor-pointer select-none touch-manipulation"
      :class="{ 'opacity-60 cursor-not-allowed': disabled }"
  >
    <!-- Real hidden checkbox for accessibility & keyboard navigation -->
    <input
        type="checkbox"
        class="sr-only"
        :checked="isChecked"
        :disabled="disabled"
        @change="
        isChecked = ($event.target as HTMLInputElement | null)?.checked ?? false
      "
    />

    <!-- Visual representation -->
    <div
        class="
        flex items-center justify-center rounded-md border-2
        transition-all duration-200 ease-in-out
      "
        :class="[
        sizeClasses,
        isChecked
          ? 'bg-black border-black text-white shadow-sm'
          : 'bg-white border-gray-300 group-hover:border-gray-400 group-focus:border-gray-500',
        disabled ? 'opacity-50' : ''
      ]"
    >
      <svg
          v-if="isChecked"
          class="transition-transform duration-200"
          :class="iconSizeClasses"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
          stroke-width="3.5"
          stroke-linecap="round"
          stroke-linejoin="round"
      >
        <path d="M5 13l4 4L19 7" />
      </svg>
    </div>

    <!-- Label text (optional) -->
    <span
        v-if="label"
        class="text-lg font-medium text-gray-300 group-hover:text-gray-100 transition-colors"
    >
      {{ label }}
    </span>
  </label>
</template>