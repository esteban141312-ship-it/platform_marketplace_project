<script setup lang="ts">
defineProps<{
    type?: 'success' | 'error';
    message: string;
}>();
</script>

<template>
    <div
        v-if="message"
        class="alert-message"
        :class="type || 'success'"
    >
        {{ message }}
    </div>
</template>

<style scoped>
.alert-message {
    padding: 10px 12px;
    border-radius: 6px;
    font-size: 14px;
}

.success {
    color: #166534;
    background-color: #dcfce7;
    border: 1px solid #86efac;
}

.error {
    color: #991b1b;
    background-color: #fee2e2;
    border: 1px solid #fca5a5;
}
</style>
