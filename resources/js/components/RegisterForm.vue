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

const BASE_INPUT_CLASS =
    'w-full rounded-md border bg-white px-3 py-2.5 text-sm text-[#1b1b18] outline-none transition-colors duration-150 focus:ring-2 focus:ring-[#1b1b18]/15 dark:bg-[#161615] dark:text-[#EDEDEC] dark:focus:ring-[#EDEDEC]/15';

function borderClass(hasError: boolean) {
    return hasError
        ? 'border-red-500 dark:border-red-500'
        : 'border-[#e3e3e0] focus:border-[#1b1b18] dark:border-[#3E3E3A] dark:focus:border-[#EDEDEC]';
}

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
                :class="[BASE_INPUT_CLASS, borderClass(Boolean(errors.name))]"
                :aria-invalid="Boolean(errors.name)"
                :aria-describedby="errors.name ? 'name-error' : undefined"
            />
            <p
                v-if="errors.name"
                id="name-error"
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
                :class="[BASE_INPUT_CLASS, borderClass(Boolean(errors.email))]"
                :aria-invalid="Boolean(errors.email)"
                :aria-describedby="errors.email ? 'email-error' : undefined"
            />
            <p
                v-if="errors.email"
                id="email-error"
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
                :class="[
                    BASE_INPUT_CLASS,
                    borderClass(Boolean(errors.password)),
                ]"
                :aria-invalid="Boolean(errors.password)"
                :aria-describedby="
                    errors.password ? 'password-error' : undefined
                "
            />
            <p
                v-if="errors.password"
                id="password-error"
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
                :class="[
                    BASE_INPUT_CLASS,
                    borderClass(Boolean(errors.passwordConfirmation)),
                ]"
                :aria-invalid="Boolean(errors.passwordConfirmation)"
                :aria-describedby="
                    errors.passwordConfirmation
                        ? 'password-confirmation-error'
                        : undefined
                "
            />
            <p
                v-if="errors.passwordConfirmation"
                id="password-confirmation-error"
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
            class="w-full rounded-md border border-black bg-[#1b1b18] px-5 py-2.5 text-sm leading-normal text-white transition-colors duration-150 hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white"
        >
            Registrarse
        </button>
    </form>
</template>
