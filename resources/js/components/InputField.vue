<script setup lang="ts">
defineProps<{
    id: string;
    label: string;
    modelValue: string;
    type?: string;
    placeholder?: string;
    error?: string;
    success?: boolean;
}>();

defineEmits<{
    "update:modelValue": [value: string];
}>();
</script>

<template>
    <div class="input-field">
        <label :for="id">{{ label }}</label>

        <!-- Campo de entrada  -->
        <input
            :id="id"
            :type="type || 'text'"
            :value="modelValue"
            :placeholder="placeholder"
            :class="{
                error: error, // Aplica el estilo de error si existe un mensaje.
                success: success && !error, // Aplica el estilo correcto si no hay errores.
            }"
            @input="
                $emit(
                    'update:modelValue',
                    ($event.target as HTMLInputElement).value,
                )
            "
        />

        <p v-if="error" class="error-message">
            {{ error }}
        </p>
    </div>
</template>

<style scoped>
.input-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

label {
    font-size: 14px;
    font-weight: 500;
}

input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #e3e3e0;
    border-radius: 6px;
    outline: none;
    transition:
        border-color 150ms,
        box-shadow 150ms;
}

input:focus {
    border-color: #1b1b18;
    box-shadow: 0 0 0 2px rgb(27 27 24 / 10%);
}

input.error {
    border-color: #ef4444;
}

input.success {
    border-color: #22c55e;
}

.error-message {
    color: #dc2626;
    font-size: 14px;
}
</style>
