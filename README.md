# ComparaMarket
https://comparamarket.onrender.com/

Aplicación web para consultar productos y comparar precios entre distintas sucursales. El proyecto utiliza Laravel como framework backend y MongoDB como base de datos documental.

## Estado actual

El proyecto se encuentra funcionalmente operativo en entorno local.

Se han implementado y probado:

- Autenticación de usuarios.
- Roles de usuario y administrador.
- Dashboard con listado de productos.
- Búsqueda de productos por nombre, marca y código de barra.
- Consulta del detalle y precios de un producto.
- Comparación del precio vigente entre sucursales.
- Registro de nuevos precios.
- Historial de precios.
- Consulta de sucursales.
- Administración de productos.
- Creación, edición y activación/desactivación de productos.
- Administración de sucursales.
- Creación, edición y activación/desactivación de sucursales.
- Adaptación de modelos y controladores al modelo documental de MongoDB.
- Manejo de identificadores numéricos y ObjectId de MongoDB.

> El frontend continúa en revisión para verificar diseño visual, usabilidad, navegación y adaptación a distintos tamaños de pantalla.

---

## Objetivo

ComparaMarket busca facilitar la consulta y comparación de precios de productos disponibles en diferentes sucursales.

Los usuarios pueden consultar productos, revisar sus precios por sucursal, registrar nuevos precios y consultar el historial. Los administradores cuentan además con herramientas para gestionar productos y sucursales.

---

## Tecnologías utilizadas

### Backend

- PHP 8.5.x
- Laravel
- Laravel Fortify
- Composer

### Base de datos

- MongoDB
- Driver MongoDB para Laravel

### Frontend

- Blade
- Tailwind CSS
- Layouts y componentes de Laravel

### Control de versiones

- Git
- GitHub

---

## Modelo de datos en MongoDB

La aplicación utiliza MongoDB como base de datos principal.

Configuración local:

```env
DB_CONNECTION=mongodb
MONGODB_URI=mongodb://127.0.0.1:27017
MONGODB_DATABASE=comparamarket
```

### Colección `productos`

Los productos contienen:

- `_id`
- `codigo_barra`
- `nombre`
- `marca`
- `descripcion`
- `activo`
- `categoria`

La categoría se almacena embebida:

```json
{
  "categoria": {
    "_id": 1,
    "nombre": "Categoría"
  }
}
```

### Colección `sucursales`

Contiene:

- `_id`
- `nombre`
- `direccion`
- `comuna`
- `activo`

### Colección `precios`

Contiene:

- `_id`
- `producto_id`
- `sucursal`
- `usuario_id`
- `valor`
- `fecha_hora`

La sucursal se almacena embebida para conservar la información asociada al registro histórico:

```json
{
  "sucursal": {
    "id": 2,
    "nombre": "Jumbo Mall",
    "comuna": "Viña del Mar"
  }
}
```

Cada nuevo precio genera un documento nuevo, por lo que los registros anteriores se conservan.

### Colección `usuarios`

Contiene:

- `_id`
- `correo`
- `contrasena`
- `rol`

El rol se almacena embebido:

```json
{
  "rol": {
    "id": 1,
    "nombre": "usuario"
  }
}
```

Roles actuales:

- `usuario`
- `administrador`

---

## Funcionalidades

### Usuario

Un usuario autenticado puede:

1. Acceder al dashboard.
2. Buscar productos.
3. Ver información de un producto.
4. Consultar precios.
5. Comparar precios entre sucursales.
6. Registrar nuevos precios.
7. Consultar el historial de precios.
8. Consultar sucursales.

### Administrador

#### Productos

- Listar productos activos e inactivos.
- Crear productos.
- Editar productos.
- Activar productos.
- Desactivar productos.

#### Sucursales

- Listar sucursales activas e inactivas.
- Crear sucursales.
- Editar sucursales.
- Activar sucursales.
- Desactivar sucursales.

---

## Rutas principales

### Usuario

```text
GET  /dashboard
GET  /productos/{id}
GET  /productos/{id}/historial
POST /productos/{id}/precios
GET  /sucursales
```

### Administración de productos

```text
GET    /admin/productos
GET    /admin/productos/crear
POST   /admin/productos
GET    /admin/productos/{id}/editar
PUT    /admin/productos/{id}
PATCH  /admin/productos/{id}/estado
```

