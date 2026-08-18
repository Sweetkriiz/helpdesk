# HelpDesk

Aplicación web desarrollada con **Laravel y MariaDB** para registrar y administrar solicitudes básicas de soporte técnico.

## Requisitos

* PHP
* Composer
* Laravel
* MariaDB

## 1. Clonar el proyecto

```bash
git clone https://github.com/Sweetkriiz/helpdesk.git helpdesk
```

Entrar al proyecto:

```bash
cd helpdesk
```

## 2. Instalar dependencias

```bash
composer install
```

## 3. Configurar Laravel

Crear el archivo `.env` a partir del archivo de ejemplo:

```bash
cp .env.example .env
```

Generar la clave de la aplicación:

```bash
php artisan key:generate
```

## 4. Crear la base de datos

Ingresar a MariaDB:

```bash
sudo mysql
```

Crear la base de datos:

```sql
CREATE DATABASE helpdesk;
```

Luego salir de MariaDB:

```sql
exit
```

## 5. Configurar la conexión a MariaDB

Editar el archivo `.env` y configurar los datos de conexión:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=helpdesk
DB_USERNAME=USUARIO
DB_PASSWORD=CONTRASEÑA
```

El usuario y contraseña deben corresponder a un usuario de MariaDB con permisos sobre la base de datos `helpdesk`.

## 6. Crear las tablas y cargar los datos iniciales

Ejecutar:

```bash
php artisan migrate:fresh --seed
```

Este comando crea las tablas mediante las migraciones de Laravel y carga las categorías iniciales:

* Hardware
* Software
* Redes
* Accesos

Las tablas principales de la aplicación son:

* `categories`
* `support_requests`

## 7. Ejecutar la aplicación

Para una prueba rápida se puede utilizar:

```bash
php artisan serve
```

En el entorno utilizado durante el desarrollo, la aplicación fue servida mediante Apache desde la carpeta:

```text
/home/vagrant/sites/helpdesk/public
```

y se accedió mediante:

```text
http://helpdesk.local
```

## 8. Probar las funcionalidades

### Consultar solicitudes

La pantalla principal muestra todas las solicitudes registradas con:

* ID
* Título
* Categoría
* Estado
* Fecha de creación
* Acciones disponibles

### Crear una solicitud

1. Presionar **Nueva solicitud**.
2. Completar:

   * Título.
   * Descripción.
   * Categoría.
   * Estado.
3. Presionar **Guardar**.

### Editar una solicitud

1. Presionar **Editar** en una solicitud registrada.
2. Modificar los datos necesarios.
3. Presionar **Actualizar**.

### Eliminar una solicitud

Presionar **Eliminar** en una solicitud registrada.

### Filtrar solicitudes

En la pantalla principal seleccionar uno de los estados:

* Pendiente
* En progreso
* Resuelta

Luego presionar **Filtrar**.

### Comprobar validaciones

Intentar registrar una solicitud dejando campos vacíos.

Laravel impedirá guardar la solicitud y mostrará los errores de validación correspondientes.

## 9. Verificar las rutas

Las rutas de la aplicación pueden comprobarse con:

```bash
php artisan route:list
```

## Estructura principal

```text
app/
├── Http/
│   └── Controllers/
│       └── SupportRequestController.php
└── Models/
    ├── Category.php
    └── SupportRequest.php

database/
├── migrations/
│   ├── create_categories_table.php
│   └── create_support_requests_table.php
└── seeders/
    └── CategorySeeder.php

resources/
└── views/
    └── requests/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php

routes/
└── web.php
```

## Funcionalidades implementadas

* Listado de solicitudes.
* Registro de solicitudes.
* Edición de solicitudes.
* Eliminación de solicitudes.
* Filtro por estado mediante Eloquent.
* Validación de formularios.
* Relación uno a muchos entre categorías y solicitudes.
* Protección CSRF.
* Migraciones de Laravel.
* Seeder de categorías.
