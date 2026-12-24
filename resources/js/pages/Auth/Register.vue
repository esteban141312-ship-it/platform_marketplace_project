<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import RegisterForm from '@/components/RegisterForm.vue';
</script>

<template>
    <Head title="Crear cuenta" />
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#FBF3EC] p-6 dark:bg-[#172B3A]"
    >
        <div class="w-full max-w-sm">
            <div class="mb-6 flex items-center justify-center gap-2">
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#172B3A] text-sm font-bold text-white dark:bg-[#F5EDE4] dark:text-[#172B3A]"
                    >S</span
                >
                <span
                    class="text-lg font-bold text-[#172B3A] dark:text-[#F5EDE4]"
                    >ShopNet</span
                >
            </div>
            <div
                class="rounded-2xl border border-[#f1e2d0] bg-white p-8 shadow-sm dark:border-[#2c4255] dark:bg-[#1f3242]"
            >
                <h1
                    class="mb-1 text-center text-xl font-bold text-[#172B3A] dark:text-[#F5EDE4]"
                >
                    Crea tu cuenta
                </h1>
                <p
                    class="mb-6 text-center text-sm text-[#5C646B] dark:text-[#c8d3da]"
                >
                    Únete a la comunidad de compradores y vendedores de ShopNet.
                </p>
                <RegisterForm />
            </div>
        </div>
    </div>
</template>
