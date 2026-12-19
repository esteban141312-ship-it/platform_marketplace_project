<script setup lang="ts">
import { computed, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import RegisterBranding from '@/components/auth/RegisterBranding.vue'

import InputText from 'primevue/inputtext'
import Password from 'primevue/password'
import Checkbox from 'primevue/checkbox'
import Button from 'primevue/button'

import { store } from '@/actions/App/Http/Controllers/RegistroController'

interface RegisterData {
    name: string
    email: string
    password: string
    password_confirmation: string
    terms: boolean
}

const form = useForm<RegisterData>({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    terms: false,
})

const isDev = import.meta.env.DEV

const demoError = ref(false)
const showPasswordStrength = computed(() => {
    return form.password.length > 0
})

const passwordStrength = computed(() => {
    const password = form.password

    if (!password) {
        return {
            score: 0,
            label: 'Sin contraseña',
            colorHex: '#E9E1D8',
        }
    }

    let score = 0

    if (password.length >= 8) score++
    if (/[A-Z]/.test(password)) score++
    if (/[a-z]/.test(password)) score++
    if (/[0-9]/.test(password)) score++
    if (/[^A-Za-z0-9]/.test(password)) score++

    if (score <= 2) {
        return {
            score,
            label: 'Débil',
            colorHex: '#EF4444',
        }
    }

    if (score <= 3) {
        return {
            score,
            label: 'Media',
            colorHex: '#EAB308',
        }
    }

    return {
        score: 5,
        label: 'Fuerte',
        colorHex: '#16845B',
    }
})



const hasErrors = computed(() => {
    return demoError.value || Object.keys(form.errors).length > 0
})

const passwordMismatch = computed(() => {
    return (
        form.password_confirmation.length > 0 &&
        form.password !== form.password_confirmation
    )
})


function submitRegister() {
    demoError.value = false

    if (!form.name.trim()) {
        demoError.value = true
        return
    }

    if (!form.email.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
        demoError.value = true
        return
    }

    if (form.password.length < 8 || passwordMismatch.value || !form.terms) {
        demoError.value = true
        return
    }

    // Conexión preparada con Laravel + Wayfinder
    form.post(store.url(), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            demoError.value = false
        },
    })
}


function toggleDemoError() {
    demoError.value = !demoError.value
}
</script>

