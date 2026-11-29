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