### Administración de sucursales

```text
GET    /admin/sucursales
GET    /admin/sucursales/crear
POST   /admin/sucursales
GET    /admin/sucursales/{id}/editar
PUT    /admin/sucursales/{id}
PATCH  /admin/sucursales/{id}/estado
```

Las rutas administrativas están protegidas mediante autenticación y middleware de administrador.

---

## Estructura relevante

```text
ComparaMarket/
├── app/
│   ├── Actions/
│   │   └── Fortify/
│   │       └── CreateNewUser.php
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/
│   │       │   ├── ProductoController.php
│   │       │   └── SucursalController.php
│   │       ├── PrecioController.php
│   │       ├── ProductoController.php
│   │       └── SucursalController.php
│   └── Models/
│       ├── Precio.php
│       ├── Producto.php
│       ├── Sucursal.php
│       └── User.php
├── config/
│   └── database.php
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── productos/
│       │   └── sucursales/
│       ├── productos/
│       └── dashboard.blade.php
├── routes/
│   └── web.php
├── .env.example
├── composer.json
└── README.md
```

---

## Instalación local

### Requisitos

- PHP 8.5.x
- Composer
- MongoDB
- Git

### 1. Clonar el repositorio

```bash
git clone https://github.com/BenjaminGonzalez7/ComparaMarket.git
cd ComparaMarket
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Crear `.env`

Windows:

```cmd
copy .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

Configurar MongoDB:

```env
DB_CONNECTION=mongodb
MONGODB_URI=mongodb://127.0.0.1:27017
MONGODB_DATABASE=comparamarket
```

### 4. Generar la clave

```bash
php artisan key:generate
```

### 5. Limpiar configuración

```bash
php artisan optimize:clear
```

### 6. Ejecutar la aplicación

```bash
php artisan serve
```

Abrir:

```text
http://localhost:8000
```

---

## MongoDB para otros integrantes

Clonar el repositorio obtiene el código, pero **no obtiene automáticamente los datos de MongoDB**.

Cada computador que ejecute el proyecto localmente necesita:

1. Tener MongoDB instalado y ejecutándose.
2. Configurar su propio `.env`.
3. Tener una base de datos `comparamarket`.
4. Importar una copia de los datos si necesita trabajar con los mismos registros del equipo.

La configuración:

```text
mongodb://127.0.0.1:27017
```

hace referencia al MongoDB del computador donde se ejecuta la aplicación.

---

## PostgreSQL para la API SQL en Render

En **Environment** del servicio web, conserva `DB_CONNECTION=mongodb` y las variables existentes de Atlas. Agrega `SQL_AUTH_CONNECTION=pgsql_auth` y guarda en `SQL_AUTH_DATABASE_URL` la **Internal Database URL** de `comparamarket-sql`, disponible en **Connect** de la base. El servicio web y PostgreSQL deben estar en la misma región y cuenta de Render. Guarda la URL como secreto y conserva `APP_DEBUG=false`. La conexión SQL usa TLS por defecto.

Configura `JWT_SECRET` con un secreto independiente de `APP_KEY`, generado con 32 bytes criptográficamente aleatorios y codificado en 64 caracteres hexadecimales. Puedes usar los valores predeterminados `JWT_ISSUER=comparamarket` y `JWT_AUDIENCE=comparamarket-api`. Si ya existe un `JWT_SECRET` válido, consérvalo. Mantén las variables actuales de Cloudinary.

### Crear las tablas SQL con autorización

1. Comprueba el nombre real de la base en Render. Desde una shell autorizada del servicio, comprueba el destino y el driver mediante `php artisan db:show --database=pgsql_auth`. Si el servicio web es gratuito, ejecuta el procedimiento desde una máquina de confianza con PHP y `pdo_pgsql`. Usa temporalmente la **External Database URL** desde una IP autorizada en Render. Define `DB_CONNECTION=mongodb` y `SQL_AUTH_CONNECTION=pgsql_auth` en esa sesión, inyecta la URL en `SQL_AUTH_DATABASE_URL` mediante un gestor de secretos o una entrada oculta, y deja `MONGODB_URI` apuntando a `mongodb://127.0.0.1:1`. La aplicación desplegada sigue usando la URL interna.
2. Solo cuando el destino confirmado sea la base PostgreSQL nueva, ejecuta la migración del esquema de autenticación:

   ```sh
   php artisan migrate --database=pgsql_auth --path=database/migrations/2026_09_27_224336_create_comparamarket_tables.php --force
   php artisan migrate:status --database=pgsql_auth --path=database/migrations/2026_09_27_224336_create_comparamarket_tables.php
   ```

   Esto crea `rol`, `usuario` y el registro de migraciones en PostgreSQL. El Dockerfile no ejecuta migraciones al iniciar. Usa siempre la conexión y la ruta explícitas para este procedimiento.
