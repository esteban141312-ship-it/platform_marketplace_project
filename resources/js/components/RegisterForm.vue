<script setup lang="ts">
import { reactive, ref } from 'vue';

type FormState = {
    name: string;
    email: string;
    password: string;
    passwordConfirmation: string;
};

type FormErrors = Partial<Record<keyof FormState, string>>;

const form = reactive<FormState>({
    name: '',
    email: '',
    password: '',
    passwordConfirmation: '',
});

const errors = reactive<FormErrors>({});
const registered = ref(false);

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function validate(): boolean {
    errors.name = undefined;
    errors.email = undefined;
    errors.password = undefined;
    errors.passwordConfirmation = undefined;

    if (!form.name.trim()) {
        errors.name = 'El nombre es obligatorio.';
    }

    if (!form.email.trim()) {
        errors.email = 'El correo electrónico es obligatorio.';
    } else if (!EMAIL_PATTERN.test(form.email.trim())) {
        errors.email = 'Ingresa un correo electrónico válido.';
    }

    if (!form.password) {
        errors.password = 'La contraseña es obligatoria.';
    }

    if (!form.passwordConfirmation) {
        errors.passwordConfirmation = 'Debes confirmar la contraseña.';
    } else if (form.password && form.password !== form.passwordConfirmation) {
        errors.passwordConfirmation = 'Las contraseñas no coinciden.';
    }

    return !Object.values(errors).some(Boolean);
}

function handleSubmit() {
    registered.value = false;

    if (validate()) {
        registered.value = true;
    }
}
</script>

<template>
    <form
        novalidate
        class="w-full max-w-sm space-y-5"
        @submit.prevent="handleSubmit"
    >
        <div class="space-y-1.5">
            <label
                for="name"
                class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]"
                >Nombre</label
            >
            <input
                id="name"
                v-model="form.name"
                type="text"
                autocomplete="name"
                class="w-full rounded-md border border-[#e3e3e0] bg-white px-3 py-2 text-sm text-[#1b1b18] outline-none focus:border-[#1b1b18] dark:border-[#3E3E3A] dark:bg-[#161615] dark:text-[#EDEDEC] dark:focus:border-[#EDEDEC]"
                :aria-invalid="Boolean(errors.name)"
                :class="errors.name && 'border-red-500 dark:border-red-500'"
            />
            <p
                v-if="errors.name"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.name }}
            </p>
        </div>

        <div class="space-y-1.5">
            <label
                for="email"
                class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]"
                >Correo electrónico</label
            >
            <input
                id="email"
                v-model="form.email"
                type="email"
                autocomplete="email"
                class="w-full rounded-md border border-[#e3e3e0] bg-white px-3 py-2 text-sm text-[#1b1b18] outline-none focus:border-[#1b1b18] dark:border-[#3E3E3A] dark:bg-[#161615] dark:text-[#EDEDEC] dark:focus:border-[#EDEDEC]"
                :aria-invalid="Boolean(errors.email)"
                :class="errors.email && 'border-red-500 dark:border-red-500'"
            />
            <p
                v-if="errors.email"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.email }}
            </p>
        </div>

        <div class="space-y-1.5">
            <label
                for="password"
                class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]"
                >Contraseña</label
            >
            <input
                id="password"
                v-model="form.password"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-md border border-[#e3e3e0] bg-white px-3 py-2 text-sm text-[#1b1b18] outline-none focus:border-[#1b1b18] dark:border-[#3E3E3A] dark:bg-[#161615] dark:text-[#EDEDEC] dark:focus:border-[#EDEDEC]"
                :aria-invalid="Boolean(errors.password)"
                :class="errors.password && 'border-red-500 dark:border-red-500'"
            />
            <p
                v-if="errors.password"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.password }}
            </p>
        </div>

        <div class="space-y-1.5">
            <label
                for="password-confirmation"
                class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]"
                >Confirmar contraseña</label
            >
            <input
                id="password-confirmation"
                v-model="form.passwordConfirmation"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-md border border-[#e3e3e0] bg-white px-3 py-2 text-sm text-[#1b1b18] outline-none focus:border-[#1b1b18] dark:border-[#3E3E3A] dark:bg-[#161615] dark:text-[#EDEDEC] dark:focus:border-[#EDEDEC]"
                :aria-invalid="Boolean(errors.passwordConfirmation)"
                :class="
                    errors.passwordConfirmation &&
                    'border-red-500 dark:border-red-500'
                "
            />
            <p
                v-if="errors.passwordConfirmation"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.passwordConfirmation }}
            </p>
        </div>

        <p
            v-if="registered"
            class="rounded-md bg-green-50 px-3 py-2 text-sm text-green-700 dark:bg-green-950 dark:text-green-400"
        >
            Formulario válido. (Aún no se envía a ningún servidor.)
        </p>

        <button
            type="submit"
            class="w-full rounded-md border border-black bg-[#1b1b18] px-5 py-2 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white"
        >
            Registrarse
        </button>
    </form>
</template>
