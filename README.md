# Orbloop - Sistema de Gestión de Citas & Lealtad

Sistema profesional SaaS-ready desarrollado en PHP con arquitectura MVC, diseñado para la gestión automatizada de citas y programas de fidelización para negocios de servicios.

## Guía de Despliegue Rápido

### Requisitos Previos
- **Servidor**: Apache con `mod_rewrite` habilitado.
- **PHP**: Versión 8.0 o superior.
- **Base de Datos**: MySQL / MariaDB.

### Pasos de Instalación
1.  **Clonar/Cargar archivos**: Sube el proyecto a tu servidor.
2.  **Configurar Entorno**:
    - Copia el archivo `.env.example` y cámbialo a `.env`.
    - Edita `.env` con tus credenciales de base de datos (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
3.  **Base de Datos**:
    - Importa el archivo `db/schema.sql` en tu base de datos para crear la estructura.
    - (Opcional) Importa `db/seeds.sql` para tener datos de prueba iniciales.
4.  **Configurar Apache**: Asegúrate de que el servidor apunte a la carpeta raíz. El sistema utiliza el archivo `.htaccess` en la raíz para redirigir todo el tráfico al Front Controller en `public/index.php`.
5.  **Primer Inicio**: El sistema detectará automáticamente si faltan configuraciones y te guiará.

---

## Características Destacadas

### Panel Administrativo (MVC)
- **Dashboard en Tiempo Real**: Métricas de citas, clientes registrados y notificaciones.
- **Agenda Inteligente**: Gestión total de citas con cambios de estado automatizados.
- **Motor de Lealtad**: Asignación automática de puntos y sellos al completar servicios.
- **Configuración Dinámica**: Personalización de marca, servicios, horarios y premios desde la interfaz.

### Portal del Cliente
- **Login Unificado**: Acceso simplificado para clientes y administradores desde una única interfaz.
- **Tarjeta Digital Premium**: Visualización de puntos acumulados, sellos y código QR para identificación rápida.
- **Agendamiento Online**: Sistema de reserva de citas con validación de disponibilidad en tiempo real.
- **Registro de Fidelidad**: Los clientes pueden unirse al programa y gestionar su historial de visitas.

---

## Stack Técnico
- **Core**: PHP 8 (Arquitectura MVC pura con Router centralizado).
- **Frontend**: Tailwind CSS (via CDN) para una interfaz ultra-rápida y moderna.
- **Base de Datos**: MySQL con interacción mediante **PDO** y Singletons de conexión.
- **Seguridad**:
  - Protección **CSRF** en todos los formularios.
  - Middlewares de autenticación para áreas restringidas.
  - Gestión de variables de entorno mediante `.env`.
  - Protección de directorios sensibles vía `.htaccess`.

---

## Estructura y Documentación
Para una explicación detallada de la arquitectura, manual técnico e instrucciones de despliegue, consulta la carpeta:
[docs/documentation.md](docs/documentation.md)

---

## Licencia
Este proyecto es propiedad privada. Consulta los términos de uso en la sección legal del sistema.

---
*Desarrollado por CodeCraftSW | Distribuido por ClickTj*