3. Cuando se autorice crear una cuenta SQL de demostración, crea el rol `usuario` si falta y asígnalo a la cuenta. Introduce una contraseña generada mediante entrada oculta y guarda únicamente su hash mediante `Hash::make()`. Desde un cliente HTTPS fuera del navegador, envía `correo` y `contrasena` a `POST /api/auth/sql/login`, retén el JWT en memoria y úsalo en el encabezado `Authorization: Bearer …` de `GET /api/auth/sql/me`. Comprueba `200` con la sesión SQL válida y `401` sin JWT o con un JWT inválido. Para la grabación, muestra solo los estados HTTP y la respuesta de `/me` sin datos de identificación. Al terminar borra los secretos del entorno local y retira el acceso externo añadido para la operación.

## Entrega 3: API REST y demostración

MongoDB conserva el catálogo, el historial y las cuentas web. PostgreSQL, mediante `pgsql_auth`, contiene `rol` y `usuario`, relacionados por `usuario.id_rol`. El JWT SQL y la sesión web corresponden a identidades independientes. Cloudinary almacena las imágenes y MongoDB conserva su referencia.

| Base | Método y ruta | Permiso y resultado |
| --- | --- | --- |
| MongoDB | `GET /api/productos`, `GET /api/productos/{id}`, `GET /api/sucursales` | Consulta pública de catálogo y sucursales activas, `200` |
| MongoDB | `POST /api/admin/sucursales` | Sesión de administrador web y CSRF, `201` con `Location` |
| MongoDB | `GET /api/admin/sucursales/{id}` | Sesión de administrador web, `200` incluso si está inactiva |
| MongoDB | `PUT /api/admin/sucursales/{id}` | Sesión de administrador web y CSRF, `200` |
| MongoDB | `DELETE /api/admin/sucursales/{id}` | Sesión de administrador web y CSRF, `204`. Establece `activo=false`, conserva documento e historial |
| PostgreSQL | `POST /api/auth/sql/login` | `correo` y `contrasena` en JSON sobre HTTPS. Devuelve `200` y JWT Bearer |
| PostgreSQL | `GET /api/auth/sql/me` | JWT válido, `200`. Sin JWT, `401` |
| PostgreSQL | `GET /api/sql/usuarios`, `GET /api/sql/usuarios/{id}` | JWT de administrador SQL, `200`. La colección admite `page` |
| PostgreSQL | `POST /api/sql/usuarios` | JWT de administrador SQL, `201` con `Location` |
| PostgreSQL | `PUT` o `PATCH /api/sql/usuarios/{id}` | JWT de administrador SQL, `200` |
| PostgreSQL | `DELETE /api/sql/usuarios/{id}` | JWT de administrador SQL, `204`. Elimina la cuenta SQL estándar |

Para el CRUD MongoDB usa `nombre`, `direccion`, `comuna` y `cadena_id` (entero de las opciones del formulario) en altas y ediciones. La API administra el ID y el estado. Usa la URL `Location` del alta como referencia. Para documentos históricos con IDs ambiguos indica `tipo_id=entero`, `oid` o `texto` según corresponda. Para las escrituras usa un cliente del mismo origen con la sesión y el token CSRF del panel. Envía `Accept: application/json`. Un invitado recibe `401` con una sesión de petición válida para CSRF y un usuario sin permiso recibe `403`. Una escritura sin CSRF válido puede recibir `419` antes de la autorización.

