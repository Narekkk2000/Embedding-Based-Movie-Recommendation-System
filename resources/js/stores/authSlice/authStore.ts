import {defineStore} from "pinia";
import { ref, computed } from "vue";
import {getUser, register, login, logout} from "@/services/auth";
import type { User, RegisterForm, LoginForm } from '@/types/auth';

export const useAuthStore = defineStore("auth", () => {
    const user = ref<User | null>(null);
    const loading = ref<boolean>(false);

    const isAuthenticated = computed(() => !!user.value);

    const setUser = (newUser: User | null) => {
        user.value = newUser;
    };

    const setLoading = (value: boolean) => {
        loading.value = value;
    };

    const fetchUser = async () => {
        try {
            const user = await getUser();
            setUser(user);
        }
        catch (error) {
            console.log(error);
        }
    }

    const handleRegister = async (formData: RegisterForm) => {
        try {
            setLoading(true);
            const response = await register(formData);
            await fetchUser();
            return response; // return success response
        } catch (error: any) {
            // If backend returns validation errors, re-throw
            if (error?.errors) {
                throw error; // <--- component will catch this
            }
            console.log(error);
            throw error; // any other error
        } finally {
            setLoading(false);
        }
    }


    const handleLogin = async (formData: LoginForm) => {
        try {
            setLoading(true);
            const response  = await login(formData);
            await fetchUser();
            return response;
        }
        catch (error: any) {
            if(error?.errors) {
                throw error;
            }
            throw error;
        }
        finally {
            setLoading(false);
        }
    }

    const handleLogout = async () => {
        try {
            setLoading(true);
            await logout();
            setUser(null);
        }
        catch (error) {
            console.log(error);
        }
        finally {
            setLoading(false);
        }
    }

    return {
        user,
        loading,
        isAuthenticated,
        setUser,
        setLoading,
        fetchUser,
        handleRegister,
        handleLogin,
        handleLogout
    };
});
