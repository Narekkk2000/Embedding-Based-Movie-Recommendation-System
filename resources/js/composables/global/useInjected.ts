import { inject, type InjectionKey } from 'vue'

/**
 * Type-safe inject with required value + runtime check
 */
export function useInjected<T>(key: InjectionKey<T>): T {
    const value = inject(key)

    if (value === undefined) {
        throw new Error(
            `useInjected: could not find expected injection for key ${String(key.description ?? key.toString())}`
        )
    }

    return value
}