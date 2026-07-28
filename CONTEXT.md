# CONTEXT.md — Libro de Actas de Guardia

> Documento de contexto para asistentes de IA (GitHub Copilot / Claude Code). Contiene el estado actual del proyecto, decisiones de arquitectura y reglas de negocio. Leer completo antes de sugerir o generar código.

---

## 1. Descripción general

**Nombre del proyecto:** Libro de Actas de Guardia

**Objetivo:** Es un ejercicio técnico para una postulación laboral. Simula un libro de actas físico de una guardia: un sistema donde distintos usuarios registran eventos/novedades ocurridos durante su turno, quedando un historial cronológico consultable.

**Funcionalidad principal:**
1. ABM (Alta, Baja, Modificación) de usuarios.
2. Registro de eventos por parte de cualquier usuario autenticado (el "libro de actas").
3. (Pendiente) Listado de eventos con funcionalidades adicionales del lado del cliente: ordenar, filtrar y exportar a Excel, para minimizar consultas repetidas a la base de datos.

**Alcance intencional (simplicidad):** Es una entrega de prueba, no un sistema productivo. Las decisiones de diseño priorizan simpleza por sobre robustez (ver sección de Reglas de Negocio).

---

## 2. Stack tecnológico

| Componente | Versión / Detalle |
|---|---|
| Framework | **Laravel 5.2** |
| Lenguaje | **PHP 7.2.19** |
| Entorno local | **XAMPP 7.2.19-0-VC15** (Windows) |
| Base de datos | **MySQL** |
| Frontend (Fase 2, pendiente) | **Bootstrap** — librería recomendada: **Tabler** (basado en Bootstrap 5, estético, tipo dashboard) |
| JS adicional (Fase 3, pendiente) | JavaScript puro o **DataTables.js** para ordenar/filtrar client-side; **SheetJS (xlsx.js)** para exportar a Excel |
| Gestor de dependencias | Composer |

### ⚠️ Advertencia crítica de compatibilidad

Este proyecto usa **Laravel 5.2**, una versión de 2016. **No sugerir ni usar features de versiones posteriores del framework**, entre ellas:
- `php artisan make:auth` (no existe en 5.2 — el login se armó manualmente con el trait `AuthenticatesUsers`).
- El archivo de rutas es `app/Http/routes.php`, **no** `routes/web.php` (eso es de Laravel 5.3+).
- `Illuminate\Notifications\Notifiable` no existe en 5.2 real (es de 5.3+). El modelo `User` **no** debe usar este trait.
- Blade components modernos, Livewire, Jetstream, etc. no aplican.
- Cualquier sintaxis o helper que haya sido introducido después de Laravel 5.2 debe evitarse salvo que se confirme explícitamente que es compatible.

### Bug conocido ya resuelto en este proyecto

Se detectó un bug de compatibilidad entre PHP 7.1+/7.2 y el mecanismo de **global scopes** de Eloquent en Laravel 5.2 (`Builder::callScope()` rompe con `count()` cuando hay un scope global activo, por ejemplo `SoftDeletingScope`). Esto se manifestó tanto en factories (`inRandomOrder()`) como en controllers (`paginate()`).

**Decisión tomada:** se descartó el uso de **Soft Deletes** en todo el proyecto. Ni `User` ni `Evento` usan el trait `SoftDeletes`. Las bajas son **borrados físicos directos** (`->delete()` real). Esto es intencional y no debe revertirse a soft deletes sin discutirlo explícitamente, ya que reintroduciría el bug.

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

**Sin roles.** Todos los usuarios son equivalentes: cualquiera autenticado puede hacer ABM de usuarios y cargar/ver eventos. No hay diferenciación admin/operador.

**Sin soft deletes.** Al eliminar un usuario, se borra físicamente (`DELETE`).

### Tabla `eventos`

| Columna | Tipo | Notas |
|---|---|---|
| `id` | increments (PK) | |
| `user_id` | integer unsigned (FK → `users.id`) | `onDelete('cascade')` |
| `fecha_evento` | date | |
| `hora_evento` | time | |
| `tipo_evento` | **enum**: `ingreso`, `egreso`, `novedad`, `incidente`, `ronda`, `otro` | Enum simple en la migración, sin tabla catálogo aparte |
| `turno` | **enum** nullable: `mañana`, `tarde`, `noche` | |
| `descripcion` | text | Cuerpo del acta |
| `created_at` / `updated_at` | timestamps | |

**Sin soft deletes.**

**Importante:** La FK tiene `onDelete('cascade')`. Si se borra un `User`, se borran automáticamente todos sus `Evento` asociados. Esto fue una decisión consciente para simplificar la entrega, aunque implica pérdida de historial (se documentó como trade-off aceptado, no como bug).

### Modelos y relaciones

**`App\User`** (`app/User.php`)
```php
class User extends Authenticatable
{
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    public function eventos()
    {
        return $this->hasMany(Evento::class);
    }
}
```
- **NO** usar `SoftDeletes`.
- **NO** usar `Illuminate\Notifications\Notifiable` (no existe en 5.2).

