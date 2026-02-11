<script setup lang="ts">
import { computed } from "vue";
import {ICONS} from "@/constants/icons/icons";
import type {IconName} from "@/constants/icons/icons";

import { Icon } from "@iconify/vue";

interface Props {
  variant: IconName;
  size?: 'sm' | 'md' | 'lg' | 'xl' | number;
  active?: boolean;
  clickable?: boolean;
  color?: string;
  hoverColor?: string;
  customClass?: string;
}

const props = withDefaults(defineProps<Props>(), {
  size: 'md',
  active: false,
  clickable: true,
  color: 'text-black',
  hoverColor: 'hover:text-white hover:bg-black',
});

const emit = defineEmits<{
  action: [event: MouseEvent];
}>();

const sizeClasses = computed(() => {
  if (typeof props.size === 'number') {
    return `w-${props.size} h-${props.size}`;
  }

  const sizes = {
    sm: 'w-6 h-6 sm:w-7 sm:h-7',
    md: 'w-8 h-8 sm:w-9 sm:h-9',
    lg: 'w-9 h-9 sm:w-10 sm:h-10',
    xl: 'w-10 h-10 sm:w-11 sm:h-11',
  };

  return sizes[props.size];
});

const baseClasses = computed(() => [
  'p-2 rounded-full shadow-sm transition-all duration-250',
  sizeClasses.value,
  props.clickable ? `cursor-pointer ${props.hoverColor}` : 'cursor-default',
  props.active ? 'text-white bg-black' : props.color,
  props.customClass,
]);
</script>

<template>
  <Icon
      :icon="ICONS[variant]"
      @click="(e) => clickable && emit('action', e)"
      :class="baseClasses"
  />
</template>
