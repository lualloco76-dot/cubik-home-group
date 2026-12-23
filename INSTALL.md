# CUBIK HOME GROUP SAS — versión inicial
Requisitos: PHP 8.2+, PDO MySQL, fileinfo, MySQL 8 o MariaDB compatible, Apache.
1. Importar database/schema.sql y crear un usuario MySQL con permisos sobre cubik_home.
2. Copiar config/local.example.php a config/local.php y configurar credenciales.
3. Configurar el DocumentRoot de Apache exclusivamente en public/; habilitar .htaccess y HTTPS.
4. Dar permiso de escritura a public/uploads al usuario del servidor. No permitir ejecución de scripts allí.
5. Desde terminal ejecutar php scripts/create_admin.php correo@empresa.com y elegir contraseña.
6. Abrir /admin.php, crear páginas misión, visión, calidad y privacidad. Usar slug privacidad para habilitar cotizaciones. Revisar y aprobar textos legales antes de publicar.
7. Crear proyectos, cargar fotografías autorizadas y marcar Publicar.
No incluye datos empresariales verificados, logo definitivo, modelos 3D ni fotografías de obras reales.
Estado: prototipo funcional sin pruebas de integración. Antes de producción: verificar permisos, sesiones HTTPS, límites de intentos y solicitudes, copias de seguridad, política de retención, historial de consentimiento, seguridad de imágenes y cumplimiento legal. No utilizar con datos reales hasta completar pruebas.