**`App\Evento`** (`app/Evento.php`)
```php
class Evento extends Model
{
    protected $table = 'eventos';
    protected $fillable = ['user_id', 'fecha_evento', 'hora_evento', 'tipo_evento', 'turno', 'descripcion'];

    public static $tiposEvento = [
        'ingreso'   => 'Ingreso',
        'egreso'    => 'Egreso',
        'novedad'   => 'Novedad',
        'incidente' => 'Incidente',
        'ronda'     => 'Ronda',
        'otro'      => 'Otro',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```
- El array estático `$tiposEvento` centraliza las opciones del enum para usarlas en `<select>` de formularios y badges de color en la UI, sin repetir el listado en cada vista.
- **NO** usar `SoftDeletes`.

### Seeders y factories

- `database/factories/ModelFactory.php` (formato único de Laravel 5.2, no hay carpeta `Factories/` separada por modelo).
- **Detalle importante:** el `user_id` random en el factory de `Evento` usa `\DB::table('users')->inRandomOrder()->first()->id` (query builder plano), **no** `App\User::inRandomOrder()->first()->id` (Eloquent), porque esto último disparaba el bug de `count()` mencionado arriba. Mantener esta forma si se regeneran factories.
- `UsersTableSeeder`: crea 2 usuarios fijos (`guardia1@example.com`, `guardia2@example.com`, password `password`) + 3 usuarios random con factory.
- `EventosTableSeeder`: crea 15 eventos random con factory.
- `DatabaseSeeder`: llama a ambos dentro de `Model::unguard()` / `Model::reguard()`.

---

## 4. Rutas y controladores

Archivo de rutas: **`app/Http/routes.php`** (no `web.php`).

### Autenticación (`app/Http/Controllers/Auth/AuthController.php`)

- Usa el trait `AuthenticatesUsers` de Laravel 5.2 (provee `getLogin`, `postLogin`, `getLogout` automáticamente, no hace falta escribirlos).
- `$redirectTo = '/eventos'` — tras login, redirige al listado de eventos.
- Middleware `guest` excepto en logout.

Rutas:
```php
Route::get('login', 'Auth\AuthController@getLogin');
Route::post('login', 'Auth\AuthController@postLogin');
Route::get('logout', 'Auth\AuthController@getLogout');
```

### ABM de Usuarios — **ya implementado**

Controller: `app/Http/Controllers/UsuarioController.php`

Ruta:
```php
Route::resource('usuarios', 'UsuarioController', ['except' => ['show']]);
```
(Se excluyó `show` porque no hay vista de detalle separada; editar ya muestra los datos.)

Métodos implementados:
- `index()` — lista paginada (`paginate(10)`), sin filtro de "activos" (no aplica, no hay soft deletes).
- `create()` / `store()` — alta con validación (`name` requerido, `email` único, `password` con `confirmed`).
- `edit()` / `update()` — edición; `password` es **opcional** al editar (`nullable`), si viene vacío no se modifica la contraseña actual; `email` único excluyendo al propio registro.
- `destroy()` — **borrado físico** (`$usuario->delete()`), no soft delete. Por la FK en cascada, esto borra también los eventos de ese usuario.

Vistas (sin estilos aún, Blade plano): `resources/views/usuarios/index.blade.php`, `create.blade.php`, `edit.blade.php`.

### ABM de Eventos — **pendiente de implementar**

Ruta ya declarada (esqueleto preparado, controller aún no creado):
```php
Route::resource('eventos', 'EventoController');
```

Debe seguir el mismo patrón que `UsuarioController`:
- `index()` — listado del "libro" (paginado desde servidor por ahora; en Fase 3 se traerán todos los datos vía JSON para manipular client-side).
- `create()` / `store()` — alta de un evento. **Regla de negocio: el `user_id` se autocompleta con el usuario autenticado (`Auth::user()->id`), nunca es editable por el usuario desde el formulario.**
- `edit()` / `update()` — edición de un evento (a definir si se permite editar eventos de otros usuarios o solo los propios — **pendiente de decisión**).
- `destroy()` — borrado físico (consistente con la decisión tomada para usuarios).

### Layout base

`resources/views/layouts/app.blade.php` — layout Blade con `@yield('content')` y manejo de `session('success')` para mensajes flash. Se vestirá con Tabler/Bootstrap en Fase 2, pero la estructura ya está preparada para no tener que retocarla.

---

## 5. Reglas de negocio (resumen)

1. **Usuarios sin roles.** Todos los usuarios autenticados tienen los mismos permisos: pueden gestionar usuarios (ABM completo) y registrar/ver eventos.
2. **Sin soft deletes en ningún modelo.** Las bajas son borrados físicos reales. Decisión tomada explícitamente para evitar un bug de compatibilidad Laravel 5.2 + PHP 7.2, y también porque se pidió simplificar la entrega.
3. **Borrar un usuario borra en cascada sus eventos** (FK `onDelete('cascade')`). Aceptado como trade-off simple, no es un descuido.
4. **`tipo_evento` es un enum de base de datos**, no una tabla catálogo. Valores fijos: `ingreso`, `egreso`, `novedad`, `incidente`, `ronda`, `otro`.