# SupernaturaList

Enciclopedia y bestiario web de criaturas, demonios, ángeles y entidades de la serie **Supernatural**, actualizado a **Laravel 13**, **PHP 8.3+**, **Blade**, **Vite** y **Tailwind CSS v4**.

## Stack Tecnológico

- **Backend:** PHP 8.3+ · Laravel 13 · Laravel Fortify (autenticación oficial)
- **Frontend:** Blade · Vite 8 · Tailwind CSS v4 (`@tailwindcss/typography`) · JavaScript nativo (sin jQuery ni CKEditor legacy)
- **Contenido:** Editor Markdown con vista previa en vivo y sanitización estricta en servidor (`html_input => 'strip'`, `allow_unsafe_links => false`)
- **Calidad:** PHPUnit 12 · Laravel Pint · GitHub Actions CI

## Funcionalidades Principales

- **Bestiario público:** listado paginado con búsqueda por texto y filtros por categoría, temporada y nivel de peligro, además de fichas detalladas y criaturas relacionadas.
- **Control de acceso por roles:**
  - **Administrador (`admin`):** gestiona categorías, temporadas y todas las criaturas.
  - **Colaborador (`editor`):** crea y administra únicamente sus propias fichas de criaturas.
- **Gestión segura de imágenes:** validación estricta de tipo MIME y tamaño (`jpg`, `jpeg`, `png`, `webp`, máx. 2 MB) con almacenamiento en `Storage::disk('public')` y limpieza automática al reemplazar o eliminar registros.

## Instalación Local

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Para desarrollo local:

```bash
php artisan serve
npm run dev
```

### Cuentas generadas por el seeder local (`SupernaturalSeeder`)

Solo para entornos de desarrollo local tras ejecutar `php artisan migrate --seed`:

- **Administrador:** `admin@supernaturalist.local` / `password`
- **Colaborador:** `cazador@supernaturalist.local` / `password`

## Pruebas y Calidad de Código

```bash
vendor/bin/pint --test
php artisan test
```
