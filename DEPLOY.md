# Guía de Despliegue a Producción - Orbloop System

Para garantizar la seguridad y el rendimiento óptimo del sistema en un entorno real, sigue estos pasos obligatorios:

## 1. Configuración del Servidor (DocumentRoot)
**CRÍTICO:** Por seguridad, el servidor web (Apache o Nginx) debe apuntar directamente a la carpeta `/public`.
- **Apache (VirtualHost):**
  ```apache
  DocumentRoot "/ruta/a/Orbloop/public"
  <Directory "/ruta/a/Orbloop/public">
      AllowOverride All
      Require all granted
  </Directory>
  ```
- **XAMPP Local:** Si no puedes cambiar el DocumentRoot, el archivo `.htaccess` en la raíz ya redirige el tráfico a `/public`, pero lo ideal es la configuración de arriba.

## 2. Variables de Entorno (`.env`)
Edita tu archivo `.env` en el servidor:
- Cambia `APP_ENV=development` por `APP_ENV=production`.
- Esto desactivará automáticamente la visualización de errores en pantalla y activará el registro en logs.
- Asegúrate de que `APP_URL` sea la URL real (ej: `https://tu-dominio.com`).

## 3. Logs de Errores
Los errores ya no se mostrarán al usuario (verán una pantalla limpia). Para revisar qué está pasando, consulta el archivo:
- `storage/logs/error.log`

## 4. Permisos de Carpetas
Asegúrate de que el servidor tenga permisos de escritura en:
- `storage/` (y todas sus subcarpetas)
- `config/brand.json` (si planeas editarlo desde el panel en el futuro)

## 5. Base de Datos
- Importa el archivo `db/schema.sql` en tu base de datos de producción.
- (Opcional) Importa `db/seeds.sql` solo si deseas datos de prueba iniciales.

## 6. Limpieza de Seguridad (Recomendado)
Una vez que el sistema esté funcionando y la base de datos haya sido importada, por motivos de seguridad se recomienda:
- **Eliminar la carpeta `db/`**: Esto evita que alguien pueda descargar tu esquema de base de datos.
- **Eliminar el archivo `public/install.php`**: Esto previene intentos de reinstalación no autorizados.

---

**Seguridad:** El sistema ya cuenta con protección contra acceso directo a carpetas sensibles y cabeceras CSP activas mediante archivos `.htaccess` internos.

---
*Desarrollado por CodeCraftSW | Distribuido por ClickTj*
