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
    'w-full min-h-11 rounded-xl border bg-white px-3.5 py-2.5 text-sm text-[#172B3A] outline-none transition-colors duration-150 placeholder:text-[#5C646B]/70 focus:ring-2 focus:ring-[#E87524]/20 dark:bg-[#1f3242] dark:text-[#F5EDE4] dark:placeholder:text-[#F5EDE4]/50 dark:focus:ring-[#E87524]/30';

const REQUIRED_MARK_CLASS = 'text-red-600 dark:text-red-400';

function borderClass(hasError: boolean) {
    return hasError
        ? 'border-red-500 dark:border-red-500'
        : 'border-[#e4d8c9] focus:border-[#E87524] dark:border-[#2c4255] dark:focus:border-[#E87524]';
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
                class="block text-sm font-semibold text-[#172B3A] dark:text-[#F5EDE4]"
                >Nombre
                <span :class="REQUIRED_MARK_CLASS" aria-hidden="true"
                    >*</span
                ></label
            >
            <input
                id="name"
                v-model="form.name"
                type="text"
                autocomplete="name"
                required
                aria-required="true"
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
                class="block text-sm font-semibold text-[#172B3A] dark:text-[#F5EDE4]"
                >Correo electrónico
                <span :class="REQUIRED_MARK_CLASS" aria-hidden="true"
                    >*</span
                ></label
            >
            <input
                id="email"
                v-model="form.email"
                type="email"
                autocomplete="email"
                required
                aria-required="true"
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
                class="block text-sm font-semibold text-[#172B3A] dark:text-[#F5EDE4]"
                >Contraseña
                <span :class="REQUIRED_MARK_CLASS" aria-hidden="true"
                    >*</span
                ></label
            >
            <input
                id="password"
                v-model="form.password"
                type="password"
                autocomplete="new-password"
                required
                aria-required="true"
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
                class="block text-sm font-semibold text-[#172B3A] dark:text-[#F5EDE4]"
                >Confirmar contraseña
                <span :class="REQUIRED_MARK_CLASS" aria-hidden="true"
                    >*</span
                ></label
            >
            <input
                id="password-confirmation"
                v-model="form.passwordConfirmation"
                type="password"
                autocomplete="new-password"
                required
                aria-required="true"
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
            role="status"
            class="rounded-xl border border-green-200 bg-green-50 px-3.5 py-2.5 text-sm text-green-700 dark:border-green-900 dark:bg-green-950 dark:text-green-400"
        >
            Formulario válido. (Aún no se envía a ningún servidor.)
        </p>

        <button
            type="submit"
            class="min-h-11 w-full cursor-pointer rounded-xl bg-[#E87524] px-5 py-2.5 text-sm leading-normal font-semibold text-white shadow-sm transition-colors duration-150 hover:bg-[#D2650F] focus-visible:ring-2 focus-visible:ring-[#E87524]/40 focus-visible:ring-offset-2 focus-visible:outline-none dark:hover:bg-[#D2650F] dark:focus-visible:ring-[#E87524]/50"
        >
            Crear cuenta →
        </button>
    </form>
</template>
