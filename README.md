# Taller Laravel: Integración de API para el proyecto ADSO

Proyecto Laravel (base `laravel/laravel` v12) adaptado para el taller de integración de APIs. Incluye:

- **Reto 1:** consumo de una API pública (API Colombia - departamentos) desde un Service, con configuración por `.env`, timeout, manejo de errores y vista Blade con mensaje amigable ante fallos.
- **Reto 2:** API REST propia versionada (`/api/v1`) sobre la entidad principal del proyecto (`User`), con CRUD, validación, API Resource, paginación y filtros.
- **Reto 3:** autenticación por tokens con Laravel Sanctum (login, logout, protección de rutas).

> **Entidad principal expuesta:** `User` (`users`). Se eligió porque es la entidad real y existente en la base de datos/migraciones del proyecto base (no se inventaron tablas ni campos). La API no expone `password` ni `remember_token`.

## Requisitos

- PHP `^8.2` (probado con PHP 8.2.12)
- Composer
- Extensiones PHP habituales de Laravel (pdo_sqlite, mbstring, openssl, etc.)
- SQLite (por defecto) o MySQL/PostgreSQL si se configura

## Instalación

```bash
composer install
cp .env.example .env   # En Windows: copy .env.example .env
php artisan key:generate
```

Si usas SQLite (configuración por defecto):

```bash
# crear el archivo si no existe
# Linux/macOS: touch database/database.sqlite
# Windows (PowerShell): New-Item -ItemType File -Force database/database.sqlite
```

Luego ejecuta las migraciones (ver nota importante abajo):

```bash
php artisan migrate
```

## Configuración del archivo `.env`

Variables relevantes (no incluir secretos reales):

```env
APP_NAME=Laravel
APP_ENV=local
APP_URL=http://localhost

# Base de datos (por defecto SQLite)
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=

# API externa (Reto 1) - URL configurable, NO hardcodeada en controladores
COLOMBIA_API_BASE_URL=https://api-colombia.com/api/v1
```

La URL de la API externa se lee en `config/services.php` (`services.colombia.base_url`) y la consume `App\Services\ColombiaApiService`.

## Base de datos

- Conexión por defecto: `sqlite` (`database/database.sqlite`).
- Migraciones existentes del proyecto: `users`, `cache`, `jobs`.
- Migración de Sanctum (publicada): `create_personal_access_tokens_table`.

**IMPORTANTE (no destructivo):** no ejecutar `migrate:fresh` ni `db:wipe`. Usar solo `php artisan migrate` tras revisar el impacto. La migración de Sanctum crea la tabla `personal_access_tokens` (no modifica tablas existentes).

## Sanctum

- Paquete: `laravel/sanctum` (instalado en `composer.json`).
- Migración publicada en `database/migrations/2026_12_10_182336_create_personal_access_tokens_table.php`.
- `App\Models\User` usa el trait `HasApiTokens`.
- Autenticación por token Bearer para las rutas protegidas (`auth:sanctum`).

Para emitir un token: `POST /api/v1/login` con email y password válidos. El token se revoca con `POST /api/v1/logout` (revoca el token actual).

## Ejecutar el proyecto

```bash
php artisan serve
```

- App: `http://127.0.0.1:8000`
- Vista consumo API externa (Reto 1): `http://127.0.0.1:8000/colombia/departamentos`

## Endpoints de la API

Base versionada: `/api/v1` (también existe `/api/estado` sin versión como alias del reto básico). Todas las rutas API tienen `throttle:60,1`.

| Método | Ruta | Descripción | Protegida |
|---|---|---|---|
| GET | `/api/estado` | Estado de la API (ok + fecha) | No |
| GET | `/api/v1/estado` | Estado de la API (ok + fecha) | No |
| POST | `/api/v1/login` | Login, devuelve token Sanctum | No |
| POST | `/api/v1/logout` | Cierra sesión (revoca token actual) | Sí (`auth:sanctum`) |
| GET | `/api/v1/me` | Usuario autenticado | Sí (`auth:sanctum`) |
| GET | `/api/v1/users` | Listar usuarios (paginado, filtros) | Sí (`auth:sanctum`) |
| POST | `/api/v1/users` | Crear usuario | Sí (`auth:sanctum`) |
| GET | `/api/v1/users/{id}` | Consultar usuario por ID | Sí (`auth:sanctum`) |
| PUT/PATCH | `/api/v1/users/{id}` | Actualizar usuario | Sí (`auth:sanctum`) |
| DELETE | `/api/v1/users/{id}` | Eliminar usuario | Sí (`auth:sanctum`) |

