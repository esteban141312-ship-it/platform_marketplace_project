<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';

type FormState = {
    nombre: string;
    correo: string;
    contrasena: string;
    contrasena_confirmation: string;
};

type FormErrors = Partial<Record<keyof FormState, string>>;

const form = useForm<FormState>({
    nombre: '',
    correo: '',
    contrasena: '',
    contrasena_confirmation: '',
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
    errors.nombre = undefined;
    errors.correo = undefined;
    errors.contrasena = undefined;
    errors.contrasena_confirmation = undefined;

    if (!form.nombre.trim()) {
        errors.nombre = 'El nombre es obligatorio.';
    }

    if (!form.correo.trim()) {
        errors.correo = 'El correo electrónico es obligatorio.';
    } else if (!EMAIL_PATTERN.test(form.correo.trim())) {
        errors.correo = 'Ingresa un correo electrónico válido.';
    }

    if (!form.contrasena) {
        errors.contrasena = 'La contraseña es obligatoria.';
    } else if (form.contrasena.length < 8) {
        errors.contrasena = 'La contraseña debe tener al menos 8 caracteres.';
    }

    if (!form.contrasena_confirmation) {
        errors.contrasena_confirmation = 'Debes confirmar la contraseña.';
    } else if (
        form.contrasena &&
        form.contrasena !== form.contrasena_confirmation
    ) {
        errors.contrasena_confirmation = 'Las contraseñas no coinciden.';
    }

    return !Object.values(errors).some(Boolean);
}

function handleSubmit() {
    registered.value = false;
    form.clearErrors();

    if (!validate()) {
        // registered.value = true;
        return;
    }

    form.post('/registro', {
        onSuccess: () => {
            registered.value = true;
            form.reset();
        },
        onError: (serverErrors) => {
            errors.nombre = serverErrors.nombre;
            errors.correo = serverErrors.correo;
            errors.contrasena = serverErrors.contrasena;
            errors.contrasena_confirmation =
                serverErrors.contrasena_confirmation;
        },
    });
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
                for="nombre"
                class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]"
                >Nombre</label
            >
            <input
                id="nombre"
                v-model="form.nombre"
                type="text"
                autocomplete="name"
                :class="[BASE_INPUT_CLASS, borderClass(Boolean(errors.nombre))]"
                :aria-invalid="Boolean(errors.nombre)"
                :aria-describedby="errors.nombre ? 'nombre-error' : undefined"
            />
            <p
                v-if="errors.nombre"
                id="nombre-error"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.nombre }}
            </p>
        </div>

        <div class="space-y-1.5">
            <label
                for="correo"
                class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]"
                >Correo electrónico</label
            >
            <input
                id="correo"
                v-model="form.correo"
                type="email"
                autocomplete="email"
                :class="[BASE_INPUT_CLASS, borderClass(Boolean(errors.correo))]"
                :aria-invalid="Boolean(errors.correo)"
                :aria-describedby="errors.correo ? 'correo-error' : undefined"
            />
            <p
                v-if="errors.correo"
                id="correo-error"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.correo }}
            </p>
        </div>

        <div class="space-y-1.5">
            <label
                for="contrasena"
                class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]"
                >Contraseña</label
            >
            <input
                id="contrasena"
                v-model="form.contrasena"
                type="password"
                autocomplete="new-password"
                :class="[
                    BASE_INPUT_CLASS,
                    borderClass(Boolean(errors.contrasena)),
                ]"
                :aria-invalid="Boolean(errors.contrasena)"
                :aria-describedby="
                    errors.contrasena ? 'contrasena-error' : undefined
                "
            />
            <p
                v-if="errors.contrasena"
                id="contrasena-error"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.contrasena }}
            </p>
        </div>

        <div class="space-y-1.5">
            <label
                for="contrasena_confirmation"
                class="block text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]"
                >Confirmar contraseña</label
            >
            <input
                id="contrasena_confirmation"
                v-model="form.contrasena_confirmation"
                type="password"
                autocomplete="new-password"
                :class="[
                    BASE_INPUT_CLASS,
                    borderClass(Boolean(errors.contrasena_confirmation)),
                ]"
                :aria-invalid="Boolean(errors.contrasena_confirmation)"
                :aria-describedby="
                    errors.contrasena_confirmation
                        ? 'contrasena_confirmation-error'
                        : undefined
                "
            />
            <p
                v-if="errors.contrasena_confirmation"
                id="contrasena_confirmation-error"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.contrasena_confirmation }}
            </p>
        </div>

        <p
            v-if="registered"
            class="rounded-md bg-green-50 px-3 py-2 text-sm text-green-700 dark:bg-green-950 dark:text-green-400"
        >
            La cuenta se creó correctamente.
        </p>

        <button
            type="submit"
            :disabled="form.processing"
            class="w-full rounded-md border border-black bg-[#1b1b18] px-5 py-2.5 text-sm leading-normal text-white transition-colors duration-150 hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white"
        >
            {{ form.processing ? 'Registrando...' : 'Registrarse' }}
        </button>
    </form>
</template>