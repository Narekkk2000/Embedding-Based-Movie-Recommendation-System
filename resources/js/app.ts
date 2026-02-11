
// resources/js/app.ts
import { createApp } from 'vue';
import { createPinia } from 'pinia';  // ← new import
import App from './App.vue';
import {useAuthStore} from "@/stores/authSlice/authStore";
// Optional: if you already have router
// import router from './router';

const app = createApp(App);
const pinia = createPinia();  // Create Pinia instance

app.use(pinia);  // Register Pinia with the app
// app.use(router);  // if using router
const authStore = useAuthStore();

authStore.fetchUser().finally(() => {
    app.mount('#app');
});
