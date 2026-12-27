# Tu primer bloque de Gutenberg

Un bloque sencillo que muestra un saludo. Es el código del video [¡Tu primer bloque Gutenberg desde cero!](https://www.youtube.com/watch?v=52fVQx47AvY), con pequeños ajustes.

## Requisitos

- WordPress 7.1 o superior
- Node.js 24.15 o superior

## Cómo usarlo

1. Copia esta carpeta en `wp-content/plugins`.
2. Abre la terminal dentro de la carpeta y ejecuta:

```bash
npm install
npm run build
```

3. Activa el plugin **Mi bloque Gutenberg** y agrega el bloque **Hello World** en una página.

## Archivos

| Archivo | Para qué sirve |
| --- | --- |
| `gutenberg-block.php` | Registra el bloque |
| `src/blocks/hello-world/block.json` | La configuración del bloque |
| `src/blocks/hello-world/index.js` | Lo que se ve en el editor y en la página |