<template>
    <main class="min-h-screen bg-shopnet-cream font-sans">

        <!-- HEADER -->
        <header class="border-b border-shopnet-border bg-white">
            <div class="mx-auto flex max-w-[1440px] flex-wrap items-center
                justify-between gap-4 px-4 py-4 sm:px-8 lg:px-12">
                <div class="flex items-center gap-3">
                    <Link href="/" aria-label="Volver al inicio" class="flex size-10 items-center justify-center
                        rounded-full text-shopnet-brown transition
                        hover:bg-shopnet-cream">
                        <i class="pi pi-arrow-left text-lg"></i>
                    </Link>

                    <Link href="/" class="text-2xl font-extrabold tracking-tight
                        text-shopnet-brown">
                        ShopNet<span class="text-shopnet-terracotta">.</span>
                    </Link>
                </div>

                <nav class="flex flex-wrap items-center gap-3 sm:gap-6">
                    <span class="hidden items-center gap-2 text-sm
                        font-medium text-shopnet-muted sm:flex">
                        <i class="pi pi-globe"></i>
                        CO Colombia · COP
                    </span>

                    <Link href="/" class="hidden text-sm font-semibold
                        text-shopnet-brown transition
                        hover:text-shopnet-terracotta sm:block">
                        Explorar catálogo
                    </Link>

                    <a href="mailto:soporte@shopnet.com" aria-label="Contactar soporte" class="flex size-10 items-center justify-center
                        rounded-full border border-shopnet-border
                        text-shopnet-brown transition
                        hover:bg-shopnet-cream">
                        <i class="pi pi-question-circle text-lg"></i>
                    </a>
                </nav>
            </div>
        </header>

        <!-- CONTENIDO PRINCIPAL -->
        <section class="mx-auto grid max-w-[1440px] grid-cols-1
            gap-8 px-4 py-8 sm:px-8 sm:py-12
            lg:grid-cols-2 lg:items-start lg:gap-12
            lg:px-12 lg:py-14">

            <RegisterBranding />

            <!-- COLUMNA DERECHA: FORMULARIO -->
            <div class="mx-auto w-full max-w-xl">

                <div class="mb-8">
                    <span class="inline-flex items-center gap-2 rounded-full
                        bg-shopnet-emerald-light px-4 py-2 text-xs
                        font-bold text-shopnet-emerald">
                        <i class="pi pi-user-plus"></i>
                        CREA TU CUENTA
                    </span>

                    <h2 class="mt-5 text-3xl font-extrabold
                        tracking-tight text-shopnet-brown
                        sm:text-4xl">
                        Únete a ShopNet
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-shopnet-muted">
                        Crea tu cuenta y comienza a descubrir productos
                        de cientos de tiendas y vendedores.
                    </p>
                </div>

                <!-- ALERTA DE ERROR -->
                <div v-if="hasErrors" role="alert" class="mb-6 flex items-start gap-3 rounded-xl
                    border border-red-200 bg-red-50 p-4 text-red-700">
                    <i class="pi pi-exclamation-circle mt-0.5"></i>

                    <div>
                        <p class="text-sm font-bold">
                            No pudimos completar tu registro.
                        </p>

                        <p class="mt-1 text-xs leading-5">
                            Revisa los campos ingresados y verifica
                            que todos los datos sean correctos.
                        </p>
                    </div>

                    <button type="button" aria-label="Cerrar mensaje" class="ml-auto" @click="demoError = false">
                        <i class="pi pi-times"></i>
                    </button>
                </div>

                <!-- REGISTRO SOCIAL -->
                <div class="grid grid-cols-2 gap-3">
                    <Button type="button" label="Google" icon="pi pi-google" severity="secondary" outlined class="!h-12 !border-shopnet-border
                        !text-shopnet-brown" />

                    <Button type="button" label="Microsoft" icon="pi pi-microsoft" severity="secondary" outlined class="!h-12 !border-shopnet-border
                        !text-shopnet-brown" />

                    <Button type="button" label="Apple" icon="pi pi-apple" severity="secondary" outlined class="!h-12 !border-shopnet-border
                        !text-shopnet-brown" />

                    <Button type="button" label="Facebook" icon="pi pi-facebook" severity="secondary" outlined class="!h-12 !border-shopnet-border
                        !text-shopnet-brown" />
                </div>

                <!-- SEPARADOR -->
                <div class="my-7 flex items-center gap-4">
                    <div class="h-px flex-1 bg-shopnet-border"></div>

                    <span class="text-xs font-medium text-shopnet-muted">
                        O regístrate con correo
                    </span>

                    <div class="h-px flex-1 bg-shopnet-border"></div>
                </div>

                <!-- FORMULARIO -->
                <form class="space-y-5" novalidate @submit.prevent="submitRegister">

                    <!-- NOMBRE -->
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold
                            text-shopnet-brown">
                            Nombre completo
                        </label>

                        <InputText id="name" v-model="form.name" type="text" placeholder="Ej. Sofía Gómez"
                            autocomplete="name" class="!w-full !rounded-xl
                            !border-shopnet-border !bg-white
                            !px-4 !py-3 !text-sm
                            focus:!border-shopnet-terracotta
                            focus:!ring-2
                            focus:!ring-shopnet-terracotta/20" :invalid="!!form.errors.name" />

                        <small v-if="form.errors.name" class="mt-1 block text-xs text-red-600">
                            {{ form.errors.name }}
                        </small>
                    </div>

                    <!-- CORREO -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold
                            text-shopnet-brown">
                            Correo electrónico
                        </label>

                        <InputText id="email" v-model="form.email" type="email" placeholder="correo@ejemplo.com"
                            autocomplete="email" class="!w-full !rounded-xl
                            !border-shopnet-border !bg-white
                            !px-4 !py-3 !text-sm
                            focus:!border-shopnet-terracotta
                            focus:!ring-2
                            focus:!ring-shopnet-terracotta/20" :invalid="!!form.errors.email" />

                        <small v-if="form.errors.email" class="mt-1 block text-xs text-red-600">
                            {{ form.errors.email }}
                        </small>
                    </div>

                    <!-- CONTRASEÑA -->
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="password" class="text-sm font-semibold
                                text-shopnet-brown">
                                Contraseña
                            </label>

                            <span class="text-xs text-shopnet-muted">
                                Mínimo 8 caracteres
                            </span>
                        </div>

                        <Password inputId="password" v-model="form.password" placeholder="Crea una contraseña segura"
                            autocomplete="new-password" :feedback="false" toggleMask fluid
                            inputClass="!w-full !rounded-xl !border-shopnet-border !bg-white !px-4 !py-3 !text-sm" />

                        <!-- INDICADOR DE SEGURIDAD -->
                        <div v-if="showPasswordStrength" class="mt-3">
                            <div class="flex justify-between text-xs">
                                <span class="text-shopnet-muted">
                                    Seguridad de contraseña
                                </span>

                                <span class="font-bold text-shopnet-brown">
                                    {{ passwordStrength.label }}
                                </span>
                            </div>

                            <div class="mt-2 flex w-full gap-2">
                                <div v-for="segment in 5" :key="segment" class="h-2 min-w-0 flex-1 rounded-full" :style="{
                                    backgroundColor:
                                        segment <= passwordStrength.score
                                            ? passwordStrength.colorHex
                                            : '#E9E1D8',
                                }"></div>
                            </div>
                        </div>

                        <small v-if="form.errors.password" class="mt-1 block text-xs text-red-600">
                            {{ form.errors.password }}
                        </small>
                    </div>

                    <!-- CONFIRMAR CONTRASEÑA -->
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold
                            text-shopnet-brown">
                            Confirmar contraseña
                        </label>

                        <Password inputId="password_confirmation" v-model="form.password_confirmation"
                            placeholder="Repite tu contraseña" autocomplete="new-password" :feedback="false" toggleMask
                            fluid
                            inputClass="!w-full !rounded-xl !border-shopnet-border !bg-white !px-4 !py-3 !text-sm" />

                        <small v-if="passwordMismatch" class="mt-1 block text-xs text-red-600">
                            Las contraseñas no coinciden.
                        </small>
                    </div>

                    <!-- TÉRMINOS -->
                    <div class="flex items-start gap-3">
                        <Checkbox v-model="form.terms" inputId="terms" :binary="true" class="mt-0.5" />

                        <label for="terms" class="text-xs leading-6 text-shopnet-muted">
                            Acepto los

                            <Link href="/terminos" class="font-semibold text-shopnet-terracotta
                                hover:underline">
                                Términos del Servicio
                            </Link>

                            y la

                            <Link href="/privacidad" class="font-semibold text-shopnet-terracotta
                                hover:underline">
                                Política de Privacidad
                            </Link>.
                        </label>
                    </div>

                    <!-- BOTÓN PRINCIPAL -->
                    <Button type="submit" label="Crear cuenta" icon="pi pi-arrow-right" iconPos="right"
                        :loading="form.processing" :disabled="form.processing" class="!h-13 !w-full !rounded-xl
                        !border-shopnet-terracotta
                        !bg-shopnet-terracotta
                        !font-bold !text-white
                        transition hover:!border-shopnet-terracotta-dark
                        hover:!bg-shopnet-terracotta-dark" />

                    <!-- INICIO DE SESIÓN -->
                    <p class="text-center text-sm text-shopnet-muted">
                        ¿Ya tienes una cuenta?

                        <Link href="/login" class="font-bold text-shopnet-terracotta
                            hover:underline">
                            Iniciar sesión
                        </Link>
                    </p>
                </form>

                <!-- INSIGNIAS DE CONFIANZA -->
                <div class="mt-9 grid grid-cols-3 gap-2 border-t
                    border-shopnet-border pt-7">
                    <div class="flex flex-col items-center gap-2 text-center">
                        <i class="pi pi-shield text-xl text-shopnet-emerald"></i>

                        <span class="text-[10px] font-semibold
                            leading-4 text-shopnet-muted sm:text-xs">
                            Compra protegida
                        </span>
                    </div>

                    <div class="flex flex-col items-center gap-2 text-center">
                        <i class="pi pi-truck text-xl text-shopnet-emerald"></i>

                        <span class="text-[10px] font-semibold
                            leading-4 text-shopnet-muted sm:text-xs">
                            Envíos nacionales
                        </span>
                    </div>

                    <div class="flex flex-col items-center gap-2 text-center">
                        <i class="pi pi-verified text-xl text-shopnet-emerald"></i>

                        <span class="text-[10px] font-semibold
                            leading-4 text-shopnet-muted sm:text-xs">
                            Tiendas verificadas
                        </span>
                    </div>
                </div>

                <!-- BANNER PARA VENDEDORES -->
                <div class="mt-8 flex flex-col items-start gap-3
                    rounded-2xl border border-shopnet-border
                    bg-white p-5 sm:flex-row sm:items-center
                    sm:justify-between">
                    <div>
                        <p class="text-sm font-bold text-shopnet-brown">
                            ¿Tienes un negocio?
                        </p>

                        <p class="mt-1 text-xs leading-5 text-shopnet-muted">
                            Publica tus productos y llega a nuevos clientes.
                        </p>
                    </div>

                    <Link href="/registro-vendedor" class="shrink-0 text-xs font-bold
                        text-shopnet-terracotta hover:underline">
                        Abre tu tienda aquí
                        <i class="pi pi-arrow-up-right ml-1"></i>
                    </Link>
                </div>

                <!-- HERRAMIENTA TEMPORAL DE PRUEBAS -->
                <div v-if="isDev" class="mt-5 text-center">
                    <button type="button" class="text-xs text-shopnet-muted underline
                        decoration-dashed underline-offset-4" @click="toggleDemoError">
                        {{ demoError
                            ? 'Ocultar error de demostración'
                            : 'Mostrar error de demostración'
                        }}
                    </button>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="border-t border-shopnet-border bg-white">
            <div class="mx-auto flex max-w-[1440px] flex-col
                items-center justify-between gap-4 px-4 py-6
                sm:flex-row sm:px-8 lg:px-12">
                <p class="text-xs text-shopnet-muted">
                    © 2026 ShopNet Colombia. Todos los derechos reservados.
                </p>

                <div class="flex flex-wrap justify-center gap-5">
                    <Link href="/terminos" class="text-xs text-shopnet-muted
                        transition hover:text-shopnet-terracotta">
                        Términos y condiciones
                    </Link>

                    <Link href="/privacidad" class="text-xs text-shopnet-muted
                        transition hover:text-shopnet-terracotta">
                        Privacidad
                    </Link>
                </div>
            </div>
        </footer>
    </main>
</template>
