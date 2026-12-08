# SIBIO - Sistema de Gestion de Prestamos de Libros

Proyecto Integrador Final - Programacion 4 (Aplicaciones Web)
Universidad Agraria del Ecuador - Carrera de Ciencias de la Computacion

Sistema web para administrar el prestamo de libros de una biblioteca universitaria,
desarrollado con arquitectura MVC, PHP orientado a objetos, PDO, autenticacion segura,
proteccion CSRF/XSS y una API REST consumida con Fetch API.

## Entidades y relacion

- **libros** (idLibro, titulo, autor, anioPublicacion, stock)
- **prestamos** (idPrestamo, idLibro FK, idUsuario FK, nombrePrestatario, fechaPrestamo, fechaDevolucion, estado)
- **usuarios** (idUsuario, nombre, email, password) — usados para la autenticacion del bibliotecario

`prestamos.idLibro` es clave foranea hacia `libros.idLibro`. El listado de prestamos
usa un `INNER JOIN` entre ambas tablas.

## Estructura del proyecto

```
proyecto-biblioteca/
├── public/              -> document root (apuntar XAMPP/Apache aqui)
│   ├── index.php         (front controller)
│   ├── css/style.css
│   └── js/ (validaciones.js, prestamos.js)
├── app/
│   ├── controllers/      (AuthController, LibroController, PrestamoController)
│   ├── models/           (Repository + interfaz RepositoryInterface)
│   ├── views/             (libros, prestamos, auth, layout)
│   └── core/              (Database, Auth, Csrf)
├── api/
│   └── prestamos.php      (endpoints REST en JSON)
├── config/
│   └── config.php         (credenciales de la BD)
├── database/
│   └── esquema.sql         (creacion de tablas + datos de prueba)
├── router.php              (solo produccion: enruta estaticos/API en el servidor embebido de PHP)
├── .env.example            (referencia de variables de entorno para Railway/Render)
└── README.md
```

## Instalacion local (XAMPP)

1. Copiar la carpeta **completa** `proyecto-biblioteca` (tal cual, con `public/`, `app/`,
   `api/`, `config/`, `database/` dentro) a `C:\xampp\htdocs\`.
   *(No copiar solo la carpeta `public/`: el front controller necesita las carpetas
   `app/`, `api/` y `config/` como hermanas de `public/`.)*
2. Iniciar Apache y MySQL desde el panel de XAMPP.
3. Abrir phpMyAdmin e importar el archivo `database/esquema.sql`
   (crea la base de datos `biblioteca` con tablas y datos de prueba).
4. Revisar `config/config.php` y ajustar usuario/clave si tu MySQL no usa
   las credenciales por defecto de XAMPP (`root` sin password).
5. En el navegador, entrar a:
   `http://localhost/proyecto-biblioteca/public/index.php?accion=login`

### Usuario de prueba

- Correo: `admin@biblioteca.com`
- Contrasena: `Admin123`

(Tambien se puede crear una cuenta nueva desde la opcion "Registrate aqui".)

## Despliegue en produccion (Railway / Render)

El proyecto ya esta preparado para leer sus credenciales desde variables de
entorno (`config/config.php` usa `getenv()`), y trae `router.php` para que
el servidor embebido de PHP pueda servir correctamente los archivos
estaticos de `public/` y los endpoints de `api/` (que viven fuera de
`public/`) cuando no hay Apache configurando el document root.

### 1. Variables de entorno a configurar en el panel del servicio

| Variable | Descripcion |
|---|---|
| `DB_HOST` | Host de la base de datos MySQL que te da Railway/Render |
| `DB_PORT` | Puerto (normalmente `3306`) |
| `DB_NAME` | Nombre de la base de datos (`biblioteca`) |
| `DB_USER` | Usuario de la base de datos |
| `DB_PASSWORD` | Contrasena de la base de datos |
| `DB_SSL` | `true` si el proveedor exige conexion SSL, si no `false` |

Guiate con el archivo `.env.example` incluido (solo de referencia; estas
variables se configuran en el panel del servicio, no en un archivo `.env`
subido al repositorio).

### 2. Comando de arranque

```
php -S 0.0.0.0:$PORT router.php
```

(`$PORT` lo inyecta automaticamente Railway/Render; no hay que definirlo a mano.)

### 3. Base de datos

Crea un servicio de MySQL administrado en Railway o Render, y desde su
consola SQL (o phpMyAdmin/CLI) importa `database/esquema.sql` para crear
las tablas y los datos de prueba.

### 4. Verificacion

Una vez desplegado, el sistema queda disponible en:

