<script setup lang="ts">
import { onBeforeUnmount, reactive, ref } from 'vue';

const RESEND_COOLDOWN_SECONDS = 60;
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

type FormState = {
    email: string;
};

type FormErrors = Partial<Record<keyof FormState, string>>;

const form = reactive<FormState>({ email: '' });
const errors = reactive<FormErrors>({});
const sent = ref(false);
const resendSeconds = ref(0);

let cooldownTimer: ReturnType<typeof setInterval> | undefined;

const BASE_INPUT_CLASS =
    'w-full min-h-11 rounded-xl border bg-white px-3.5 py-2.5 text-sm text-[#172B3A] outline-none transition-colors duration-150 placeholder:text-[#5C646B]/70 focus:ring-2 focus:ring-[#E87524]/20 dark:bg-[#1f3242] dark:text-[#F5EDE4] dark:placeholder:text-[#F5EDE4]/50 dark:focus:ring-[#E87524]/30';

const PRIMARY_BUTTON_CLASS =
    'min-h-11 w-full cursor-pointer rounded-xl bg-[#E87524] px-5 py-2.5 text-sm font-semibold leading-normal text-white shadow-sm transition-colors duration-150 hover:bg-[#D2650F] focus-visible:ring-2 focus-visible:ring-[#E87524]/40 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-60 dark:hover:bg-[#D2650F] dark:focus-visible:ring-[#E87524]/50';

const SECONDARY_BUTTON_CLASS =
    'min-h-11 w-full cursor-pointer rounded-xl border border-[#e4d8c9] bg-transparent px-5 py-2.5 text-sm font-semibold leading-normal text-[#172B3A] transition-colors duration-150 hover:bg-[#FBF3EC] disabled:cursor-not-allowed disabled:opacity-60 dark:border-[#2c4255] dark:text-[#F5EDE4] dark:hover:bg-[#1f3242]';

function borderClass(hasError: boolean) {
    return hasError
        ? 'border-red-500 dark:border-red-500'
        : 'border-[#e4d8c9] focus:border-[#E87524] dark:border-[#2c4255] dark:focus:border-[#E87524]';
}

function maskEmail(email: string): string {
    const [user, domain] = email.trim().split('@');

    if (!user || !domain) {
        return email;
    }

    const visibleCount = Math.min(2, user.length);
    const visible = user.slice(0, visibleCount);
    const maskedLength = Math.max(user.length - visibleCount, 3);

    return `${visible}${'*'.repeat(maskedLength)}@${domain}`;
}

function formatTime(totalSeconds: number): string {
    const minutes = Math.floor(totalSeconds / 60)
        .toString()
        .padStart(2, '0');
    const seconds = (totalSeconds % 60).toString().padStart(2, '0');

    return `${minutes}:${seconds}`;
}

function startCooldown() {
    resendSeconds.value = RESEND_COOLDOWN_SECONDS;
    clearInterval(cooldownTimer);

    cooldownTimer = setInterval(() => {
        if (resendSeconds.value <= 1) {
            resendSeconds.value = 0;
            clearInterval(cooldownTimer);
            return;
        }

        resendSeconds.value -= 1;
    }, 1000);
}

function validate(): boolean {
    errors.email = undefined;

    if (!form.email.trim()) {
        errors.email = 'El correo electrónico es obligatorio.';
    } else if (!EMAIL_PATTERN.test(form.email.trim())) {
        errors.email =
            'Ingresa un correo electrónico válido, por ejemplo nombre@correo.com.';
    }

    return !errors.email;
}

function handleSubmit() {
    if (validate()) {
        sent.value = true;
        startCooldown();
    }
}

function handleResend() {
    if (resendSeconds.value > 0) {
        return;
    }

    startCooldown();
}

onBeforeUnmount(() => clearInterval(cooldownTimer));
</script>

<template>
    <form
        v-if="!sent"
        novalidate
        class="w-full max-w-sm space-y-5"
        @submit.prevent="handleSubmit"
    >
        <div class="space-y-1.5">
            <label
                for="email"
                class="block text-sm font-semibold text-[#172B3A] dark:text-[#F5EDE4]"
                >Correo electrónico
                <span class="text-red-600 dark:text-red-400" aria-hidden="true"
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
                placeholder="tucorreo@ejemplo.com"
                :class="[BASE_INPUT_CLASS, borderClass(Boolean(errors.email))]"
                :aria-invalid="Boolean(errors.email)"
                :aria-describedby="errors.email ? 'email-error' : 'email-hint'"
            />
            <p
                v-if="errors.email"
                id="email-error"
                class="text-sm text-red-600 dark:text-red-400"
            >
                {{ errors.email }}
            </p>
            <p
                v-else
                id="email-hint"
                class="text-xs text-[#5C646B] dark:text-[#9fb0bb]"
            >
                Recibirás un enlace de un solo uso, válido por 15 minutos.
            </p>
        </div>

        <button type="submit" :class="PRIMARY_BUTTON_CLASS">
            Enviar enlace de recuperación →
        </button>

        <a
            href="/login"
            class="block text-center text-sm font-medium text-[#E87524] hover:underline dark:text-[#f0975c]"
        >
            ← Volver a iniciar sesión
        </a>
    </form>

    <div v-else role="status" class="w-full max-w-sm space-y-5 text-center">
        <div
            class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-green-700 dark:bg-green-950 dark:text-green-400"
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
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                />
            </svg>
        </div>

        <h2 class="text-xl font-bold text-[#172B3A] dark:text-[#F5EDE4]">
            ¡Enlace enviado!
        </h2>
        <p class="text-sm text-[#5C646B] dark:text-[#9fb0bb]">
            Revisa tu bandeja de entrada para restablecer el acceso a tu cuenta.
        </p>

        <div
            class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-left text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-300"
        >
            Enviado a <strong>{{ maskEmail(form.email) }}</strong
            >. El enlace de un solo uso expira en <strong>15 minutos</strong>.
        </div>

        <a
            :href="'/login'"
            :class="PRIMARY_BUTTON_CLASS + ' block text-center no-underline'"
        >
            Volver a iniciar sesión →
        </a>

        <button
            type="button"
            :disabled="resendSeconds > 0"
            :class="SECONDARY_BUTTON_CLASS"
            @click="handleResend"
        >
            {{
                resendSeconds > 0
                    ? `Reenviar enlace (${formatTime(resendSeconds)})`
                    : 'Reenviar enlace'
            }}
        </button>

        <p class="text-xs text-[#5C646B] dark:text-[#9fb0bb]">
            ¿No lo encuentras? Revisa tu carpeta de spam o no deseados.
        </p>
    </div>
</template>
