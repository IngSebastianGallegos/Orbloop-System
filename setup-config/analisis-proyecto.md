# Análisis del Proyecto: Orbloop

## Estructura General

Orbloop es una plataforma SaaS desarrollada en **PHP** diseñada para la gestión automatizada de **citas** y **programas de lealtad** (puntos/sellos) para negocios de servicios. El proyecto sigue un patrón de diseño **MVC (Modelo-Vista-Controlador)** puro, con un enrutador centralizado (`Router.php`) y una separación estricta entre la lógica de negocio, el acceso a datos y la interfaz de usuario. Utiliza **Tailwind CSS (CDN)** para el diseño visual y **PDO** para la interacción con la base de datos **MySQL**.

- **Lenguaje:** PHP 8+
- **Base de Datos:** MySQL (PDO)
- **Frontend:** Tailwind CSS (CDN), Font Awesome, Plus Jakarta Sans (Google Fonts)
- **Patrón:** MVC personalizado con Router, Middlewares y Services
- **Zona Horaria:** America/Mexico_City

---

## Árbol Completo del Proyecto

```
Orbloop/
├── .env                                ← Variables de entorno (credenciales DB)
├── .env.example                        ← Plantilla de variables de entorno
├── .htaccess                           ← Reglas de reescritura Apache (raíz)
├── config.php                          ← Bootstrapper principal del sistema
├── DEPLOY.md                           ← Instrucciones de despliegue y producción
├── README.md                           ← Documentación general del proyecto
│
├── app/                                ← Núcleo MVC
│   ├── .htaccess                       ← Protección de acceso directo a archivos PHP
│   ├── autoload.php                    ← Carga automática de clases (PSR-4)
│   ├── controllers/                    ← Controladores (Lógica de control)
│   │   ├── AgendarController.php       ← Agendamiento público de citas
│   │   ├── AppointmentController.php   ← Motor de citas (book, confirm, cancel, complete)
│   │   ├── AuthController.php          ← Gestión de autenticación y logout
│   │   ├── CanjesController.php        ← Historial de recompensas
│   │   ├── CitasController.php         ← Gestión de citas + acciones API
│   │   ├── ClientesController.php      ← Gestión de clientes + acciones API
│   │   ├── ConfiguracionController.php ← Configuración del negocio + acciones API
│   │   ├── DashboardController.php     ← Panel principal + API notificaciones
│   │   ├── ErrorController.php         ← Manejo de errores (404, 500)
│   │   ├── HistorialClienteController.php ← Auditoría por cliente
│   │   ├── IndexController.php         ← Landing pública
│   │   ├── InfoController.php          ← Información pública del sistema
│   │   ├── InformacionController.php   ← Información administrativa
│   │   ├── LealtadController.php       ← Programa de lealtad
│   │   ├── LoginController.php         ← Login unificado (Admin/Cliente)
│   │   ├── MiTarjetaController.php     ← Tarjeta digital del cliente
│   │   └── RegistroController.php      ← Registro de nuevos clientes
│   ├── helpers/                        ← Utilidades y Helpers
│   │   ├── EnvLoader.php               ← Carga variables .env
│   │   ├── EventHelper.php             ← Estilos de notificaciones
│   │   ├── PhoneHelper.php             ← Normalización de teléfonos
│   │   ├── Response.php                ← Respuestas HTTP (redirect, json)
│   │   └── Router.php                  ← Enrutador MVC centralizado
│   ├── middlewares/                     ← Middlewares de capa intermedia
│   │   └── AuthMiddleware.php          ← Protección de rutas administrativas
│   ├── models/                         ← Modelos de datos (PDO)
│   │   ├── AppointmentModel.php        ← CRUD de citas
│   │   ├── BaseModel.php               ← Conexión base y métodos comunes
│   │   ├── ClientModel.php             ← CRUD de clientes y lealtad
│   │   ├── ConfigModel.php             ← CRUD de configuración del negocio
│   │   ├── NotificationModel.php       ← Gestión de notificaciones
│   │   └── StatsModel.php              ← Métricas y estadísticas
│   └── services/                       ← Servicios de lógica de negocio
│       ├── LoyaltyService.php          ← Cálculo de puntos y sellos
│       └── SlotService.php             ← Disponibilidad de horarios
│
├── config/                             ← Configuración de infraestructura
│   ├── .htaccess                       ← Protección de archivos de configuración
│   ├── brand.json                      ← Identidad visual (Movido desde setup-config)
│   └── Database.php                    ← Singleton de conexión PDO
│
├── db/                                 ← Scripts de base de datos
│   ├── .htaccess                       ← Protección de scripts SQL
│   ├── schema.sql                      ← Estructura completa (Sustituye sys_citas.sql)
│   └── seeds.sql                       ← Datos iniciales y de prueba
│
├── docs/                               ← Documentación técnica
│   └── documentation.md                ← Manual técnico del sistema
│
├── legal/                              ← Páginas legales
│   ├── privacidad.php                  ← Política de privacidad
│   └── terminos.php                    ← Términos y condiciones
│
├── public/                             ← Directorio público (Document Root)
│   ├── .htaccess                       ← Reescritura total hacia index.php
│   ├── index.php                       ← Punto de entrada MVC principal
│   ├── install.php                     ← Asistente de instalación
│   └── assets/                         ← Recursos estáticos
│       ├── css/                        ← (Actualmente vía CDN)
│       ├── js/                         ← (Actualmente inline/CDN)
│       └── images/                     ← Imágenes y logos del sistema
│           ├── icono_orbloop.png       ← Icono principal
│           ├── logo_orbloop.png        ← Logo principal
│           └── business_branding/      ← Logos/Favicons dinámicos del negocio
│
├── resources/                          ← Recursos de la aplicación
│   └── views/                          ← Plantillas de interfaz (Vistas)
│       ├── index.php                   ← Landing page pública
│       ├── info.php                    ← Página de información pública
│       ├── admin/                      ← Panel de administración
│       │   ├── dashboard.php           ← Panel principal con métricas
│       │   ├── citas.php               ← Gestión de agenda de citas
│       │   ├── clientes.php            ← Directorio de clientes
│       │   ├── configuracion.php       ← Ajustes del negocio
│       │   ├── lealtad.php             ← Programa de lealtad
│       │   ├── canjes.php              ← Historial de recompensas
│       │   └── informacion.php         ← Información del sistema
│       ├── auth/                       ← Autenticació
│       │   └── login.php               ← Login de cliente y administrador
│       ├── client/                     ← Vistas del cliente
│       │   ├── agendar.php             ← Agendamiento de cita
│       │   ├── mi_tarjeta.php          ← Tarjeta digital QR
│       │   ├── historial_cliente.php   ← Auditoría del cliente
│       │   └── registro.php            ← Registro de nuevo cliente
│       ├── errors/                     ← Vistas de error personalizadas
│       │   ├── error_page.php          ← Plantilla genérica de error
│       │   └── forbidden.php           ← Vista específica de acceso denegado (aun no he implementado)
│       └── layouts/                    ← Componentes reutilizables
│           ├── header.php              ← Cabecera + sidebar + notificaciones
│           └── footer.php              ← Pie de página
│
├── routes/                             ← Definición de rutas
│   ├── .htaccess                       ← Protección del directorio
│   └── web.php                         ← Mapeo central de URLs a Controladores
│
├── setup-config/                       ← Documentación de configuración (No se usa en producción Antigravity)
│   ├── analisis-proyecto.md            ← Este archivo
│   └── ...                             ← Otros archivos de análisis/colores
│
└── storage/                            ← Almacenamiento persistente
    ├── .htaccess                       ← Protección de logs y archivos
    └── logs/                           ← Registros de errores del sistema
```

