<script setup lang="ts">
import { computed } from "vue";

interface Props {
  cols?: number | string;
  rows?: number | string;
  gap?: string;
  align?: "start" | "center" | "end" | "stretch";
  justify?: "start" | "center" | "end" | "stretch";
  autoFlow?: "row" | "column" | "dense";
}

const props = withDefaults(defineProps<Props>(), {
  cols: "auto",
  rows: "auto",
  gap: "0",
  align: "stretch",
  justify: "stretch",
  autoFlow: "row",
});

const gridStyle = computed(() => ({
  display: "grid",
  gridTemplateColumns:
      props.cols === "auto" ? undefined : `repeat(${props.cols}, 1fr)`,
  gridTemplateRows:
      props.rows === "auto" ? undefined : `repeat(${props.rows}, 1fr)`,
  gap: props.gap,
  alignItems: props.align,
  justifyItems: props.justify,
  gridAutoFlow: props.autoFlow,
}));
</script>
<template>
  <div :style="gridStyle">
    <slot />
  </div>
</template>
