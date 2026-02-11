import { reactive, ref } from "vue";

export type FormErrors<T> = {
    [K in keyof T]?: string;
};

export function useForm<T extends Record<string, any>>(
    initialState: T,
    validators?: Partial<{ [K in keyof T]: (value: T[K]) => string | null }>
) {

    const cloneInitialState = () => JSON.parse(JSON.stringify(initialState));

    const formState = reactive(cloneInitialState()) as T;
    const errors = reactive<FormErrors<T>>({});
    const submitting = ref(false);

    // Validate a single field
    const validateField = (field: keyof T) => {
        if (validators?.[field]) {
            const error = validators[field]!(formState[field]);
            // Use type assertion to avoid TS error on reactive proxy
            (errors as Record<string, string | null>)[field as string] = error || null;
            return !error;
        }
        return true;
    };

    // Validate all fields
    const validateForm = (): boolean => {
        let valid = true;
        if (validators) {
            (Object.keys(validators) as Array<keyof T>).forEach((field) => {
                if (!validateField(field)) valid = false;
            });
        }
        return valid;
    };

    // Set backend errors
    const setBackendErrors = (backendErrors: Partial<Record<keyof T, string[]>>) => {
        (Object.keys(backendErrors) as Array<keyof T>).forEach((key) => {
            const messages = backendErrors[key];
            (errors as Record<string, string | null>)[key as string] = messages ? messages[0] : null;
        });
    };

    const resetForm = () => {
        Object.assign(formState, cloneInitialState());
    };

    return {
        formState,
        errors,
        submitting,
        validateField,
        validateForm,
        setBackendErrors,
        resetForm
    };
}