### Códigos HTTP usados

- `200` consulta/actualización/eliminación correcta.
- `201` recurso creado.
- `401` credenciales inválidas / no autenticado.
- `404` recurso inexistente (manejo por defecto de Laravel al usar route model binding).
- `422` validación incorrecta.
- `500` error interno (manejo por defecto de Laravel; las llamadas externas se controlan en el Service).

### Filtros y paginación (GET /api/v1/users)

- `per_page` (1-100, por defecto 10)
- `name` (búsqueda parcial, `like`)
- `email` (búsqueda parcial, `like`)

Ejemplo: `/api/v1/users?per_page=10&name=juan&email=@example.com`

### Ejemplos de peticiones

**Login**
```http
POST /api/v1/login
Content-Type: application/json
Accept: application/json

{
  "email": "test@example.com",
  "password": "password",
  "device_name": "postman"
}
```

**Listar (con token)**
```http
GET /api/v1/users?per_page=10
Accept: application/json
Authorization: Bearer {TOKEN}
```

**Crear (con token)**
```http
POST /api/v1/users
Content-Type: application/json
Accept: application/json
Authorization: Bearer {TOKEN}

{
  "name": "Nuevo Usuario",
  "email": "nuevo@example.com",
  "password": "password123"
}
```

**Actualizar (con token)**
```http
PUT /api/v1/users/1
Content-Type: application/json
Accept: application/json
Authorization: Bearer {TOKEN}

{
  "name": "Nombre Actualizado"
}
```

**Eliminar (con token)**
```http
DELETE /api/v1/users/1
Accept: application/json
Authorization: Bearer {TOKEN}
```

**Ejemplo inválido (espera 422)**
```http
POST /api/v1/users
Content-Type: application/json
Accept: application/json
Authorization: Bearer {TOKEN}

{
  "name": "",
  "email": "no-es-correo",
  "password": "123"
}
```

## Colección Postman

Se incluye `postman/Clase4_ADSO_Taller_API.postman_collection.json` con variables `base_url`, `token` y `user_id`. Contiene: Login, Listar, Consultar por ID, Crear, Actualizar, Eliminar, petición inválida (422), Estado, Me y Logout. No incluye tokens reales ni respuestas inventadas.

## Reto 1 - API externa (detalle técnico)

- URL en `.env`: `COLOMBIA_API_BASE_URL`
- Config: `config/services.php` -> `services.colombia.base_url`
- Service: `app/Services/ColombiaApiService.php` (usa `Http::timeout(10)`, `acceptJson()`, `failed()`, try/catch, `report()`, y caché 10 min con `Cache::remember`)
- Controlador: `app/Http/Controllers/ColombiaController.php`
- Vista: `resources/views/colombia/departments.blade.php` (muestra mensaje amigable si falla)
- Ruta web: `GET /colombia/departamentos`

## Pruebas

Se preparó una prueba Feature (`tests/Feature/EstadoApiTest.php`) que verifica `GET /api/v1/estado` responde 200 y estructura JSON `{ok, fecha}`. Las pruebas funcionales completas deben ejecutarse manualmente (ver informe de entrega).

## Notas

- No se exponen campos sensibles (`password`, `remember_token`).
- No se usa asignación masiva insegura (`$request->all()`); se usa `$request->validated()`.
- La autenticación web existente no se modificó.

## Licencia

Proyecto base bajo licencia MIT (Laravel).

## Entidad Chocolate (segunda entidad independiente)

Entidad independiente para gestionar chocolates del proyecto ADSO. No modifica la entidad `User` ni la autenticación existente.

### Campos