---

## Archivos y Carpetas

### /.env
- **Tipo:** Configuración (Entorno)
- **Descripción:** Variables sensibles: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_PORT`.
- **Notas:** **CRÍTICO.** No debe subirse a control de versiones. Cargado por `EnvLoader.php`.

### /.env.example
- **Tipo:** Configuración (Plantilla)
- **Descripción:** Ejemplo de archivo `.env` para nuevos desarrolladores o despliegues.
- **Uso actual:** Sí (referencia)
- **Notas:** Seguro para compartir. No contiene credenciales reales.

### /.htaccess
- **Tipo:** Configuración (Servidor)
- **Descripción:** Reglas de reescritura de Apache. Redirige todo el tráfico a `public/index.php`.
- **Uso actual:** Sí
- **Notas:** Protege carpetas sensibles (`app/`, `config/`, `.env`) de acceso directo.

### /config.php
- **Tipo:** Configuración (Bootstrapper)
- **Descripción:** Archivo maestro que carga: autoloader, `.env`, sesiones, zona horaria, seguridad HTTP (CSP, XSS), CSRF, funciones globales (`url()`, `csrf_token()`), y variables `$global_config` y `$brand_config`.
- **Uso actual:** Sí
- **Notas:** Cargado por `public/index.php` en cada petición. Es el corazón del arranque.

### /DEPLOY.md
- **Tipo:** Documentación (Despliegue)
- **Descripción:** Instrucciones detalladas para la puesta en producción y configuración del servidor.

### /README.md
- **Tipo:** Documentación
- **Descripción:** Información general del proyecto e instrucciones de instalación rápida.

---

### /app/autoload.php
- **Tipo:** Lógica (Carga de Clases)
- **Descripción:** Autoloader PSR-4 que mapea el namespace `App\` al directorio `app/`.

## /app/.htaccess
- **Tipo:** Configuración (Servidor)
- **Descripción:** Reglas de reescritura de Apache. Redirige todo el tráfico a `public/index.php`.
- **Uso actual:** Sí
- **Notas:** Protege carpetas sensibles (`app/`, `config/`, `.env`) de acceso directo.

### /app/controllers/
- **Tipo:** Lógica (Controladores MVC)
- **Descripción:** Manejan la lógica de las peticiones basándose en las rutas. Incluye gestión de usuarios, citas, lealtad y configuraciones.

### /app/helpers/
- **Tipo:** Utilidades
- **Descripción:** Incluye el `Router.php` centralizado, `Response.php` para salidas HTTP, y helpers para entorno, eventos y teléfonos.

### /app/middlewares/AuthMiddleware.php
- **Tipo:** Seguridad (Middleware)
- **Descripción:** Verifica la sesión de administrador para proteger las rutas privadas.

### /app/models/
- **Tipo:** Datos (Modelos PDO)
- **Descripción:** 6 modelos principales (`ClientModel`, `AppointmentModel`, `ConfigModel`, `StatsModel`, `NotificationModel`, `BaseModel`) que interactúan con la base de datos mediante PDO.

### /app/services/
- **Tipo:** Lógica de Negocio
- **Descripción:** Servicios con lógica compleja como `SlotService.php` (horarios) y `LoyaltyService.php` (puntos y sellos).

---

### /config/Database.php
- **Tipo:** Configuración (Infraestructura)
- **Descripción:** Singleton de conexión PDO. Lee credenciales de variables globales cargadas por `.env`.
- **Uso actual:** Sí
- **Notas:** Hereda hacia `BaseModel.php`.

### /config/brand.json
- **Tipo:** Configuración (Identidad)
- **Descripción:** Metadatos visuales y de marca del proyecto.

### /config/.htaccess
- **Tipo:** Configuración (Servidor)
- **Descripción:** Reglas de reescritura de Apache. Redirige todo el tráfico a `public/index.php`.


### /db/schema.sql
- **Tipo:** Recurso (Base de Datos)
- **Descripción:** Esquema completo y actualizado de la base de datos. Sustituye al antiguo `sys_citas.sql`.

### /docs/documentation.md
- **Tipo:** Documentación
- **Descripción:** Manual técnico con explicación de la arquitectura, flujos y componentes.
- **Uso actual:** Sí

---

### /legal/
- **Tipo:** Vista (Páginas Legales)
- **Descripción:** Términos de servicio y política de privacidad.
- **Uso actual:** Sí
- **Notas:** Accedidas directamente por URL. Enlazadas desde el formulario de registro.

---

### /public/index.php
- **Tipo:** Entrada (Front Controller)
- **Descripción:** Único punto de entrada público. Carga la configuración y ejecuta el despacho de rutas.

### /public/assets/images/
- **Tipo:** Recursos Gráficos
- **Descripción:** Contiene los logos del sistema y la carpeta `business_branding/` para personalización dinámica.

---

### /resources/views/
- **Tipo:** Vista (Templates MVC)
- **Estructura:**
  - `admin/`: Panel de gestión administrativa.
  - `client/`: Interfaz de usuario (citas, tarjeta).
  - `auth/`: Login unificado.
  - `errors/`: Páginas de error personalizadas.
  - `layouts/`: Componentes reutilizables.
  - `info.php`: Página de información pública.

---

### /routes/web.php
- **Tipo:** Configuración (Rutas)
- **Descripción:** Define el mapeo centralizado entre URLs y controladores, incluyendo rutas de API.

---

## Archivos sin uso o redundantes

| Archivo | Estado | Razón |
|---------|--------|-------|
| `public/assets/css/` | Vacío | Tailwind se carga por CDN actualmente |
| `public/assets/js/` | Vacío | JavaScript se incluye mayormente inline o vía CDN |
| `public/install.php` | Dudoso | Solo se usa en el despliegue inicial |

> **Nota:** Se han eliminado archivos raíz redundantes como `logout.php`, integrando su lógica en `AuthController.php`.

---

## Configuración relevante

| Elemento | Ubicación | Descripción |
|----------|-----------|-------------|
| Credenciales DB | `.env` | Host, base de datos, usuario y contraseña |
| Zona Horaria | `config.php` | Configurada como `America/Mexico_City` |
| Identidad | `config/brand.json` | Nombre del proyecto, versión y autor |
| Schema DB | `db/schema.sql` | Estructura de tablas actual |
| Rutas | `routes/web.php` | Mapeo central de todas las URLs del sistema |

---

## Relaciones entre archivos

```
Petición HTTP
    │
    ▼
