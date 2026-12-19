
<script setup lang="ts">
const metrics = [
    {
        value: '+10K',
        label: 'Tiendas y vendedores',
        icon: 'pi pi-shop',
    },
    {
        value: '32',
        label: 'Departamentos',
        icon: 'pi pi-map',
    },
    {
        value: '100%',
        label: 'Compra protegida',
        icon: 'pi pi-shield',
    },
]

const categories = [
    {
        name: 'Tecnología',
        icon: 'pi pi-mobile',
    },
    {
        name: 'Moda',
        icon: 'pi pi-star',
    },
    {
        name: 'Hogar',
        icon: 'pi pi-home',
    },
    {
        name: 'Deportes',
        icon: 'pi pi-bolt',
    },
]
</script>

<template>
    <aside
        class="relative hidden min-h-[680px] w-full
        overflow-hidden rounded-[2rem]
        bg-shopnet-brown shadow-xl lg:block"
    >
        <!-- COLLAGE DE PRODUCTOS -->
        <div class="absolute inset-0 grid grid-cols-2 grid-rows-2 gap-1">

            <!-- Tecnología -->
            <div class="overflow-hidden">
                <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=900"
                    alt="Computador portátil"
                    class="h-full w-full object-cover transition
                    duration-700 hover:scale-105"
                />
            </div>

            <!-- Moda -->
            <div class="overflow-hidden">
                <img
                    src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=900"
                    alt="Colección de ropa"
                    class="h-full w-full object-cover transition
                    duration-700 hover:scale-105"
                />
            </div>

            <!-- Hogar -->
            <div class="overflow-hidden">
                <img
                    src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=900"
                    alt="Decoración para el hogar"
                    class="h-full w-full object-cover transition
                    duration-700 hover:scale-105"
                />
            </div>

            <!-- Deportes -->
            <div class="overflow-hidden">
                <img
                    src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=900"
                    alt="Calzado deportivo"
                    class="h-full w-full object-cover transition
                    duration-700 hover:scale-105"
                />
            </div>
        </div>

        <!-- CAPA OSCURA -->
        <div
            class="absolute inset-0 bg-gradient-to-b
            from-black/10 via-black/10 to-black/65"
        ></div>

        <!-- BADGES SUPERIORES -->
        <div
            class="absolute left-6 right-6 top-6
            flex items-center justify-between gap-3"
        >
            <span
                class="rounded-full border border-white/20
                bg-shopnet-brown/80 px-4 py-2
                text-xs font-semibold text-white
                backdrop-blur-md"
            >
                <i class="pi pi-star-fill mr-2 text-yellow-400"></i>
                100% Variedad
            </span>

            <span
                class="rounded-full border border-white/20
                bg-shopnet-brown/80 px-4 py-2
                text-xs font-semibold text-white
                backdrop-blur-md"
            >
                <i class="pi pi-shop mr-2 text-orange-300"></i>
                Multitienda
            </span>
        </div>

        <!-- TARJETA DE BRANDING -->
        <div
            class="absolute bottom-8 left-6 right-6
            rounded-2xl border border-white/15
            bg-shopnet-brown/95 p-6 text-white
            shadow-2xl backdrop-blur-xl
            sm:bottom-10 sm:left-8 sm:right-8
            sm:p-8"
        >
            <!-- IDENTIFICADOR -->
            <div
                class="inline-flex items-center gap-2
                text-[10px] font-bold uppercase
                tracking-widest text-orange-300"
            >
                <i class="pi pi-shop"></i>
                Marketplace multitienda
            </div>

            <!-- TÍTULO -->
            <h1
                class="mt-4 text-3xl font-extrabold
                leading-tight tracking-tight
                sm:text-4xl"
            >
                Todo lo que buscas,
                <span class="text-shopnet-terracotta">
                    en un solo lugar.
                </span>
            </h1>

            <!-- DESCRIPCIÓN -->
            <p
                class="mt-4 max-w-lg text-sm
                leading-7 text-white/70"
            >
                Miles de productos, tiendas y vendedores
                colombianos en una sola vitrina digital.
                Descubre tecnología, moda, hogar y mucho más.
            </p>

            <!-- CATEGORÍAS -->
            <div class="mt-5 flex flex-wrap gap-2">
                <span
                    v-for="category in categories"
                    :key="category.name"
                    class="rounded-lg border border-white/10
                    bg-white/10 px-3 py-2 text-[11px]
                    font-medium text-white/80"
                >
                    <i :class="category.icon" class="mr-1"></i>
                    {{ category.name }}
                </span>
            </div>

            <!-- SEPARADOR -->
            <div class="my-6 h-px bg-white/15"></div>

            <!-- MÉTRICAS -->
            <div class="grid grid-cols-3 gap-3">
                <div
                    v-for="metric in metrics"
                    :key="metric.label"
                    class="min-w-0"
                >
                    <div
                        class="mb-2 text-orange-300"
                    >
                        <i :class="metric.icon"></i>
                    </div>

                    <p class="text-2xl font-extrabold sm:text-3xl">
                        {{ metric.value }}
                    </p>

                    <p
                        class="mt-1 text-[10px]
                        leading-4 text-white/60
                        sm:text-xs"
                    >
                        {{ metric.label }}
                    </p>
                </div>
            </div>
        </div>
    </aside>
</template>
