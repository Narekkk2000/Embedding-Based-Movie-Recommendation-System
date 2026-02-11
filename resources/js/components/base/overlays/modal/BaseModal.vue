<script setup lang="ts">
import { watch, onMounted, onUnmounted, computed } from 'vue'

interface Props {
  isOpen: boolean
  closeOnBackdrop?: boolean
  closeOnEsc?: boolean
  persistent?: boolean
  /** Custom width: e.g. 'sm', 'md', 'lg', 'xl', '2xl', 'full' or any string like '800px' */
  width?: 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | 'full' | string
  /** Custom max-height as percentage of viewport or fixed value */
  maxHeight?: string // e.g. '90vh', '800px', '95dvh'
  background?: string
}

const props = withDefaults(defineProps<Props>(), {
  closeOnBackdrop: true,
  closeOnEsc: true,
  persistent: false,
  width: 'lg',
  maxHeight: '90vh',
  background: 'bg-gray-100',
})

const computedWidth = computed(() => {
  const presets: Record<string, string> = {
    sm: '32rem',
    md: '40rem',
    lg: '48rem',
    xl: '64rem',
    '2xl': '80rem',
    '3xl': '96rem',
    full: 'calc(100% - 2rem)',
  }
  return presets[props.width] || props.width
})

const emit = defineEmits<{
  (e: 'update:isOpen', value: boolean): void
  (e: 'close'): void
}>()

const close = () => {
  if (props.persistent) return
  emit('update:isOpen', false)
  emit('close')
}

const handleBackdropClick = () => {
  if (props.closeOnBackdrop) close()
}

const handleKeydown = (e: KeyboardEvent) => {
  if (e.key === 'Escape' && props.closeOnEsc && props.isOpen && !props.persistent) {
    close()
  }
}

onMounted(() => document.addEventListener('keydown', handleKeydown))
onUnmounted(() => document.removeEventListener('keydown', handleKeydown))

// Lock body scroll
watch(
    () => props.isOpen,
    (open) => {
      document.body.style.overflow = open ? 'hidden' : ''
    },
    { immediate: true }
)
</script>

<template>
  <Teleport to="body">
    <!-- Backdrop -->
    <Transition
        enter-active-class="transition-all duration-150"
        leave-active-class="transition-all duration-200"
        enter-from-class="opacity-0"
        leave-to-class="opacity-0"
    >
      <div
          v-if="isOpen"
          class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50"
          @click="handleBackdropClick"
          aria-hidden="true"
      />
    </Transition>

    <!-- Modal Content -->
    <Transition
        enter-active-class="transition-all duration-300 ease-out"
        leave-active-class="transition-all duration-200 ease-in"
        enter-from-class="opacity-0 scale-75"
        enter-to-class="opacity-100 scale-100"
        leave-from-class="opacity-100 scale-100"
        leave-to-class="opacity-0 scale-90"
    >
      <div
          v-if="isOpen"
          class="fixed inset-0 flex items-center justify-center z-50 pointer-events-none px-4"
          role="dialog"
          aria-modal="true"
      >
        <div
            class="relative px-4 py-10 flex justify-center items-center pointer-events-auto rounded-xl shadow-2xl overflow-hidden"
            :class="props.background"
            :style="{ maxHeight: props.maxHeight, width: computedWidth }"
            @click.stop
        >
          <div class="overflow-y-auto w-full h-full flex justify-center items-center">
            <slot />
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
/* Ensure inner scroll works smoothly */
.overflow-y-auto {
  -webkit-overflow-scrolling: touch;
}
</style>