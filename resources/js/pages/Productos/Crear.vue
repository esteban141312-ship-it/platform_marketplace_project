<script setup lang="ts">
import { reactive, ref } from 'vue';

interface Categoria {
    id_categorias: number;
    nombre: string;
}

defineProps<{ categorias: Categoria[] }>();

const form = reactive({
    nombre: '',
    descripcion: '',
    id_categorias: '' as number | '',
    precio: '' as number | '',
    stock: '' as number | '',
});
const archivos = ref<File[]>([]);
const errores = ref<Record<string, string[]>>({});
const mensaje = ref('');
const enviando = ref(false);

function onFiles(e: Event) {
    archivos.value = Array.from((e.target as HTMLInputElement).files ?? []);
}

// Laravel guarda el token CSRF en la cookie XSRF-TOKEN
function xsrfToken(): string {
    const m = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);
    return m ? decodeURIComponent(m[1]) : '';
}

async function enviar() {
    enviando.value = true;
    errores.value = {};
    mensaje.value = '';

    const data = new FormData();
    Object.entries(form).forEach(([k, v]) => data.append(k, String(v)));
    archivos.value.forEach((f) => data.append('imagenes[]', f));

    try {
        const res = await fetch('/api/products', {
            method: 'POST',
            headers: { Accept: 'application/json', 'X-XSRF-TOKEN': xsrfToken() },
            credentials: 'same-origin',
            body: data, // NO poner Content-Type: el navegador lo define
        });
        const json = await res.json();

        if (res.status === 201) {
            mensaje.value = json.message;
            Object.assign(form, { nombre: '', descripcion: '', id_categorias: '', precio: '', stock: '' });
            archivos.value = [];
        } else if (res.status === 422) {
            errores.value = json.errors;
        } else if (res.status === 403) {
            mensaje.value = 'Solo el propietario (vendedor) puede crear productos.';
        } else {
            mensaje.value = json.message ?? 'Ocurrió un error.';
        }
    } finally {
        enviando.value = false;
    }
}
</script>

<template>
    <form class="mx-auto max-w-xl space-y-4 p-6" @submit.prevent="enviar">
        <h1 class="text-2xl font-semibold">Crear producto</h1>

        <p v-if="mensaje" class="rounded bg-gray-100 p-3 text-sm">{{ mensaje }}</p>

        <div>
            <label class="block text-sm font-medium">Nombre</label>
            <input v-model="form.nombre" type="text" class="w-full rounded border p-2" />
            <p v-for="e in errores.nombre" :key="e" class="text-sm text-red-600">{{ e }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium">Descripción</label>
            <textarea v-model="form.descripcion" class="w-full rounded border p-2" rows="3" />
            <p v-for="e in errores.descripcion" :key="e" class="text-sm text-red-600">{{ e }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium">Categoría</label>
            <select v-model="form.id_categorias" class="w-full rounded border p-2">
                <option value="" disabled>Selecciona una categoría</option>
                <option v-for="c in categorias" :key="c.id_categorias" :value="c.id_categorias">
                    {{ c.nombre }}
                </option>
            </select>
            <p v-for="e in errores.id_categorias" :key="e" class="text-sm text-red-600">{{ e }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Precio</label>
                <input v-model="form.precio" type="number" step="0.01" class="w-full rounded border p-2" />
                <p v-for="e in errores.precio" :key="e" class="text-sm text-red-600">{{ e }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium">Stock</label>
                <input v-model="form.stock" type="number" class="w-full rounded border p-2" />
                <p v-for="e in errores.stock" :key="e" class="text-sm text-red-600">{{ e }}</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium">Imágenes (máx. 5, JPG/PNG/WEBP, 2 MB c/u)</label>
            <input type="file" multiple accept="image/jpeg,image/png,image/webp" @change="onFiles" />
            <template v-for="(msgs, campo) in errores" :key="campo">
                <p v-if="String(campo).startsWith('imagenes')" class="text-sm text-red-600">{{ msgs[0] }}</p>
            </template>
        </div>

        <button
            type="submit"
            :disabled="enviando"
            class="rounded bg-gray-900 px-4 py-2 text-white disabled:opacity-50"
        >
            {{ enviando ? 'Guardando…' : 'Guardar producto' }}
        </button>
    </form>
</template>