Para el alta SQL envía `correo`, `contrasena` y `contrasena_confirmation`. En la edición puedes actualizar el correo o cambiar la contraseña con su confirmación. La contraseña admite entre 12 caracteres y 72 bytes, y se guarda con `Hash::make()`. El rol se asigna en el servidor. El CRUD solo opera sobre cuentas de rol `usuario`. El rol `administrador` y su cuenta SQL se provisionan de forma explícita, fuera de estos endpoints, mediante `Rol` y `UsuarioSql` en `pgsql_auth` y `Hash::make()` como en el procedimiento anterior. Usa un administrador ficticio y separado de la cuenta que vas a eliminar en la demostración.

Las respuestas del CRUD omiten contraseñas, hashes y JWT. El cliente de demostración SQL debe procesar el token en memoria fuera del navegador y enviar el encabezado Bearer por HTTPS. Las rutas devuelven `404` si el recurso falta o queda fuera del ámbito administrable, `422` para datos inválidos o correos duplicados y `429` al superar el límite de solicitudes. Las consultas SQL de estos endpoints usan Eloquent y parámetros vinculados. Confirma con el profesor si «consultas SQL enmascaradas» se refiere a parametrización, enmascaramiento de columnas, vistas o algún otro mecanismo específico.

Para la grabación, muestra el catálogo, comparación e historial, una subida a Cloudinary, el CRUD de una sucursal ficticia y su desaparición del listado público, y el CRUD de una cuenta SQL ficticia con una validación fallida. Muestra el inicio JWT seguido de `/me` con `200` y sin token con `401`, sin imprimir los cuerpos sensibles. Completa la evidencia con los commits publicados por integrante y un ensayo del video antes de la entrega. El procedimiento de pruebas más abajo utiliza MongoDB local y SQLite en memoria, con PostgreSQL real reservado para validación en una instancia desechable.

## Autenticación y roles

Laravel Fortify gestiona la autenticación.

Los usuarios se almacenan en MongoDB mediante el modelo personalizado `User`.

Las rutas administrativas requieren:

```text
auth
admin
```

Por lo tanto, se necesita una sesión autenticada y un usuario con rol de administrador para acceder a la administración.

---

## Validaciones

### Productos

- Código de barra obligatorio.
- Nombre obligatorio.
- Marca opcional.
- Descripción opcional.
- Categoría obligatoria.
- No se permiten códigos de barra duplicados.

### Sucursales

- Nombre obligatorio.
- Dirección obligatoria.
- Comuna obligatoria.

### Precios

- Sucursal obligatoria.
- Valor obligatorio.
- Valor numérico.
- Valor mayor que cero.
- Solo se permiten sucursales activas.

---

## Historial de precios

Los precios se almacenan como registros independientes.

Al consultar un producto:

1. Se obtienen sus registros de precio.
2. Se agrupan por sucursal.
3. Se identifica el registro más reciente de cada sucursal.
4. Se utilizan esos registros como precios vigentes.
5. Los registros anteriores permanecen disponibles en el historial.

---

## Git y trabajo colaborativo

La rama principal es:

```text
main
```

Para trabajar en una funcionalidad sin modificar directamente `main`:

```bash
git checkout -b nombre-de-la-rama
```

Después:

```bash
git add .
git commit -m "Descripcion del cambio"
git push -u origin nombre-de-la-rama
```

Se recomienda revisar los cambios antes de integrarlos a `main`.

### Últimos commits relevantes

```text
86de2ff Corregir vistas y navegacion de la aplicacion
a15f683 Adaptar aplicacion al modelo documental MongoDB
9d7214e Instalar soporte para MongoDB
b952ce4 Agregar modelo documental MongoDB
4f6eda4 Adaptar autenticacion y pruebas al modelo personalizado
```

---

## Comandos útiles

```bash
php artisan optimize:clear
php artisan route:list
php artisan route:list --path=admin
php artisan tinker
```

En Tinker:

```php
config('database.default')
App\Models\Producto::count()
App\Models\Sucursal::count()
App\Models\Precio::count()
```

---

## Estado y próximos pasos

- [x] Migración/adaptación de modelos a MongoDB.
- [x] Autenticación con modelo de usuario personalizado.
- [x] Roles usuario/administrador.
- [x] Gestión de productos.
- [x] Gestión de sucursales.
- [x] Registro de precios.
- [x] Historial de precios.
- [x] Comparación de precios.
- [x] Corrección de identificadores MongoDB.
- [x] Pruebas funcionales principales.
- [x] Commits y sincronización con GitHub.
- [ ] Revisión final del frontend.
- [ ] Revisión responsive.
- [ ] Revisión final de usabilidad y navegación.
- [ ] Preparación del despliegue.
- [ ] Configuración de MongoDB de producción.
- [ ] Pruebas finales antes de la entrega.

