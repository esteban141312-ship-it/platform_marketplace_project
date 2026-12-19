
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Iniciar sesión" />

    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#FDFDFC] p-6 text-[#1b1b18] dark:bg-[#0a0a0a]"
    >
        <div class="w-full max-w-sm">
            <h1 class="mb-4 text-center text-xl font-medium">
                Iniciar sesión
            </h1>

            <p class="text-center text-sm text-gray-600 dark:text-gray-400">
                Esta página estará disponible para implementar el acceso
                de los usuarios.
            </p>

            <p
                class="mt-6 text-center text-sm text-[#1b1b18] dark:text-[#EDEDEC]"
            >
                ¿No tienes una cuenta?

                <Link
                    href="/register"
                    class="font-medium text-[#2563EB] underline-offset-4 transition-colors hover:text-[#1D4ED8] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-[#60A5FA] dark:hover:text-[#93C5FD]"
                >
                    Regístrate
                </Link>
            </p>
        </div>
    </div>
</template>
