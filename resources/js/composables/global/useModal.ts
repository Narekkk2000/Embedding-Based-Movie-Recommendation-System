// src/composables/useModal.ts
import {readonly, ref} from 'vue'

export function useModal() {
    const isOpen = ref<boolean>(false)

    const open = () => (isOpen.value = true)
    const close = () => (isOpen.value = false)
    const toggle = () => (isOpen.value = !isOpen.value)

    return {
        /** Read-only state (prevents accidental mutation from parent) */
        isOpen: readonly(isOpen),
        open,
        close,
        toggle,
    }
}