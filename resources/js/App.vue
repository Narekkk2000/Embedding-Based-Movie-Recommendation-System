<!-- resources/js/App.vue -->
<script setup>
import { ref } from 'vue';

import Header from "@/components/layout/header/Header.vue";
import MainLayout from "@/components/layout/mainLayout/MainLayout.vue";

const message = ref('Welcome Narek!');
const show = ref(true);

const updateMessage = () => {
    message.value = 'Vue works great with Laravel!';
};
</script>

<template>
    <Header />
    <p class="font-poppins">Barev</p>
    <MainLayout>

    </MainLayout>
</template>
