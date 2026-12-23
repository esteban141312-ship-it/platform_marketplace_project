<script setup lang="ts">
import { reactive, ref } from "vue";
import InputField from "@/components/InputField.vue";
import AlertMessage from "@/components/AlertMessage.vue";

type FormState = {
    name: string;
    email: string;
    password: string;
    passwordConfirmation: string;
};

type FormErrors = Partial<Record<keyof FormState, string>>;

const form = reactive<FormState>({
    name: "",
    email: "",
    password: "",
    passwordConfirmation: "",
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
        errors.name = "El nombre es obligatorio.";
    }

    if (!form.email.trim()) {
        errors.email = "El correo electrónico es obligatorio.";
    } else if (!EMAIL_PATTERN.test(form.email.trim())) {
        errors.email = "Ingresa un correo electrónico válido.";
    }

    if (!form.password) {
        errors.password = "La contraseña es obligatoria.";
    }

    if (!form.passwordConfirmation) {
        errors.passwordConfirmation = "Debes confirmar la contraseña.";
    } else if (form.password && form.password !== form.passwordConfirmation) {
        errors.passwordConfirmation = "Las contraseñas no coinciden.";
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
        <InputField
            id="name"
            label="Nombre"
            v-model="form.name"
            :error="errors.name"
        />

        <InputField
            id="email"
            label="Correo electrónico"
            v-model="form.email"
            type="email"
            :error="errors.email"
        />

        <InputField
            id="password"
            label="Contraseña"
            v-model="form.password"
            type="password"
            :error="errors.password"
        />

        <InputField
            id="password-confirmation"
            label="Confirmar contraseña"
            v-model="form.passwordConfirmation"
            type="password"
            :error="errors.passwordConfirmation"
        />

        <AlertMessage
            v-if="registered"
            type="success"
            message="Formulario válido. (Aún no se envía a ningún servidor.)"
        />

        <button
            type="submit"
            class="w-full rounded-md border border-black bg-[#1b1b18] px-5 py-2.5 text-sm text-white"
        >
            Registrarse
        </button>
    </form>
</template>