| Campo | Tipo | Notas |
|---|---|---|
| `id` | bigint (PK) | Auto incremental |
| `nombre` | string(255) | Obligatorio |
| `descripcion` | text | Nullable |
| `tipo` | string(20) | `negro`, `blanco` o `con_leche` |
| `precio` | decimal(10,2) | Obligatorio, > 0 |
| `porcentaje_cacao` | unsigned tinyint | Nullable (0-100) |
| `cantidad_disponible` | unsigned int | Entero >= 0 |
| `imagen` | string(255) | Nullable. Ruta de imagen futura (ej. `chocolates/negro.jpg`) |
| `disponible` | boolean | Obligatorio |
| `created_at` / `updated_at` | timestamps | Automáticos |

**Imágenes:** no se incluyen imágenes reales. Cuando `imagen` es `null`, la API devuelve en el campo `imagen` el texto `[FaltaImagen]` como marcador visual (no se guarda ese texto como ruta en la BD). La ubicación recomendada para colocar imágenes reales más adelante es: `public/images/chocolates/` (crear la carpeta) y guardar en BD la ruta relativa, por ejemplo `images/chocolates/chocolate-negro.jpg`. También puede usarse `storage/app/public/chocolates/` si se configura el enlace `php artisan storage:link`.

### Endpoints Chocolates (protegidos con `auth:sanctum`)

| Método | Ruta | Descripción | Protegida |
|---|---|---|---|
| GET | `/api/v1/chocolates` | Listar chocolates (paginado, filtros) | Sí |
| POST | `/api/v1/chocolates` | Crear chocolate | Sí |
| GET | `/api/v1/chocolates/{chocolate}` | Consultar chocolate por ID | Sí |
| PUT/PATCH | `/api/v1/chocolates/{chocolate}` | Actualizar chocolate | Sí |
| DELETE | `/api/v1/chocolates/{chocolate}` | Eliminar chocolate | Sí |

### Filtros (GET /api/v1/chocolates)

- `per_page` (1-100, por defecto 10)
- `nombre` (búsqueda parcial por nombre)
- `buscar` (alias de búsqueda parcial por nombre)
- `tipo` (`negro`, `blanco`, `con_leche`)
- `precio_max` (precio <= valor)
- `disponible` (`1`/`0`, `true`/`false`)

Ejemplos:

```
GET /api/v1/chocolates?tipo=negro
GET /api/v1/chocolates?tipo=blanco
GET /api/v1/chocolates?buscar=chocolate
GET /api/v1/chocolates?precio_max=20000
GET /api/v1/chocolates?disponible=1
```

### Ejemplos de solicitudes (Chocolates)

**Crear chocolate**
```http
POST /api/v1/chocolates
Content-Type: application/json
Accept: application/json
Authorization: Bearer {TOKEN}

{
  "nombre": "Chocolate artesanal",
  "descripcion": "Chocolate de prueba",
  "tipo": "negro",
  "precio": 15000,
  "porcentaje_cacao": 75,
  "cantidad_disponible": 20,
  "imagen": null,
  "disponible": true
}
```

**Actualizar chocolate**
```http
PUT /api/v1/chocolates/1
Content-Type: application/json
Accept: application/json
Authorization: Bearer {TOKEN}

{
  "nombre": "Chocolate negro premium",
  "precio": 13500
}
```

**Ejemplo inválido (espera 422)**
```http
POST /api/v1/chocolates
Content-Type: application/json
Accept: application/json
Authorization: Bearer {TOKEN}

{
  "nombre": "",
  "tipo": "verde",
  "precio": -1,
  "porcentaje_cacao": 200,
  "cantidad_disponible": -5,
  "disponible": "nope"
}
```

### Datos iniciales (Chocolates)

Se incluye `database/seeders/ChocolateSeeder.php` con 3 registros: Chocolate negro, Chocolate blanco y Chocolate con leche (imagen `null` = `[FaltaImagen]` en la presentación). 

- El seeder es seguro para re-ejecutar (`updateOrCreate` por `nombre`, no duplica).
- **No ejecutar `db:seed` general.** Ejecutar solo este seeder cuando se desee:
  ```bash
  php artisan db:seed --class=ChocolateSeeder
  ```

### Colección Postman (Chocolates)

Se incluye `postman/Clase4_ADSO_Chocolates.postman_collection.json` con: listar, consultar, crear, actualizar, eliminar, caso 422 y filtros (tipo, buscar, precio_max, disponible). Usa las mismas variables (`base_url`, `token`, `chocolate_id`).
#   C l a s e 4 - D i s t r i b u i d o r a S i m o n  
 