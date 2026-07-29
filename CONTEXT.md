# CONTEXT.md — Libro de Actas de Guardia

> Documento de contexto para asistentes de IA (GitHub Copilot / Claude Code). Contiene el estado actual del proyecto, decisiones de arquitectura, reglas de negocio y errores ya resueltos. Leer completo antes de sugerir o generar código.

---

## 1. Descripción general

**Nombre del proyecto:** Libro de Actas de Guardia

**Objetivo:** Ejercicio técnico para una postulación laboral. Simula un libro de actas físico de una guardia: usuarios registran eventos/novedades ocurridos durante su turno, quedando un historial cronológico consultable.

**Funcionalidad principal:**
1. Login básico (email + password).
2. ABM completo de usuarios.
3. Registro y visualización de eventos (el "libro de actas") — **sin edición ni eliminación de eventos**.
4. (Pendiente) Funcionalidades adicionales sobre el listado de eventos del lado del cliente: ordenar, filtrar y exportar a Excel.

---

## 2. Stack tecnológico

| Componente | Versión / Detalle |
|---|---|
| Framework | **Laravel 5.2** |
| Lenguaje | **PHP 7.2.19** |
| Entorno local | **XAMPP 7.2.19-0-VC15** (Windows) |
| Base de datos | **MySQL** |
| Build tool de assets | Laravel 5.2 trae **Laravel Elixir** (Gulp), no Laravel Mix (eso es 5.4+). Para evitar complejidad de build, **se usa Bootstrap/Tabler vía CDN**, sin proceso de compilación local. |
| Frontend (Fase 2, completada) | **Bootstrap** — librería elegida: **Tabler** (vía CDN, sin build) |
| JS adicional (Fase 3, pendiente) | JavaScript puro o DataTables.js para ordenar/filtrar client-side; **SheetJS (xlsx.js)** para exportar a Excel (solo Excel, no CSV ni PDF) |

### ⚠️ Advertencia crítica de compatibilidad

Laravel 5.2 es de 2016. **No sugerir features de versiones posteriores.** Lista de incompatibilidades **ya detectadas y corregidas** en este proyecto (para no repetir el error):

| Feature usada por error | Versión real donde existe | Síntoma | Corrección aplicada |
|---|---|---|---|
| `@auth` / `@endauth` (Blade) | Laravel 5.3+ | El bloque se ejecuta siempre, incluso sin sesión → error "Trying to get property 'name' of non-object" | Usar `@if (Auth::check())` / `@endif` |
| Regla de validación `nullable` | Laravel 5.3+ | `BadMethodCallException: Method [validateNullable] does not exist` | Para campos opcionales con `in:`, usar `in:,valor1,valor2` (opción vacía incluida). Para campos opcionales sin `in`, simplemente omitir `nullable` (si no es `required`, no se valida si viene vacío). |
| `$request->filled('campo')` | Laravel 5.3+ | `BadMethodCallException: Method filled does not exist` | Usar `trim($request->input('campo')) != ''` |
| `php artisan make:auth` | Laravel 5.3+ | No existe el comando | Auth armado a mano con el trait `AuthenticatesUsers` |
| Archivo de rutas `routes/web.php` | Laravel 5.3+ | — | En este proyecto es `app/Http/routes.php` |
| `Illuminate\Notifications\Notifiable` | Laravel 5.3+ | — | No usar este trait en el modelo `User` |

Antes de sugerir cualquier método de `Request`, regla de `Validator` o directiva `Blade`, **verificar que exista en el changelog de Laravel 5.2**, no asumir por familiaridad con versiones modernas.

### Bug de compatibilidad PHP 7.2 + Eloquent (ya resuelto)

Se detectó que `Builder::callScope()` en Laravel 5.2 rompe con `count()` cuando hay un **global scope** activo (ej. `SoftDeletingScope`) combinado con PHP 7.1+/7.2. Se manifestó en factories (`inRandomOrder()`) y en controllers (`paginate()`).

**Decisión tomada:** se descartó el uso de **Soft Deletes** en todo el proyecto. Ni `User` ni `Evento` usan el trait `SoftDeletes`. **Las bajas son borrados físicos directos** (`->delete()` real, sin campo `activo` ni columna `deleted_at`). No reintroducir soft deletes sin discutirlo explícitamente.

