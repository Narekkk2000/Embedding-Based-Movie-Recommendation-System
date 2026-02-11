// Individual validation rules
export const required = (fieldName: string) => (value: any) => {
    return !value ? `${fieldName} is required` : null;
};

export const email = (value: string) => {
    if (!value) return null; // Don't validate if empty (use required separately)
    return !/^[\w-.]+@([\w-]+\.)+[\w-]{2,4}$/.test(value)
        ? 'Invalid email format'
        : null;
};

export const minLength = (min: number) => (value: string) => {
    if (!value) return null;
    return value.length < min
        ? `Must be at least ${min} characters`
        : null;
};

export const maxLength = (max: number) => (value: string) => {
    if (!value) return null;
    return value.length > max
        ? `Must be at most ${max} characters`
        : null;
};

export const pattern = (regex: RegExp, message: string) => (value: string) => {
    if (!value) return null;
    return !regex.test(value) ? message : null;
};

// Combine multiple validators
export const combine = (...validators: Array<(v: any) => string | null>) => {
    return (value: any) => {
        for (const validator of validators) {
            const error = validator(value);
            if (error) return error;
        }
        return null;
    };
};