<script setup lang="ts">
import { computed } from "vue";

type Variant = "primary" | "secondary" | "danger" | "dark";
type Size = "sm" | "md" | "lg" | "xl" | "2xl";

interface Props {
  type?: "button" | "submit" | "reset";
  variant?: Variant;
  size?: Size;
  disabled?: boolean;
  loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  type: "button",
  variant: "primary",
  size: "md",
  disabled: false,
  loading: false,
});

const baseClasses =
    "px-4 py-2 inline-flex items-center justify-center rounded-md font-poppins font-medium outline-none transition ";

const variantClasses = computed(() => {
  switch (props.variant) {
    case "secondary":
      return "bg-gray-200 text-gray-900 hover:bg-gray-300 focus:ring-gray-400";
    case "danger":
      return "bg-red-600 text-white hover:bg-red-700 focus:ring-red-500";
    case "dark":
      return "bg-black text-white hover:bg-gray-900 focus:ring-gray-700";
    default:
      return "bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500";
  }
});

const sizeClasses = computed(() => {
  switch (props.size) {
    case "sm":
      return "text-sm";
    case "lg":
      return "text-lg";
    case "xl":
      return "text-xl";
    case "2xl":
      return "text-2xl";
    default:
      return "text-base";
  }
});
</script>

<template>
  <button
      :type="type"
      :disabled="disabled || loading"
      class="disabled:opacity-50 disabled:cursor-not-allowed"
      :class="[baseClasses, variantClasses, sizeClasses]"
  >
    <span v-if="loading" class="mr-2 animate-spin">⏳</span>
    <slot />
  </button>
</template>
