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
├── logout.php                          ← Script de cierre de sesión
├── README.md                           ← Documentación general del proyecto
│
├── app/                                ← Núcleo MVC
│   ├── autoload.php                    ← Carga automática de clases (PSR-4)
│   ├── controllers/                    ← Controladores
│   │   ├── AgendarController.php       ← Agendamiento público de citas
│   │   ├── AppointmentController.php   ← Motor de citas (book, confirm, cancel, complete)
│   │   ├── AuthController.php          ← Autenticación de admin
│   │   ├── CanjesController.php        ← Historial de recompensas
│   │   ├── CitasController.php         ← Gestión de citas + acciones API
│   │   ├── ClientesController.php      ← Gestión de clientes + acciones API
│   │   ├── ConfiguracionController.php ← Configuración del negocio + acciones API
│   │   ├── DashboardController.php     ← Panel principal + API notificaciones
│   │   ├── HistorialClienteController.php ← Auditoría por cliente
│   │   ├── IndexController.php         ← Landing pública
│   │   ├── InformacionController.php   ← Info del sistema
│   │   ├── LealtadController.php       ← Programa de lealtad
│   │   ├── LoginAdminController.php    ← Login administrativo
│   │   ├── LoginClienteController.php  ← Login de cliente (tarjeta digital)
│   │   ├── MiTarjetaController.php     ← Tarjeta digital del cliente
│   │   └── RegistroController.php      ← Registro de nuevos clientes
│   ├── helpers/                        ← Utilidades
│   │   ├── EnvLoader.php               ← Carga variables .env
│   │   ├── EventHelper.php             ← Estilos de notificaciones por tipo
│   │   ├── PhoneHelper.php             ← Normalización de teléfonos
│   │   ├── Response.php                ← Respuestas HTTP (redirect, json)
│   │   └── Router.php                  ← Enrutador MVC centralizado
│   ├── middlewares/                     ← Middleware de seguridad
│   │   └── AuthMiddleware.php          ← Protección de rutas admin
│   ├── models/                         ← Modelos de datos (PDO)
│   │   ├── AppointmentModel.php        ← CRUD de citas
│   │   ├── BaseModel.php               ← Conexión base (herencia)
│   │   ├── ClientModel.php             ← CRUD de clientes y lealtad
│   │   ├── ConfigModel.php             ← CRUD de configuración del negocio
│   │   ├── NotificationModel.php       ← Gestión de notificaciones
│   │   └── StatsModel.php              ← Métricas y estadísticas
│   └── services/                       ← Servicios de lógica de negocio
│       ├── LoyaltyService.php          ← Cálculo de puntos y sellos
│       ├── SlotService.php             ← Disponibilidad de horarios
│       └── SlotService.php             ← Disponibilidad de horarios
│
├── config/                             ← Configuración de infraestructura
│   └── Database.php                    ← Singleton de conexión PDO
│
├── db/                                 ← Scripts de base de datos
│   └── sys_citas.sql                   ← Schema completo (tablas, índices)
│
├── docs/                               ← Documentación técnica
│   └── documentation.md                ← Manual técnico del sistema
│
├── legal/                              ← Páginas legales
│   ├── privacidad.php                  ← Política de privacidad
│   └── terminos.php                    ← Términos y condiciones
│
├── public/                             ← Directorio público (Document Root ideal)
│   ├── .htaccess                       ← Reescritura hacia index.php
│   ├── index.php                       ← Punto de entrada MVC principal
│   ├── install.php                     ← Asistente de instalación
│   └── assets/                         ← Recursos estáticos
│       ├── css/                        ← (vacío - Tailwind vía CDN)
│       ├── js/                         ← (vacío - JS inline en vistas)
│       └── images/                     ← (vacío - imágenes externas)
│
├── resources/                          ← Recursos de la aplicación
│   └── views/                          ← Plantillas de interfaz
│       ├── index.php                   ← Landing page pública
│       ├── admin/                      ← Panel de administración
│       │   ├── dashboard.php           ← Panel principal con métricas
│       │   ├── citas.php               ← Gestión de agenda de citas
│       │   ├── clientes.php            ← Directorio de clientes
│       │   ├── configuracion.php       ← Ajustes del negocio
│       │   ├── lealtad.php             ← Programa de lealtad
│       │   ├── canjes.php              ← Historial de recompensas
│       │   └── informacion.php         ← Información del sistema
│       ├── client/                     ← Vistas del cliente
│       │   ├── agendar.php             ← Agendamiento de cita
│       │   ├── mi_tarjeta.php          ← Tarjeta digital QR
│       │   ├── historial_cliente.php   ← Auditoría del cliente
│       │   └── registro.php            ← Registro de nuevo cliente
│       ├── auth/                       ← Autenticación
│       │   ├── login_admin.php         ← Login de administrador
│       │   └── login_cliente.php       ← Login de cliente
│       └── layouts/                    ← Componentes reutilizables
│           ├── header.php              ← Cabecera + sidebar + notificaciones
│           └── footer.php              ← Pie de página
│
├── routes/                             ← Definición de rutas
│   └── web.php                         ← Mapeo URL → Controlador
│
├── setup-config/                       ← Configuración de despliegue
│   ├── brand.json                      ← Identidad visual del proyecto
│   └── analisis-proyecto.md            ← Este archivo
│
├── storage/                            ← Almacenamiento del servidor
│   └── logs/                           ← Logs del sistema
```

---

## Archivos y Carpetas

### /.env
- **Tipo:** Configuración (Entorno)
- **Descripción:** Variables sensibles: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_PORT`.
- **Uso actual:** Sí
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

