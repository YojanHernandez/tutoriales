# Pop-up en Gutenberg

Un bloque de WordPress con un botón que abre una ventana. Adentro puedes poner cualquier bloque: imágenes, textos o formularios.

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

3. Activa el plugin **Pop-up de Gutenberg** y agrega el bloque **Pop-up** en una página.

Para trabajar en el código usa `npm run start`: compila cada vez que guardas.

## Archivos

| Archivo | Para qué sirve |
| --- | --- |
| `pop-up-gutenberg.php` | Registra el bloque |
| `src/block.json` | La configuración del bloque |
| `src/index.js` | Une todas las partes |
| `src/edit.js` | Lo que ves en el editor |
| `src/render.php` | El HTML de la página |
| `src/view.js` | Abre el pop-up |
| `src/style.scss` | Los estilos |