---

## Repositorio

Repositorio oficial:

https://github.com/BenjaminGonzalez7/ComparaMarket

## Pruebas aisladas en Windows

Usa PHP CLI compatible con `composer.lock`, con las extensiones `mongodb` y `pdo_sqlite` cargadas, y un ejecutable `mongod.exe` de MongoDB Community. La combinación verificada fue PHP 8.5.13, MongoDB PHP 2.3.2 y MongoDB Community 8.0.16.

```powershell
.\tests\run-isolated.ps1 -Php 'C:\ruta\php.exe' -PhpIni 'C:\ruta\php.ini' -Mongod 'C:\ruta\mongod.exe'
```

Omite `-PhpIni` si el PHP indicado ya carga las extensiones. El lanzador crea un replica set temporal de un nodo en loopback y una base única por ejecución. PHPUnit comprueba la URI, el nombre, el puerto y el directorio de datos antes de iniciar el replica set. La suite empieza cuando el nodo es primario. Las pruebas usan SQLite en memoria y transporte de correo en memoria. El entorno de Laravel se carga desde `.env.testing`.

Ejecuta la suite con el lanzador. Si falta la instancia temporal o su identidad no coincide, el arranque de PHPUnit falla. En caso de error, el lanzador indica dónde quedaron los archivos temporales de diagnóstico.

El registro de precios requiere una topología MongoDB con transacciones. Una instancia independiente sin replica set no puede guardar precios. La suite activa puntos de fallo únicamente en su servidor temporal para verificar reversión y reintentos de confirmación.

## Paginación del catálogo y del historial

Los listados web ordenan por nombre e ID. El historial ordena por fecha, precisión submilisegundo cuando está disponible e ID. Los enlaces conservan los filtros. La paginación usa desplazamiento y cada página consulta los datos disponibles en ese momento. Si entre dos consultas se inserta, elimina o reordena un registro antes del desplazamiento, una fila puede repetirse o quedar fuera de la navegación. Volver a la primera página refresca la secuencia con los datos actuales.

El historial calcula los totales y extremos sobre todo el período filtrado. El gráfico muestra hasta los 120 reportes más recientes.

## Fotografías de productos con Cloudinary

En el entorno de Cloudinary Free, consulta el **Cloud Name**, la **API Key** y la **API Secret**. Copia esos valores en el archivo local `.env` o como tres variables separadas en **Environment** del servicio de Render.

```dotenv
CLOUDINARY_CLOUD_NAME=tu_cloud_name
CLOUDINARY_API_KEY=tu_api_key
CLOUDINARY_API_SECRET=tu_api_secret
```

El Cloud Name es el nombre del entorno que aparece en la URL de entrega. No pegues la URL de configuración completa ni subas credenciales al repositorio. Render reconstruye el servicio con el nuevo `composer.lock`. Conserva el disco predeterminado y las conexiones SQL y MongoDB existentes. Si en local se había cacheado la configuración, ejecuta `php artisan config:clear` después de actualizar el `.env`.

En el panel, adjunta un JPEG, PNG o WebP de hasta 2 MiB. El servidor firma la subida y MongoDB guarda únicamente la referencia versionada en `imagen_clave`. Editar sin archivo conserva la foto. Reemplazarla sube un recurso nuevo y conserva el anterior. Las fotografías del catálogo son públicas. Una URL conocida puede seguir funcionando después de desactivar el producto.

Si existen productos con fotos antiguas en R2, conserva `R2_URL` con su URL pública HTTPS en el entorno donde se muestran. El respaldo solo sirve para lectura. El panel escribe las nuevas fotos en Cloudinary. Sin una URL pública válida, el producto muestra el icono. La aplicación no migra ni borra objetos de R2.

Para el video, sube una foto a un producto de demostración desde el panel en Render. Muestra el mismo recurso en la biblioteca de Cloudinary y la foto en el catálogo o en la ficha. Mantén fuera de la grabación las pantallas de credenciales. Las pruebas usan un cliente simulado y el replica set temporal del repositorio.
