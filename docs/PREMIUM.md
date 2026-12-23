# CUBIK Premium 2.0
## Arquitectura
Migrar en directorio independiente app-v2 mediante Composer a Laravel 13 (verificar PHP 8.3+ y compatibilidad de dependencias antes de instalar). MySQL, Blade, Vite, GSAP, Three.js progresivo. Mantener main intacta.
## Diseño
Azul #10265C, amarillo #FFC107, naranja #F58220, marfil #F5F3ED, carbón #111318. Tipografía editorial, retícula arquitectónica, hero inmersivo, menú de pantalla completa, portafolio y cotizador. No presentar renders conceptuales como obras reales.
## Módulos
CMS, proyectos, imágenes, CRM, cotizaciones, portal cliente, documentos privados, avance de obra, auditoría, roles, versiones de políticas.
## Instalación prevista
composer create-project laravel/laravel app-v2 "^13.0"
Configurar .env con MySQL y credenciales locales; php artisan key:generate si no existe clave; php artisan migrate; npm install; npm run build.
## Aceptación
Pruebas de autorización por cliente, CSRF, XSS, validación de archivos, rate limiting, navegación móvil, reduced motion, accesibilidad teclado, backups y recuperación. Revisar privacidad colombiana antes de producción.
## Estado
Plan técnico inicial, no migración ejecutada. Figma, Context7 y GitHub disponibles; otros MCP pendientes.
