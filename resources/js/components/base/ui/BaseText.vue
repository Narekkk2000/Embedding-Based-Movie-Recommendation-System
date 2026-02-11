<script setup lang="ts">
import { computed } from "vue";

type TextColor = "black" | "white" | "primary" | "secondary" | "muted";
type TextSize = "sm" | "md" | "lg" | "xl" | "2xl" | "3xl";

interface Props {
  color?: TextColor;
  size?: TextSize;
  as?: "p" | "span" | "div";
  bold?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  color: "white",
  size: "md",
  as: "p",
  bold: false,
});

const classes = computed(() => {
  const colors: Record<TextColor, string> = {
    black: "text-black",
    white: "text-white",
    primary: "text-blue-600",
    secondary: "text-gray-600",
    muted: "text-gray-400",
  };

  const sizes: Record<TextSize, string> = {
    sm: "text-sm",
    md: "text-base",
    lg: "text-lg",
    xl: "text-xl",
    "2xl": "text-2xl",
    "3xl": "text-3xl",
  };

  const weight = props.bold ? "font-bold" : "font-normal";

  return `${weight} ${colors[props.color]} ${sizes[props.size]}`;
});
</script>

<template>
  <component :is="as" :class="classes">
    <slot />
  </component>
</template>
