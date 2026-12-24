<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ForgotPasswordForm from '@/components/ForgotPasswordForm.vue';
</script>

<template>
    <Head title="Recuperar contraseña" />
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
                <div
                    class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-[#fbe4d3] text-[#E87524] dark:bg-[#3a2a1c] dark:text-[#f0975c]"
                    aria-hidden="true"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        class="h-7 w-7"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 11-11.19-3H4a1 1 0 00-1 1v3m3-4l-3 4m0 0l3 3"
                        />
                    </svg>
                </div>
                <h1
                    class="mb-1 text-center text-xl font-bold text-[#172B3A] dark:text-[#F5EDE4]"
                >
                    ¿Olvidaste tu contraseña?
                </h1>
                <p
                    class="mb-6 text-center text-sm text-[#5C646B] dark:text-[#9fb0bb]"
                >
                    No te preocupes, te enviaremos un enlace para crear una
                    nueva.
                </p>
                <ForgotPasswordForm />
            </div>
            <p
                class="mt-6 text-center text-xs text-[#5C646B] dark:text-[#9fb0bb]"
            >
                Compra protegida · Envíos directos · Garantía ShopNet
            </p>
        </div>
    </div>
</template>
