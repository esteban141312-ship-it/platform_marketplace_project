<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Enlace expirado" />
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
                class="rounded-2xl border border-[#f1e2d0] bg-white p-8 text-center shadow-sm dark:border-[#2c4255] dark:bg-[#1f3242]"
            >
                <div
                    class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-950 dark:text-red-400"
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
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                    </svg>
                </div>

                <h1
                    class="mb-1 text-xl font-bold text-[#172B3A] dark:text-[#F5EDE4]"
                >
                    Este enlace ya expiró
                </h1>
                <p class="mb-6 text-sm text-[#5C646B] dark:text-[#9fb0bb]">
                    Por tu seguridad, los enlaces para restablecer contraseña
                    tienen una vigencia de 15 minutos y solo pueden usarse una
                    sola vez.
                </p>

                <div
                    class="mb-6 rounded-xl border border-[#f1e2d0] bg-[#FBF3EC] px-4 py-3 text-left text-sm text-[#172B3A] dark:border-[#2c4255] dark:bg-[#172B3A] dark:text-[#F5EDE4]"
                >
                    <strong>No te preocupes:</strong> puedes solicitar un nuevo
                    enlace de restablecimiento en cuestión de segundos usando tu
                    correo registrado.
                </div>

                <div class="space-y-3">
                    <a
                        href="/recuperar-contrasena"
                        class="block min-h-11 w-full rounded-xl bg-[#E87524] px-5 py-2.5 text-center text-sm leading-[1.75rem] font-semibold text-white shadow-sm transition-colors duration-150 hover:bg-[#D2650F]"
                    >
                        Solicitar uno nuevo →
                    </a>
                    <a
                        href="/login"
                        class="block min-h-11 w-full rounded-xl border border-[#e4d8c9] bg-transparent px-5 py-2.5 text-center text-sm leading-[1.75rem] font-semibold text-[#172B3A] transition-colors duration-150 hover:bg-[#FBF3EC] dark:border-[#2c4255] dark:text-[#F5EDE4] dark:hover:bg-[#1f3242]"
                    >
                        Volver a iniciar sesión
                    </a>
                </div>
            </div>
            <p
                class="mt-6 text-center text-xs text-[#5C646B] dark:text-[#9fb0bb]"
            >
                Compra protegida · Envíos directos · Garantía ShopNet
            </p>
        </div>
    </div>
</template>