- `https://tu-servicio.up.railway.app/index.php?accion=login`
- La API REST queda accesible en `https://tu-servicio.up.railway.app/api/prestamos.php`

Este flujo (variables de entorno + `router.php`) fue probado localmente
simulando una conexion MySQL remota por TCP con usuario y contrasena reales,
confirmando login, sesion, CRUD y la API REST funcionando igual que en XAMPP.

*(Documentar aqui la URL publica final una vez desplegado, para incluirla
en el PDF de entrega y en el video demostrativo.)*

## Checklist de seguridad (OWASP Top 10) aplicado al proyecto

| Riesgo OWASP | Medida aplicada |
|---|---|
| A01 - Control de acceso roto | `Auth::requerirLogin()` protege todas las rutas de libros y prestamos; la API valida sesion activa. |
| A02 - Fallas criptograficas | Contrasenas nunca en texto plano: `password_hash()` / `password_verify()`. |
| A03 - Inyeccion (SQL) | Todas las consultas usan PDO con **prepared statements** (parametros nombrados), nunca concatenacion de SQL. |
| A05 - Configuracion de seguridad incorrecta | Errores de PDO en modo excepcion (`ERRMODE_EXCEPTION`); credenciales fuera del codigo de vistas. |
| A07 - Fallas de identificacion y autenticacion | `session_regenerate_id()` al iniciar sesion; sesiones server-side. |
| CSRF (incluido en A01) | Token unico por sesion, validado en cada formulario y en cada peticion PUT/POST/DELETE de la API (`Csrf::validarToken`). |
| XSS | Toda salida de datos de usuario se escapa con `htmlspecialchars()` en las vistas PHP; en JS se usa `textContent` para pintar la tabla dinamica. |

## API REST - Endpoints (Prestamos)

| Metodo | Endpoint | Descripcion |
|---|---|---|
| GET | `api/prestamos.php` | Lista todos los prestamos (JOIN con libros y usuarios) |
| GET | `api/prestamos.php?id=1` | Obtiene un prestamo especifico |
| POST | `api/prestamos.php` | Crea un prestamo (requiere `X-CSRF-Token`) |
| PUT | `api/prestamos.php?id=1` | Actualiza un prestamo (requiere `X-CSRF-Token`) |
| DELETE | `api/prestamos.php?id=1` | Elimina un prestamo (requiere `X-CSRF-Token`) |

Todas las respuestas son JSON con codigos HTTP apropiados (200, 201, 400, 401, 403, 404, 405, 500).
La vista `Gestion de prestamos` consume estos endpoints con `fetch()` sin recargar la pagina.

## Demostracion en linea (GitHub Pages + Firebase)

La carpeta `docs/` contiene `index.html`, una app web (sin servidor propio) conectada a **Firebase**:

- **Firebase Authentication**: cuentas de cliente (registro, ingreso, recuperar contraseña por correo) y una unica cuenta de administrador creada a mano en la consola.
- **Firebase Realtime Database**: libros, stock, pedidos, prestamos, facturas, usuarios y notificaciones se comparten entre todos los aparatos y se actualizan en tiempo real, sin recargar.
- Reglas de seguridad en `docs/firebase-rules.json` (se pegan en Realtime Database > Rules).

Funciones: tienda con portadas, carrito, pago SIMULADO, estados de pedido y de entrega, facturas simuladas con firma digital ECDSA,
inventario con kardex, prestamos con multas, notificaciones en vivo, reportes y Excel con plantilla, rubrica de demostracion y matriz de pruebas P01-P06.

Publicacion: Settings > Pages > Branch `main` > carpeta `/docs`. El administrador debe ingresar una vez para crear el catalogo en la nube.

## Avance Unidad 2: comercio electronico (carrito de compras)

Pagina informativa en `index.php?accion=comercio` (publica, tambien enlazada desde el login y el menu).
Documenta la matriz de analisis tecnologico, el diagrama del proceso de compra
(`public/img/diagrama-proceso-compra.png`), el modelo de datos proyectado y la reflexion tecnica.

Estado: el carrito, el pago simulado y las tablas `pedidos` y `detallePedido` estan **en desarrollo**
(solo documentados). No se usan pasarelas de pago reales.

## Integrantes del grupo y roles

*(Completar con los nombres reales del grupo)*

| Integrante | Rol |
|---|---|
| ... | Lider de Base de Datos / Backend MVC |
| ... | Lider de Frontend / Vistas |
| ... | Lider de Seguridad y API REST |
| ... | Lider de Despliegue y Documentacion |
