# notas-app

Aplicación web para gestionar apuntes y recordatorios personales, desarrollada con **Laravel 13**.  
Permite crear, leer, actualizar y eliminar notas (CRUD completo) con categorías y la opción de fijar notas como favoritas.

Proyecto desarrollado como **Práctica N° 4** de la materia INF560 — Desarrollo Web Backend  
— Gestión 2026.

---

## Requisitos previos

- PHP 8.2 o superior
- Composer
- PostgreSQL 14 o superior

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/Remmy002/notas-app.git
cd notas-app
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar la base de datos

Abre el archivo `.env` y ajusta las credenciales de PostgreSQL:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=tu_base_de_Datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

Crea la base de datos en PostgreSQL:

```sql
CREATE DATABASE nombre_de_la_base_de_datos;
```

### 5. Ejecutar migraciones y datos de prueba

```bash
php artisan migrate --seed
```

Esto crea la tabla `notas` e inserta 20 notas de prueba automáticamente.

### 6. Arrancar el servidor de desarrollo

```bash
php artisan serve
```

Abre el navegador en: [http://localhost:8000](http://localhost:8000)

---

## Estructura del CRUD

| Verbo HTTP | Ruta                 | Descripción                              |
|------------|----------------------|------------------------------------------|
| GET        | `/notas`             | Listar todas las notas (fijadas primero) |
| GET        | `/notas/create`      | Mostrar formulario de creación           |
| POST       | `/notas`             | Validar y guardar una nota nueva         |
| GET        | `/notas/{nota}`      | Mostrar el detalle de una nota           |
| GET        | `/notas/{nota}/edit` | Mostrar formulario de edición            |
| PUT        | `/notas/{nota}`      | Validar y actualizar la nota             |
| DELETE     | `/notas/{nota}`      | Eliminar la nota                         |

---

## Modelo de datos

| Campo        | Tipo        | Descripción                                |
|--------------|-------------|--------------------------------------------|
| `id`         | bigint (PK) | Autoincremental                            |
| `titulo`     | string(120) | Obligatorio, máximo 120 caracteres         |
| `contenido`  | text        | Obligatorio                                |
| `categoria`  | string(40)  | Uno de: Personal, Trabajo, Estudio, Ideas  |
| `fijada`     | boolean     | Por defecto `false`                        |
| `created_at` | timestamp   | Gestionado por Eloquent                    |
| `updated_at` | timestamp   | Gestionado por Eloquent                    |

---

## Capturas de pantalla

### Listado de notas
![Listado de notas](docs/screenshots/01-listado.png)

### Detalle de una nota
![Detalle de nota](docs/screenshots/02-detalle.png)

### Crear nueva nota
![Formulario de creación](docs/screenshots/03-crear.png)

### Editar nota
![Formulario de edición](docs/screenshots/04-editar.png)

### Validación de formulario
![Mensajes de validación](docs/screenshots/05-validacion.png)

---

## Comandos útiles

```bash
# Resetear base de datos y volver a sembrar
php artisan migrate:fresh --seed

# Ver todas las rutas registradas
php artisan route:list --except-vendor

# Abrir consola interactiva
php artisan tinker
```