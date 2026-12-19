# Estructura del Frontend - ShopNet

## Tabla de contenido

1. [Objetivo](#1-objetivo)
2. [Estructura de carpetas](#2-estructura-de-carpetas)
   - [Descripción de los directorios](#descripción-de-los-directorios)
3. [Convenciones de nomenclatura](#3-convenciones-de-nomenclatura)
4. [Organización y buenas prácticas](#4-organización-y-buenas-prácticas)

## 1. Objetivo

Este directorio contiene los archivos y recursos necesarios para el desarrollo del frontend de ShopNet S.A.S.

Su organización busca facilitar el desarrollo, mantenimiento y reutilización del código, estableciendo una estructura clara para separar las páginas, los componentes visuales, la lógica reutilizable y los estados de la aplicación.

## 2. Estructura de carpetas

La organización definida para `resources/js` es la siguiente:

```text
resources/js/
├── components/
├── composables/
├── layouts/
├── lib/
├── pages/
├── stores/
├── types/
├── app.ts
└── README.md
```

### Descripción de los directorios

| Directorio | Descripción |
|---|---|
| `components/` | Almacena componentes reutilizables de la interfaz, como botones, formularios y tarjetas. |
| `composables/` | Contiene funciones reutilizables que encapsulan lógica de Vue mediante Composition API. |
| `layouts/` | Organiza las estructuras generales de las páginas, como encabezados, menús de navegación y barras laterales. |
| `lib/` | Contiene utilidades, configuraciones y funciones auxiliares. |
| `pages/` | Almacena las páginas o vistas principales de la aplicación. |
| `stores/` | Gestiona los estados globales mediante Pinia, cuando corresponda. |
| `types/` | Contiene las definiciones de tipos e interfaces utilizadas en TypeScript. |

## 3. Convenciones de nomenclatura

Para mantener la uniformidad del código, el equipo establece las siguientes convenciones:

- **PascalCase:** se utiliza para nombrar componentes Vue. Ejemplo: `ProductCard.vue`.
- **camelCase:** se utiliza para variables, funciones y propiedades. Ejemplo: `getProducts`, `productList`.
- **kebab-case:** se utiliza para nombres de rutas y archivos CSS. Ejemplo: `product-list.css`, `create-product`.

## 4. Organización y buenas prácticas

- Cada archivo debe ubicarse en el directorio que corresponda a su responsabilidad.
- Los componentes reutilizables deben mantenerse en `components/`.
- La lógica que pueda compartirse entre diferentes componentes debe organizarse en `composables/`.
- Las páginas deben mantenerse separadas de los componentes reutilizables.
- Se debe respetar la nomenclatura acordada por el equipo.
- Se debe evitar duplicar código y procurar que cada archivo tenga una responsabilidad definida.

---

**Proyecto:** ShopNet S.A.S.  
**Área:** Frontend  
**Tecnologías:** Vue 3, TypeScript e Inertia.js.