### /logout.php
- **Tipo:** Lógica (Autenticación)
- **Descripción:** Destruye la sesión del administrador y redirige al login.
- **Uso actual:** Sí
- **Notas:** Accesible desde el sidebar del panel admin.

### /README.md
- **Tipo:** Documentación
- **Descripción:** Información general del proyecto, requisitos e instrucciones de instalación.
- **Uso actual:** Sí

---

### /app/autoload.php
- **Tipo:** Lógica (Carga de Clases)
- **Descripción:** Autoloader PSR-4 que mapea el namespace `App\` al directorio `app/`.
- **Uso actual:** Sí
- **Notas:** Cargado en `config.php`. Permite usar `use App\Models\ClientModel;` etc.

### /app/controllers/
- **Tipo:** Lógica (Controladores MVC)
- **Descripción:** 16 controladores que manejan todas las peticiones del sistema.
- **Uso actual:** Sí
- **Notas:**
  - `AppointmentController.php`: Motor interno de citas (no tiene ruta directa, es invocado por otros controladores).
  - `CitasController.php`, `ClientesController.php`, `ConfiguracionController.php`: Incluyen métodos `handleAction()` y `getSlots()`/`getInfo()` que reemplazan los antiguos directorios `/actions/` y `/api/`.
  - `DashboardController.php`: Incluye `markNotificationsRead()` como API.

### /app/helpers/
- **Tipo:** Utilidades
- **Descripción:** Funciones auxiliares reutilizables.
- **Uso actual:** Sí
- **Notas:**
  - `Router.php`: Enrutador que procesa GET/POST y despacha al controlador correcto.
  - `Response.php`: Genera redirecciones y respuestas JSON.
  - `EnvLoader.php`: Parsea el archivo `.env`.
  - `EventHelper.php`: Estilos e iconos para notificaciones.
  - `PhoneHelper.php`: Normalización de números telefónicos.

### /app/middlewares/AuthMiddleware.php
- **Tipo:** Seguridad (Middleware)
- **Descripción:** Verifica que el usuario tenga sesión activa de administrador. Si no, redirige a `/login_admin`.
- **Uso actual:** Sí
- **Notas:** Invocado en todos los controladores del área admin.

### /app/models/
- **Tipo:** Datos (Modelos PDO)
- **Descripción:** 6 modelos que interactúan con la base de datos.
- **Uso actual:** Sí
- **Notas:**
  - `BaseModel.php`: Clase base con conexión PDO singleton.
  - `ClientModel.php`: El más extenso (12KB). CRUD de clientes, búsqueda, lealtad, premios.
  - `AppointmentModel.php`: Listas de citas, servicios, colaboradores.
  - `ConfigModel.php`: CRUD de servicios, staff, especialidades, premios.
  - `NotificationModel.php`: Conteo y marcado de notificaciones.
  - `StatsModel.php`: Métricas para dashboard y reportes.

### /app/services/
- **Tipo:** Lógica de Negocio
- **Descripción:** Servicios con reglas de negocio complejas.
- **Uso actual:** Sí
- **Notas:**
  - `SlotService.php`: Calcula horarios disponibles basándose en la configuración del negocio.
  - `LoyaltyService.php`: Calcula puntos y sellos a otorgar por visita.

---

### /config/Database.php
- **Tipo:** Configuración (Infraestructura)
- **Descripción:** Singleton de conexión PDO. Lee credenciales de variables globales cargadas por `.env`.
- **Uso actual:** Sí
- **Notas:** Hereda hacia `BaseModel.php`.

### /db/sys_citas.sql
- **Tipo:** Recurso (Base de Datos)
- **Descripción:** Schema SQL completo con todas las tablas: `clientes`, `citas`, `servicios`, `colaboradores`, `premios`, `canjes`, `notificaciones`, `admins`, `configuracion`, `especialidades`.
- **Uso actual:** Sí
- **Notas:** Necesario para despliegue inicial o restauración.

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
- **Descripción:** Punto de entrada único. Carga `config.php` y ejecuta `Router::dispatch()` con las rutas de `web.php`.
- **Uso actual:** Sí
- **Notas:** Todo el tráfico HTTP pasa por aquí gracias al `.htaccess`.

### /public/install.php
- **Tipo:** Utilidad (Instalador)
- **Descripción:** Asistente de instalación que crea las tablas, el admin inicial y la configuración base.
- **Uso actual:** Dudoso
- **Notas:** Solo se usa una vez al desplegar. En producción debería eliminarse o protegerse.

### /public/assets/
- **Tipo:** Recurso (Estáticos)
- **Descripción:** Carpetas para CSS, JS e imágenes personalizadas.
- **Uso actual:** No (vacías)
- **Notas:** Actualmente el proyecto usa Tailwind CSS vía CDN y JS inline. Estas carpetas están preparadas para cuando se migre a assets locales.

---

### /resources/views/
- **Tipo:** Vista (Templates MVC)
- **Descripción:** Todas las plantillas PHP organizadas por rol.
- **Uso actual:** Sí
- **Notas:** Organizadas en 4 subdirectorios: `admin/`, `client/`, `auth/`, `layouts/`. La página `index.php` (landing pública) permanece en la raíz de views.

### /routes/web.php
- **Tipo:** Configuración (Rutas)
- **Descripción:** Define el mapeo entre URLs y métodos de controladores. Incluye rutas de vistas y rutas de API internas.
- **Uso actual:** Sí
- **Notas:** Rutas API migradas: `/api/citas/actions`, `/api/clientes/actions`, `/api/configuracion/actions`, `/api/slots`, `/api/client-info`, `/api/notifications/read`.

### /setup-config/brand.json
- **Tipo:** Configuración (Identidad)
- **Descripción:** Metadatos del proyecto: nombre, versión, autor, stack técnico.
- **Uso actual:** Sí
- **Notas:** Leído en `config.php` como `$brand_config`.

### /storage/logs/
- **Tipo:** Recurso (Almacenamiento)
- **Descripción:** Directorio para logs del servidor.
- **Uso actual:** Sí
- **Notas:** Requiere permisos de escritura (`chmod 775` en Linux).

---

## Archivos sin uso o redundantes

| Archivo | Estado | Razón |
|---------|--------|-------|
| `public/assets/css/` | Vacío | Tailwind se carga por CDN |
| `public/assets/js/` | Vacío | JavaScript se incluye inline en vistas |
| `public/assets/images/` | Vacío | Imágenes se usan desde URLs externas |
| `public/install.php` | Dudoso | Solo se usa una vez. Debería eliminarse en producción |

> **Nota:** Tras la limpieza de sesiones anteriores, los directorios `/actions/`, `/api/`, `/scratch/`, y archivos como `transform.php` y `sys_citas copy.sql` ya fueron eliminados.

---

## Configuración relevante

| Elemento | Ubicación | Descripción |
|----------|-----------|-------------|
| Credenciales DB | `.env` | `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` |
| Zona Horaria | `config.php` | `America/Mexico_City` |
| Seguridad HTTP | `config.php` | CSP, X-Content-Type, X-Frame-Options, XSS Protection |
| CSRF | `config.php` | Token generado por sesión, verificado en formularios POST |
| Sesiones | `config.php` | `session_start()` con nombre personalizado `orbloop_session` |
| Reescritura | `.htaccess` (raíz + public) | Todo el tráfico → `public/index.php` |
| Rutas MVC | `routes/web.php` | 20+ rutas GET/POST mapeadas a controladores |
| Identidad | `setup-config/brand.json` | Nombre: Orbloop, versión, autor, stack |
| Schema DB | `db/sys_citas.sql` | 10 tablas: clientes, citas, servicios, etc. |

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
                          │      └── setup-config/brand.json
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

## Observaciones generales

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

4. **Estado del proyecto:** Limpio, organizado y listo para producción con las consideraciones de seguridad mencionadas.
