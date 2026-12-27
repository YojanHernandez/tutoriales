# Slider con SCF y Swiper

Un bloque de WordPress para crear un slider con imagen, título, texto y botón.

## Requisitos

- WordPress 7.1 o superior
- El plugin Secure Custom Fields
- Node.js 24.15 o superior

## Cómo usarlo

1. Copia esta carpeta en `wp-content/plugins`.
2. Abre la terminal dentro de la carpeta y ejecuta:

```bash
npm install
npm run build
```

3. Activa el plugin **Slider con SCF** y agrega el bloque **Slider** en una página.

Para trabajar en el código usa `npm run start`: compila cada vez que guardas.

## Archivos

| Archivo | Para qué sirve |
| --- | --- |
| `slider-scf.php` | Registra el bloque |
| `acf-json/` | Los campos del bloque |
| `src/block.json` | La configuración del bloque |
| `src/render.php` | El HTML |
| `src/index.js` | Activa Swiper |
| `src/style.scss` | Los estilos |
