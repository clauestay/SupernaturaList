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

## Despliegue Gratuito (Render + Neon/Supabase)

El repositorio incluye [Dockerfile](Dockerfile), [docker/entrypoint.sh](docker/entrypoint.sh) y [render.yaml](render.yaml) listos para desplegar gratis en **Render**:

1. Crea una base de datos PostgreSQL gratuita en **Neon** o **Supabase** y copia su cadena de conexión (`postgresql://...`).
2. En **Render**, crea un nuevo **Blueprint** (o **Web Service → Docker**) conectado a este repositorio.
3. Configura las variables de entorno pendientes:
   - `DB_URL`: cadena de conexión de Neon/Supabase.
   - `APP_URL`: la URL pública asignada por Render (ej. `https://supernaturalist.onrender.com`).
   - *(Opcional, solo para el primer despliegue)* `SEED_DATABASE=true` para cargar las categorías, temporadas y criaturas de ejemplo; luego cámbiala a `false`.

> **Nota:** en el plan gratuito de Render el servicio entra en reposo tras 15 minutos sin tráfico (~1 min en despertar) y el disco local es efímero. Para imágenes subidas persistentes, configura un bucket compatible con S3 (ej. Cloudflare R2).

## Importar Criaturas desde Supernatural Wiki (Fandom ES)

El proyecto incluye un comando Artisan que consulta la API pública de **Supernatural Wiki en español** (`https://supernatural.fandom.com/es/api.php`) para importar resúmenes, categorías e imágenes:

```bash
# Importar la lista curada de criaturas y personajes icónicos
php artisan supernatural:import

# Simular sin guardar cambios
php artisan supernatural:import --dry-run

# Importar títulos específicos
php artisan supernatural:import --titles="Vampiro,Licántropo,Djinn" --category="Monstruos"

# Importar desde una categoría de Fandom ES (como borradores)
php artisan supernatural:import --fandom-category="Demonios" --category="Demonios" --limit=10 --draft
```
