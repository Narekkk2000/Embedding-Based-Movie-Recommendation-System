<script setup lang="ts">
import { computed } from "vue";

type FlexDirection = "row" | "row-reverse" | "column" | "column-reverse";
type FlexJustify =
    | "start"
    | "center"
    | "end"
    | "between"
    | "around"
    | "evenly";
type FlexAlign = "start" | "center" | "end" | "stretch" | "baseline";

interface Props {
  direction?: FlexDirection;
  justify?: FlexJustify;
  align?: FlexAlign;
  gap?: string; // Tailwind gap value like "2", "4", "6"
  wrap?: boolean;
  class?: string; // additional classes
}

const props = withDefaults(defineProps<Props>(), {
  direction: "row",
  justify: "center",
  align: "center",
  gap: "0",
  wrap: false,
});

const classes = computed(() => {
  const directionMap: Record<FlexDirection, string> = {
    row: "flex-row",
    "row-reverse": "flex-row-reverse",
    column: "flex-col",
    "column-reverse": "flex-col-reverse",
  };

  const justifyMap: Record<FlexJustify, string> = {
    start: "justify-start",
    center: "justify-center",
    end: "justify-end",
    between: "justify-between",
    around: "justify-around",
    evenly: "justify-evenly",
  };

  const alignMap: Record<FlexAlign, string> = {
    start: "items-start",
    center: "items-center",
    end: "items-end",
    stretch: "items-stretch",
    baseline: "items-baseline",
  };

  const gapMap: Record<string, string> = {
    "0": "",
    "1": "gap-2",
    "2": "gap-4",
    "3": "gap-6",
    "4": "gap-8",
    "5": "gap-10",
    "6": "gap-12",
  };

  return [
    "flex",
    directionMap[props.direction],
    justifyMap[props.justify],
    alignMap[props.align],
    props.wrap ? "flex-wrap" : "",
    gapMap[props.gap] ?? "",
    props.class ?? "",
  ]
      .filter(Boolean)
      .join(" ");
});
</script>

<template>
  <div :class="classes">
    <slot />
  </div>
</template>
