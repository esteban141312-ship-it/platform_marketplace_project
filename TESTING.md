# Pruebas de frontend

## Herramienta seleccionada: Vitest

Se evaluaron **Vitest** y **Jest** para el frontend (Vue 3 + TypeScript sobre Vite). Se eligió **Vitest** porque:

- Reutiliza el mismo pipeline de transformación de Vite (ESM nativo, alias `@/*`, soporte de archivos `.vue`), por lo que no requiere una configuración de transform por separado (Jest necesitaría `ts-jest`/`babel-jest` + `vue-jest` configurados a mano).
- El toolchain del proyecto (`vite-plus`, paquete `vite`) ya trae Vitest integrado — el comando `vp test` de `package.json` ya es, internamente, Vitest. Añadir Jest implicaría un segundo runner en paralelo sin aprovechar nada de lo ya instalado.
- API compatible con Jest (`describe`, `it`, `expect`), así que la curva de aprendizaje es mínima.
- Arranque y ejecución más rápidos al no tener que levantar un entorno de transformación adicional.

## Configuración

Se añadió un `vitest.config.ts` propio en la raíz del proyecto (en vez de reutilizar `vite.config.ts`), porque `vite.config.ts` carga el plugin `@laravel/vite-plugin-wayfinder`, que ejecuta `php artisan wayfinder:generate` y por lo tanto requiere el backend de Laravel instalado (`composer install`). Para que las pruebas de frontend puedan correr de forma aislada, `vitest.config.ts` solo incluye:

- El plugin `@vitejs/plugin-vue` (soporte de `.vue`).
- El alias `@` → `resources/js` (igual que en `tsconfig.json`).
- Entorno de pruebas `jsdom`, para poder montar componentes Vue en el futuro.

Dependencias añadidas (`devDependencies`): `jsdom`, `@vue/test-utils`. (`vitest` ya venía incluido de forma transitiva por el toolchain `vite-plus`).

## Cómo ejecutar las pruebas

```bash
npm test          # ejecuta todas las pruebas una vez
npm run test:watch  # modo watch, vuelve a correr al guardar
```

## Prueba de ejemplo

`resources/js/lib/utils.test.ts` prueba la función `cn()` (`resources/js/lib/utils.ts`), que combina clases de Tailwind:

- Une clases simples.
- Ignora valores falsy (`false`, `undefined`, `null`).
- Resuelve clases de Tailwind en conflicto, quedándose con la última.

## Escribir una prueba nueva

1. Crear un archivo junto al código que se quiere probar, con sufijo `.test.ts` (o `.spec.ts`).
2. Importar lo que se necesite de `vitest` (`describe`, `it`, `expect`, `vi`).
3. Para componentes `.vue`, usar `@vue/test-utils` (`mount`/`shallowMount`); el entorno `jsdom` ya está configurado.
4. Correr `npm test` para verificar.
