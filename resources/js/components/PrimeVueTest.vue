<script setup lang="ts">
import Button from 'primevue/button';
import Card from 'primevue/card';
import Dialog from 'primevue/dialog';
import { ref } from 'vue';
import { useCounterStore } from '@/stores/counter'; 

const visible = ref<boolean>(false);
const counter = useCounterStore(); 
</script>

<template>
    <div class="mx-auto flex max-w-md flex-col gap-4 p-6">
        <Card class="shadow-lg">
            <template #title>
                <span class="text-primary">ShopNet + PrimeVue</span>
            </template>
            <template #subtitle>PrimeVue v5 · Tailwind v4 · Pinia</template>
            <template #content>
                <p class="mb-4 text-sm text-surface-600 dark:text-surface-300">
                    Si ves estilos y botones correctos, la integración funciona.
                </p>

                <div class="flex items-center gap-3 rounded-lg bg-surface-100 p-3 dark:bg-surface-800">
                    <span class="font-semibold">Contador (Pinia): {{ counter.count }}</span>
                    <Button label="+1" size="small" icon="pi pi-plus" @click="counter.increment()" />
                    <Button label="Reset" size="small" severity="secondary" outlined @click="counter.reset()" />
                </div>
            </template>
            <template #footer>
                <div class="flex gap-2">
                    <Button label="Abrir diálogo" icon="pi pi-external-link" @click="visible = true" />
                    <Button label="Cancelar" severity="secondary" variant="text" />
                </div>
            </template>
        </Card>

        <Dialog v-model:visible="visible" modal header="¡Funciona!" :style="{ width: '24rem' }">
            <p class="text-surface-700 dark:text-surface-200">
                PrimeVue y Tailwind CSS v4 conviven sin conflictos.
            </p>
            <template #footer>
                <Button label="Cerrar" icon="pi pi-check" @click="visible = false" />
            </template>
        </Dialog>
    </div>
</template>