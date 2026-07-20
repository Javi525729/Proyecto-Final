# UniEventos — PHP + MySQL (MVC)

Proyecto de gestión de eventos universitarios en PHP puro con arquitectura
MVC (mismo patrón del taller: `config/`, `modelo/`, `controlador/`, `vista/`),
usando PDO para conectarse a MySQL.

## Requisitos que cubre

- CRUD completo de la entidad **Evento** (crear, leer, actualizar, eliminar) conectado a MySQL.
- Login contra la tabla `usuarios` en la base de datos.
- Variables de sesión con `$_SESSION` (PHP nativo).
- Mensajes de confirmación/alertas (Bootstrap alerts + `confirm()` de JS antes de eliminar o cerrar sesión).
- Arquitectura MVC.
- **AJAX real en "consultar y editar eventos"**: en el listado (`index.php?accion=listar`), los botones **Ver** y **Editar** abren un modal que trae/guarda los datos con `fetch()` contra `api/EventoApi.php` (que responde JSON), sin recargar la página. La tabla se actualiza en el momento con la respuesta del servidor.

## 1. Ubicar el proyecto en XAMPP

Copia la carpeta `UniEventosPHP` dentro de:

```
C:\xampp\htdocs\UniEventosPHP
```

## 2. Crear la base de datos

1. Abre el **Panel de control de XAMPP** y enciende **Apache** y **MySQL**.
2. Ve a `http://localhost/phpmyadmin`.
3. Pestaña **"Importar"** (o crea primero una base vacía llamada `unieventos` y luego importa).
4. Selecciona el archivo `database/unieventos.sql` de este proyecto.
5. Clic en **"Continuar / Importar"**.

Esto crea la base `unieventos` con dos tablas: `usuarios` (con 2 cuentas de prueba) y `eventos` (con 6 eventos de ejemplo).

## 3. Verificar la conexión

Abre `config/Conexion.php`. Por defecto usa:

```php
host: 127.0.0.1
dbname: unieventos
user: root
pass: "" (vacío, típico en XAMPP)
```

Si tu MySQL de XAMPP tiene otro usuario/contraseña, ajústalo ahí.

## 4. Ejecutar

Abre el navegador en:

```
http://localhost/UniEventosPHP/index.php
```

Debería redirigirte al login (porque el menú principal está protegido).

## Usuarios de prueba

- Estudiante: `estudiante@ug.edu.ec` / `estudiante123`
- Admin: `admin@ug.edu.ec` / `admin123`

## Estructura MVC

```
UniEventosPHP/
├── config/
│   └── Conexion.php          → conexión PDO a MySQL
├── modelo/
│   ├── UsuarioModelo.php     → valida credenciales contra la BD
│   └── EventoModelo.php      → CRUD de eventos (SELECT/INSERT/UPDATE/DELETE)
├── controlador/
│   ├── AuthControlador.php   → login, logout, guard de sesión
│   └── EventoControlador.php → listar, crear, editar, eliminar, detalle
├── api/
│   └── EventoApi.php         → endpoint JSON para AJAX (consultar/editar sin recargar)
├── vista/
│   ├── layout/
│   │   ├── header.php        → navbar + sesión + alertas
│   │   └── footer.php
│   ├── auth/
│   │   └── login.php
│   └── evento/
│       ├── listar.php        (menú principal, protegido, con modales AJAX)
│       ├── detalle.php
│       ├── crear.php
│       ├── editar.php
│       └── _form.php         → formulario compartido crear/editar
├── public/
│   └── js/
│       └── eventos.js        → fetch() para consultar/editar vía AJAX
├── database/
│   └── unieventos.sql        → script para crear BD + datos de prueba
└── index.php                 → router (?accion=...)
```

## Flujo de una petición

```
Navegador  →  index.php (router, según ?accion=)
           →  Controlador (valida sesión, llama al modelo)
           →  Modelo (ejecuta SQL con PDO contra MySQL)
           →  Vista (recibe los datos y renderiza el HTML)
```
