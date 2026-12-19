<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import RegisterForm from '@/components/RegisterForm.vue';
</script>

<template>
    <Head title="Crear cuenta" />
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#FDFDFC] p-6 text-[#1b1b18] dark:bg-[#0a0a0a]"
    >
        <div class="w-full max-w-sm">
            <h1 class="mb-6 text-center text-xl font-medium">Crear cuenta</h1>
            <RegisterForm />
        </div>
    </div>
</template>
