<p align="center">
  <img src="public/images/OMEGACORPLOGO.png" alt="Logo de Omega Corp" height="90">
</p>

# Omega Corp · Sistema de Postventa

Aplicación web de gestión de solicitudes de postventa para una empresa de venta de equipos electrónicos (laptops, teléfonos, impresoras, monitores, accesorios, etc.). Los clientes registran reclamos de garantía, reparación, devolución o facturación **sin necesidad de cuenta** y consultan el estado de su caso con un código de seguimiento. El personal de postventa gestiona los casos desde un panel autenticado, con historial auditable de cada cambio de estado.

> Prueba técnica Full-Stack · Whisebas

| | |
|---|---|
| **URL desplegada** | [https://COMPLETAR](https://COMPLETAR) |
| **Panel de administración** | [https://COMPLETAR/admin/login](https://COMPLETAR/admin/login) |
| **Video explicativo** | [COMPLETAR ENLACE](https://COMPLETAR) |
| **Repositorio** | [COMPLETAR URL DE GITHUB](https://COMPLETAR) |

---

## Credenciales de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@postventa.test` | `Admin-Prueba-2026!` |
| Operador | `operador@postventa.test` | `Operador-Prueba-2026!` |

Son credenciales de **demostración**. El entorno desplegado solo contiene datos ficticios (correos `@example.com`).

---

## Stack tecnológico

- **Backend:** PHP 8.2 · Laravel (monolito con vistas del lado del servidor)
- **Base de datos:** PostgreSQL con Eloquent ORM
- **Frontend:** Blade + Tailwind CSS 4 + Vite
- **Gráficas:** Chart.js
- **Tipografías:** Space Grotesk y JetBrains Mono, instaladas con npm (autoalojadas)
- **Autenticación:** sesiones de Laravel, bcrypt
- **Pruebas:** PHPUnit (Feature tests)

---

## Instalación y ejecución local

**Requisitos:** PHP 8.2+ (con `pdo_pgsql`), Composer, Node 20+, PostgreSQL.

```bash
git clone [URL DEL REPOSITORIO]
cd [CARPETA]

composer install
npm install

cp .env.example .env        # En Windows: copy .env.example .env
php artisan key:generate
```

Cree la base de datos en PostgreSQL y complete las variables `DB_*` del `.env`:

```sql
CREATE USER solicitudes_user WITH PASSWORD 'su_clave_local';
CREATE DATABASE solicitudes_db OWNER solicitudes_user;
```

Luego:

```bash
php artisan migrate --seed                          # tablas, catálogos y usuarios de prueba
php artisan db:seed --class=DemoRequestSeeder       # (opcional) 40 solicitudes de ejemplo

npm run dev           # terminal 1 (Vite)
php artisan serve     # terminal 2 (http://127.0.0.1:8000)
```

**Pruebas automatizadas:**

```bash
php artisan test
```

Los tests usan SQLite en memoria (configurado en `phpunit.xml`), por lo que **no tocan** la base de datos de desarrollo.

> Nota: el puerto por defecto de PostgreSQL es `5432`. Si su instalación usa otro (por ejemplo `5433`), ajústelo en `DB_PORT`.

---

## Variables de entorno

El archivo `.env.example` contiene la plantilla **sin valores sensibles**. El archivo `.env` está excluido de Git mediante `.gitignore`.

| Variable | Descripción | Producción |
|---|---|---|
| `APP_NAME` | Nombre mostrado en la interfaz (`Omega Corp`) | igual |
| `APP_ENV` | Entorno | `production` |
| `APP_DEBUG` | Muestra trazas de error | **`false`** |
| `APP_KEY` | Clave de cifrado (`php artisan key:generate`) | secreta, solo en el servidor |
| `APP_URL` | URL pública de la aplicación | URL HTTPS |
| `APP_LOCALE` | Idioma de la aplicación | `es` |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Conexión a PostgreSQL | datos del proveedor |
| `SESSION_DRIVER` | Almacén de sesiones | `database` |
| `SESSION_LIFETIME` | Expiración por inactividad (minutos) | `60` |
| `SESSION_HTTP_ONLY` | Cookie inaccesible desde JavaScript | `true` |
| `SESSION_SAME_SITE` | Defensa adicional contra CSRF | `lax` |
| `SESSION_SECURE_COOKIE` | Cookie solo por HTTPS | **`true`** |
| `LOG_LEVEL` | Nivel de registro | `warning` |

---

## Funcionalidades

### Zona pública (sin autenticación)

- **Registro de solicitudes** con datos del solicitante, identificación, categoría y tipo de producto (catálogos), marca/modelo, serie, factura, fecha de compra y descripción.
- **Código de seguimiento único y no secuencial** con formato `POS-AAAA-XXXXXXXX`, presentado al confirmar el registro.
- **Consulta de estado** por código **e** identificación, con el historial de cambios.
- Enlace discreto de **acceso para el personal** en la navegación.

### Panel de administración (autenticado)

- **Login** con sesión segura y límite de intentos.
- **Bandeja** con paginación, búsqueda (código, nombre o identificación) y filtros por estado y categoría, todo resuelto **en el servidor**.
- **Detalle** de la solicitud con transición de estado (Recibida, En proceso, Resuelta, Rechazada) y observaciones.
- **Historial auditable:** cada transición conserva autor, fecha, estado de origen y de destino.
- **Tablero de indicadores:** total por estado, por categoría, volumen mensual (últimos 6 meses) y tres gráficas.
- **Roles:** el administrador accede a todo, incluido el tablero; el operador gestiona la bandeja y los estados.
- <!-- QUITAR esta línea si no implementó la gestión de usuarios --> **Gestión de operadores:** el administrador crea usuarios operadores; el rol lo fija el servidor.

### Diseño

Interfaz oscura de estilo futurista, responsiva, con la marca de Omega Corp. Las fuentes y estilos se sirven desde el propio dominio para cumplir la política CSP estricta.

---

## Modelo de datos

```
users                       categories            product_types
  id                          id                    id
  name                        name (único)          name (único)
  email (único)
  password (bcrypt)
  role (admin | operator)

service_requests
  id
  tracking_code (único)
  requester_name, requester_email, requester_phone
  identification (índice)
  category_id      → categories.id      (restrictOnDelete)
  product_type_id  → product_types.id   (restrictOnDelete)
  product_brand_model, serial_number, invoice_number, purchase_date
  description
  status (índice)
  timestamps

request_status_histories
  id
  service_request_id → service_requests.id (restrictOnDelete)
  from_status (nullable en el registro inicial)
  to_status
  user_id            → users.id            (nullOnDelete)
  note
  created_at          (sin updated_at: solo inserción)
```

- **Integridad referencial** con llaves foráneas. `restrictOnDelete` impide borrar categorías, tipos o solicitudes con datos asociados.
- El **historial nunca se edita ni se borra**: solo se inserta, lo que lo hace auditable.
- Si se elimina un usuario, el historial se conserva (`nullOnDelete`).
- Índices en `identification`, `status`, `created_at` y en `(service_request_id, created_at)` para búsquedas, filtros y ordenación.

---

## Decisiones técnicas

- **Monolito Laravel con Blade.** Menos piezas móviles y menor superficie de ataque; CSRF y escape XSS vienen activados por defecto. Para este alcance no se justifica una API desacoplada.
- **`ServiceRequest` en lugar de `Request`** como nombre de modelo, para evitar el conflicto con la clase HTTP `Request` de Laravel.
- **Separación de responsabilidades:** controladores delgados, validación en *Form Requests* y lógica de negocio en `ServiceRequestService`.
- **Transacciones:** el alta crea la solicitud y su primer historial de forma atómica; el cambio de estado usa `lockForUpdate()` para evitar condiciones de carrera entre dos operadores.
- **Enums de PHP** para estados y roles; las transiciones válidas viven en `RequestStatus`.
- **Agregaciones en la base de datos** (`COUNT`, `GROUP BY`) para el tablero, sin cargar registros en memoria.
- **Fuentes y gráficas autoalojadas** (npm + Vite), sin CDN ni Google Fonts, para poder aplicar `script-src 'self'` y `style-src 'self'`.
- **Datos de las gráficas en atributos `data-*`**, sin scripts en línea.

### Supuestos documentados

- La "referencia o ubicación" del enunciado se resuelve con el **número de factura** de compra.
- **Resuelta** y **Rechazada** son estados finales. Transiciones permitidas: Recibida → En proceso / Rechazada; En proceso → Resuelta / Rechazada.
- Al **rechazar**, la observación es obligatoria.
- La consulta pública exige **código e identificación**, y solo muestra estado, categoría, producto, fecha e historial (sin datos personales ni observaciones internas).
- Dominio elegido: **postventa de una empresa de venta de equipos electrónicos**.
- Las consultas de búsqueda usan `ILIKE` y el tablero `to_char`, propios de PostgreSQL (en MySQL serían `LIKE` y `DATE_FORMAT`).

- **Deduplicación de solicitudes**: para prevenir duplicados accidentales por
  doble envío, refresco o retroceso del navegador, el sistema detecta como
  duplicada una solicitud si coincide en identificación, número de factura y
  descripción con otra creada en los últimos 5 minutos. En ese caso devuelve
  el código de seguimiento de la solicitud existente sin crear una nueva.

- **Misma factura, distintas solicitudes**: se permite registrar varias
  solicitudes sobre el mismo número de factura (por ejemplo, garantía y
  devolución del mismo producto), porque representan casos de negocio
  distintos. Solo se considera duplicado cuando todos los campos clave
  coinciden y la creación es reciente.

---

## Seguridad (OWASP Top 10)

| Amenaza | Mitigación | Ubicación |
|---|---|---|
| **Inyección SQL** | Solo Eloquent y query builder con parámetros. Los comodines de `LIKE` se escapan. El único SQL crudo (tablero) es texto fijo, sin entrada del usuario | `ServiceRequestController`, `DashboardController` |
| **XSS** | Escape con `{{ }}` en todas las vistas, sin `{!! !!}`. Datos de gráficas vía `data-*`. CSP sin scripts en línea | `resources/views`, `SecurityHeaders` |
| **CSRF** | `@csrf` en todos los formularios; cierre de sesión por POST | Vistas y rutas |
| **Control de acceso / IDOR** | Grupo `auth` en todo `/admin`; Gates `view-dashboard` y `manage-users` aplicados en servidor (no solo ocultando enlaces). La consulta pública usa código no secuencial **más** identificación, con mensaje de error genérico | `routes/web.php`, `AppServiceProvider` |
| **Gestión de credenciales** | bcrypt (cast `hashed`). `role` fuera de `$fillable`; el servidor lo asigna | `User`, seeders |
| **Sesión** | Regeneración de ID al iniciar sesión, invalidación y nuevo token CSRF al salir, cookie `HttpOnly` + `SameSite=Lax` + `Secure` en producción, expiración de 60 min | `LoginController`, `.env` |
| **Fuerza bruta** | Rate limiting: login (por correo+IP y por IP), alta de solicitudes y consulta pública | `AppServiceProvider` |
| **Mass assignment** | `$fillable` como lista blanca; `status` y `tracking_code` los asigna el servidor | Modelos |
| **Validación** | Form Requests en servidor para toda entrada (formato, longitud, `exists`, enums). La validación de cliente es complementaria | `app/Http/Requests` |
| **Gestión de secretos** | `.env` en `.gitignore`; `.env.example` sin valores reales | `.gitignore` |
| **Exposición de información** | `APP_DEBUG=false` en producción; cabeceras `Content-Security-Policy`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS y `Cache-Control: no-store` en el panel; CORS restringido al propio dominio | `SecurityHeaders`, `config/cors.php` |
| **Auditoría** | Historial de solo inserción; el autor se toma de la sesión, nunca del formulario | `ServiceRequestService` |

---

## Pruebas automatizadas

Cubren los endpoints críticos de autenticación y gestión:

- Alta pública: código con formato válido, historial inicial, descarte de `status` y `tracking_code` enviados por el cliente, rechazo de categoría inexistente y fecha futura.
- Consulta pública: exige código e identificación, mensaje genérico y sin exposición de datos personales.
- Escape de HTML en vistas de administración.
- Login correcto e incorrecto, hash bcrypt y bloqueo por demasiados intentos (429).
- Rutas administrativas sin sesión redirigen al login.
- Cambio de estado con historial y autor, transición inválida, observación obligatoria al rechazar y estado inválido.
- Control de acceso por rol (el operador recibe 403 en el tablero).

La búsqueda de la bandeja (`ILIKE`) y el tablero (`to_char`) usan funciones de PostgreSQL y se verificaron **manualmente**, ya que los tests corren sobre SQLite.

---

## Despliegue

- **Aplicación:** [COMPLETAR: Render / Railway / Fly.io]
- **Base de datos:** [COMPLETAR: Neon / Railway] (PostgreSQL administrado)
- En producción se ejecuta `npm run build` (no `npm run dev`) y `php artisan migrate --force`.
- Se configuran `APP_ENV=production`, `APP_DEBUG=false` y `SESSION_SECURE_COOKIE=true`; el proxy se declara de confianza (`trustProxies`) para que Laravel reconozca HTTPS.
- Datos de demostración: `php artisan db:seed --class=DemoRequestSeeder` (se ejecuta una sola vez).

---

## Mejoras previstas

- Exportación de la bandeja y de reportes a Excel/PDF.
- Notificaciones por correo al cliente cuando cambie el estado.
- Asignación de casos por agente, con *Policies* por recurso.
- Autenticación de dos factores para administradores.
- Edición, desactivación y restablecimiento de contraseña de usuarios del personal.
- Tests de búsqueda y tablero sobre PostgreSQL en integración continua.
- Registro de auditoría de eventos de seguridad (intentos de login fallidos).

## No implementado

- [COMPLETAR con honestidad lo que no alcanzó a terminar.]

---

<sub>Omega Corp · Prueba técnica Full-Stack · Diciembre de 2026</sub>