En el factory de `Evento`, el `user_id` random usa `\DB::table('users')->inRandomOrder()->first()->id` (query builder plano), no Eloquent, para evitar el mismo bug.

### 🔴 Bug abierto (sin confirmar al 100%)

**Redirect loop (`ERR_TOO_MANY_REDIRECTS`) al cargar `/login`.** Hipótesis: el middleware `guest` (`RedirectIfAuthenticated`) redirige usuarios ya autenticados a `/home`, ruta que no existe en este proyecto, generando un posible loop combinado con sesiones viejas persistidas en `storage/framework/sessions` de antes de un `migrate:refresh`. Fix aplicado como mitigación: cambiar el destino de esa redirección a `/eventos` en `app/Http/Middleware/RedirectIfAuthenticated.php`. **Pendiente de confirmación definitiva con el Network tab del navegador.**

---

## 3. Estructura de la base de datos

### Tabla `users`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | increments (PK) | |
| `name` | string | |
| `email` | string | unique |
| `password` | string | hasheado con `bcrypt()` |
| `remember_token` | string | nullable, estándar de Laravel |
| `created_at` / `updated_at` | timestamps | |

**Sin roles.** Todos los usuarios autenticados tienen los mismos permisos (ABM de usuarios + alta/visualización de eventos). **Sin soft deletes** — baja = `DELETE` físico.

### Tabla `eventos`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | increments (PK) | |
| `user_id` | integer unsigned (FK → `users.id`) | `onDelete('cascade')` — borrar un usuario borra sus eventos |
| `fecha_evento` | date | |
| `hora_evento` | time | |
| `tipo_evento` | **enum**: `ingreso`, `egreso`, `novedad`, `incidente`, `ronda`, `otro` | Enum simple, sin tabla catálogo |
| `turno` | **enum** nullable: `mañana`, `tarde`, `noche` | |
| `descripcion` | text | Cuerpo del acta |
| `created_at` / `updated_at` | timestamps | |

**Sin soft deletes.**

### Modelos y relaciones

**`App\User`** (`app/User.php`) — `hasMany(Evento::class)` vía `eventos()`. Sin `SoftDeletes`, sin `Notifiable`.

**`App\Evento`** (`app/Evento.php`) — `belongsTo(User::class)` vía `user()`. Contiene el array estático `$tiposEvento` (mapa clave→etiqueta) usado en selects y para pintar el listado. Sin `SoftDeletes`.

### Seeders y factories

- `UsersTableSeeder`: 2 usuarios fijos (`guardia1@example.com`, `guardia2@example.com`, password `password`) + 3 random.
- `EventosTableSeeder`: 15 eventos random.
- `ModelFactory.php` usa `\DB::table('users')->inRandomOrder()` (no Eloquent) para el `user_id` random.

---

## 4. Rutas y controladores

Archivo: **`app/Http/routes.php`**.

```php
Route::get('/', function () {
    return redirect('/login');
});

// Auth (sin ->name(), ojo si algo usa route('login'))
Route::get('login', 'Auth\AuthController@getLogin');
Route::post('login', 'Auth\AuthController@postLogin');
Route::get('logout', 'Auth\AuthController@getLogout');

Route::group(['middleware' => 'auth'], function () {
    Route::resource('usuarios', 'UsuarioController', ['except' => ['show']]);
    Route::resource('eventos', 'EventoController', ['only' => ['index', 'create', 'store']]);
});
```

⚠️ Nota: las rutas de login/logout **no tienen `->name(...)`**. Si en el futuro algo usa `route('login')`, va a fallar — hoy no se usa ese helper en ningún lado del código propio.

### Auth (`app/Http/Controllers/Auth/AuthController.php`)
Usa `AuthenticatesUsers` (provee `getLogin`/`postLogin`/`getLogout`). `$redirectTo = '/eventos'`. Middleware `guest` excepto en logout.

