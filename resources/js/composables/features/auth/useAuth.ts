import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router'; // if you add router

export function useAuth() {
    const user = ref<any>(null);
    const loading = ref(true);

    const fetchUser = async () => {
        try {
            const res = await axios.get('/user');
            user.value = res.data;
        } catch {
            user.value = null;
        } finally {
            loading.value = false;
        }
    };

    const login = async (credentials: { email: string; password: string }) => {
        await axios.get('/sanctum/csrf-cookie'); // CSRF first!
        const res = await axios.post('/login', credentials);
        user.value = res.data.user;
        return res;
    };

    const logout = async () => {
        await axios.post('/logout');
        user.value = null;
    };

    onMounted(fetchUser); // Check auth on load

    return { user, loading, login, logout, fetchUser };
}