.htaccess (raíz) ──► public/index.php
                           │
                           ├── config.php (bootstrapper)
                           │      ├── app/autoload.php
                           │      ├── .env (vía EnvLoader.php)
                           │      └── config/brand.json
                           │
                           └── routes/web.php
                                   │
                                   ▼
                            Router::dispatch()
                                   │
                     ┌─────────────┼─────────────┐
                     ▼             ▼              ▼
               Controllers     Models        Services
               (app/controllers) (app/models)  (app/services)
                     │             │              │
                     ▼             ▼              ▼
               Views (resources/views)    Database (config/Database.php)
                     │                           │
                     ▼                           ▼
               layouts/header.php          .env (credenciales)
               layouts/footer.php
```

---

## Observaciones Generales de Seguridad

1. **Protección de Directorios:** Se han implementado archivos `.htaccess` en todas las carpetas internas para denegar el acceso directo a los archivos fuente.
2. **Arquitectura MVC Pura:** No existen puntos de entrada fuera del enrutador central, lo que reduce la superficie de ataque.
3. **Manejo de Errores:** La implementación de `ErrorController` permite una experiencia de usuario profesional incluso ante fallos técnicos.

---

## Estado del Proyecto

1. **Arquitectura MVC Pura:** El proyecto está 100% migrado. No existen handlers directos fuera del Router. Todas las peticiones (vistas, formularios, AJAX) pasan por `routes/web.php`.

2. **Seguridad:**
   - Protección CSRF activa en todos los formularios POST.
   - `AuthMiddleware` protege todas las rutas administrativas.
   - Cabeceras HTTP de seguridad configuradas en `config.php`.
   - `.htaccess` bloquea acceso a carpetas sensibles.

3. **Oportunidades de mejora:**
   - **Assets locales:** Migrar Tailwind CSS a un build local (`npm run build`) para no depender del CDN en producción.
   - **Validación centralizada:** Crear un `ValidationHelper.php` para estandarizar la validación de datos de entrada.
   - **Logs:** Implementar un sistema de logging más robusto usando `storage/logs/`.
   - **install.php:** Proteger o eliminar en producción para evitar re-inicialización accidental.
   - **Document Root:** En producción, configurar Apache para que el Document Root apunte directamente a `/public`.

4. **Conclusión:** El proyecto se encuentra en un estado **limpio, profesional y organizado**, listo para producción con las consideraciones de seguridad mencionadas.

---
*Desarrollado por CodeCraftSW | Distribuido por ClickTj*
