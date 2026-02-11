import {apiClient} from "@/utils/api";
import type {RegisterForm, LoginForm} from "@/types/auth";


export const getUser = async () => {
    // CSRF is a web route → no /api prefix
    await apiClient("/sanctum/csrf-cookie", { method: "GET", withCredentials: true });

    const response = await apiClient('/user', {  // ← /user, not /api/user
        method: "GET",
        withCredentials: true
    });

    if (!response.ok) {
        throw new Error("Unauthenticated");
    }
    return response.json();
};

export const register = async (formData: RegisterForm) => {
    await apiClient("/sanctum/csrf-cookie", { method: "GET", withCredentials: true });

    const response = await apiClient("/auth/register", {  // ← /auth/register (Laravel adds /api)
        method: "POST",
        body: JSON.stringify(formData),
        withCredentials: true,
    });

    const data = await response.json();

    if (!response.ok) {
        throw data;
    }
    return data;
};

export const login = async (formData: LoginForm) => {
    await apiClient("/sanctum/csrf-cookie", { withCredentials: true });

    const response = await apiClient("/auth/login", {  // ← /auth/login
        method: "POST",
        body: JSON.stringify(formData),
        withCredentials: true,
    });

    const data = await response.json();

    if (!response.ok) {
        throw data;
    }
    return data;
};

export const logout = async () => {
    await apiClient("/sanctum/csrf-cookie", {});

    const response = await apiClient("/logout", {  // ← add this route if needed, or /auth/logout
        method: "POST",
        withCredentials: true,
    });

    if (!response.ok) {
        const error = await response.json();
        throw new Error(error.message || 'Logout failed');
    }

    return await response.json();
};

