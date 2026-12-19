
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import RegisterForm from '@/components/RegisterForm.vue';
</script>

<template>
    <Head title="Crear cuenta" />

    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#FDFDFC] p-6 text-[#1b1b18] dark:bg-[#0a0a0a]"
    >
        <div class="w-full max-w-sm">
            <h1 class="mb-6 text-center text-xl font-medium">
                Crear cuenta
            </h1>

            <RegisterForm />

            <!-- Enlace para usuarios que ya tienen una cuenta -->
            <p
                class="mt-6 text-center text-sm text-[#1b1b18] dark:text-[#EDEDEC]"
            >
                ¿Ya tienes una cuenta?

                <Link
                    href="/login"
                    class="font-medium text-[#2563EB] underline-offset-4 transition-colors hover:text-[#1D4ED8] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-[#60A5FA] dark:hover:text-[#93C5FD]"
                >
                    Inicia sesión
                </Link>
            </p>
        </div>
    </div>
</template>
