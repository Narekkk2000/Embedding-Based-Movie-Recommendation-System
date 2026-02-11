<script setup lang="ts">
import { computed } from "vue";

type HeadingLevel = "h1" | "h2" | "h3" | "h4" | "h5" | "h6";
type HeadingColor = "black" | "white" | "primary" | "secondary" | "muted";
type HeadingSize = "sm" | "md" | "lg" | "xl" | "2xl" | "3xl";

interface Props {
  level?: HeadingLevel;
  color?: HeadingColor;
  size?: HeadingSize;
}

const props = withDefaults(defineProps<Props>(), {
  level: "h4",
  color: "white",
  size: "xl",
});

const classes = computed(() => {
  const colors: Record<HeadingColor, string> = {
    black: "text-black",
    white: "text-white",
    primary: "text-blue-600",
    secondary: "text-gray-600",
    muted: "text-gray-400",
  };

  const sizes: Record<HeadingSize, string> = {
    sm: "text-sm",
    md: "text-base",
    lg: "text-lg",
    xl: "text-xl",
    "2xl": "text-2xl",
    "3xl": "text-3xl",
  };

  return `smooch-sans font-bold ${colors[props.color]} ${sizes[props.size]}`;
});
</script>

<template>
  <component :is="props.level" :class="classes">
    <slot />
  </component>
</template>