### ABM de Usuarios — **implementado y funcionando**
`UsuarioController`: `index` (paginado), `create`/`store` (con validación, `password` requerido y `confirmed`), `edit`/`update` (`password` opcional al editar, validado con `min:6|confirmed` **sin** `nullable`, y chequeo manual `trim($request->input('password')) != ''`), `destroy` (borrado físico). Sin `show`.

### Eventos — **implementado y funcionando**
`EventoController`: solo `index`, `create`, `store`.
- `index()`: `Evento::with('user')` (evita N+1), ordenado por fecha/hora desc, paginado.
- `store()`: `user_id` siempre `Auth::id()`, nunca editable desde el form. Validación de `tipo_evento` dinámica contra `Evento::$tiposEvento`. Validación de `turno` como `'in:,mañana,tarde,noche'` (opción vacía incluida, sin `nullable`).
- **Regla de negocio confirmada:** cualquier usuario ve todos los eventos de todos, no solo los propios. No hay edición ni borrado de eventos por nadie.

### Layout base (`resources/views/layouts/app.blade.php`)
Usa `@if (Auth::check())` (no `@auth`) para mostrar nav solo si hay sesión. Muestra links a Eventos/Usuarios, nombre del usuario, y logout (`<a href="{{ url('/logout') }}">`, GET simple, consistente con la ruta real).

---

## 5. Reglas de negocio (resumen)

1. Usuarios sin roles, todos con los mismos permisos.
2. Sin soft deletes en ningún modelo — borrado físico real.
3. Borrar un usuario borra en cascada sus eventos (aceptado como trade-off).
4. `tipo_evento` es un enum de base de datos fijo.
5. El `user_id` de un evento es siempre el usuario logueado al crear el registro, nunca editable.
6. Los eventos **no se editan ni se eliminan** — el listado es de solo alta + visualización, para todos los usuarios por igual.
7. Fase 3 (pendiente): listado de eventos con orden/filtro client-side en JS y exportación **solo a Excel** (SheetJS), minimizando consultas a la DB.

---

## 6. Estado actual del proyecto (checklist)

- [x] Migraciones `users` y `eventos` (sin soft deletes)
- [x] Modelos `User` y `Evento` con relación `hasMany`/`belongsTo`
- [x] Factories y Seeders
- [x] Login/logout manual funcionando (`AuthController`)
- [x] ABM de Usuarios completo
- [x] Alta y visualización de Eventos completo
- [x] Fase 2: rediseño visual completo con Tabler vía CDN
- [ ] 🔴 Confirmar y cerrar definitivamente el bug de redirect loop en `/login`
- [ ] Fase 3: JS para ordenar/filtrar client-side + exportación a Excel con SheetJS

---

## 7. Frontend (Fase 2)

Se integró Tabler mediante CDN para el frontend de la aplicación.

- No se utiliza npm.
- No se utiliza Laravel Mix.
- No se utiliza proceso de build local.
- Se rediseñó el layout principal.
- Se rediseñó el Login.
- Se rediseñó completamente el ABM de Usuarios.
- Se rediseñó completamente el módulo de Eventos.
- El rediseño fue exclusivamente visual.
- No se modificó la lógica de negocio.
- No se modificaron Controllers, Models, Migraciones ni Base de Datos salvo lo estrictamente necesario para el frontend.

---

## 8. Notas para la IA que continúe este proyecto

- Verificar siempre compatibilidad real con **Laravel 5.2 / PHP 7.2.19** antes de sugerir cualquier método, regla de validación o directiva Blade — ya hubo 3 casos confirmados de features de 5.3+ usadas por error (ver tabla en sección 2).
- No reintroducir `SoftDeletes`.
- No usar Laravel Mix/Elixir para el frontend — se optó por CDN para evitar build tooling en un entorno tan viejo.
- El archivo de rutas es `app/Http/routes.php`, no `routes/web.php`.
- Las rutas de login/logout no tienen nombre asignado (`->name()`); si se necesita `route('login')`, hay que agregarlo primero.
- La siguiente etapa del proyecto será la Fase 3: ordenamiento client-side, filtros, búsqueda y exportación únicamente a Excel mediante SheetJS. Esas funcionalidades todavía no están implementadas.