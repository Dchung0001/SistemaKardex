# Instructivo para Subir Sistema Laravel 11 a InfinityFree

Este documento detalla los pasos necesarios para desplegar tu sistema de Kardex (Laravel 11) en el hosting gratuito de **InfinityFree**.

## 1. Preparación Local

Antes de subir los archivos, debemos preparar el proyecto para un entorno de producción.

1.  **Generar el Build de Vite:**
    Asegúrate de que los archivos de CSS y JS estén compilados.
    ```bash
    npm run build
    ```
2.  **Optimizar Composer:**
    Limpia las dependencias de desarrollo y optimiza el autoloader.
    ```bash
    composer install --optimize-autoloader --no-dev
    ```
3.  **Limpiar Caché:**
    ```bash
    php artisan config:clear
    ```

## 2. Preparar el Paquete de Archivos

InfinityFree tiene una estructura donde la carpeta pública es `htdocs`. Para Laravel, recomendamos la siguiente estructura para mayor seguridad:

1.  Crea una carpeta llamada `laravel_core` (puedes ponerle cualquier nombre) en tu computadora.
2.  Mueve **TODOS** los archivos de tu proyecto (excepto la carpeta `public`) dentro de `laravel_core`.
3.  La carpeta `public` de Laravel será la que se convierta en `htdocs` en el servidor.

## 3. Configuración de la Base de Datos

1.  Entra al Panel de Control de InfinityFree (MonstaFTP/cPanel).
2.  Crea una base de datos MySQL.
3.  Anota los datos: **DB_HOST, DB_NAME, DB_USER, DB_PASSWORD**. Nota: El host no suele ser 'localhost', suele ser algo como `sqlXXX.epizy.com`.
4.  Entra a **phpMyAdmin** desde el panel de InfinityFree e importa el archivo `.sql` de tu base de datos local (puedes exportarlo desde tu phpMyAdmin local).

## 4. Subida de Archivos vía FTP

Usa un cliente como **FileZilla** para subir los archivos:

1.  Sube la carpeta `laravel_core` a la raíz de tu cuenta (al mismo nivel que la carpeta `htdocs`).
2.  Entra a tu carpeta `public` local y sube **todo su contenido** (incluyendo el `.htaccess` e `index.php`) directamente dentro de la carpeta `htdocs` del servidor.

## 5. Ajustar el Punto de Entrada (`index.php`)

Como movimos los archivos del núcleo a `laravel_core`, debemos decirle a `htdocs/index.php` dónde encontrarlos.

1.  Abre el archivo `htdocs/index.php` en el servidor.
2.  Busca y modifica las siguientes rutas (aproximadamente líneas 34 y 47):

    ```php
    // Antes:
    require __DIR__.'/../vendor/autoload.php';
    $app = require_once __DIR__.'/../bootstrap/app.php';

    // Ahora:
    require __DIR__.'/../laravel_core/vendor/autoload.php';
    $app = require_once __DIR__.'/../laravel_core/bootstrap/app.php';
    ```

## 6. Configurar el Archivo `.env`

En la carpeta `laravel_core` del servidor, edita el archivo `.env`. Aquí están los valores específicos que debes configurar (basados en tu configuración actual):

```env
APP_NAME=Laravel
APP_ENV=production
APP_KEY=base64:wnbVUT8j2PkjcFZg7Eb29eTNHBTyd3YBu3YJRw/cssw=
APP_DEBUG=false
APP_URL=https://kardexpro.infinityfreeapp.com

# Muy importante para que no haya errores de sesión/CSRF
SANCTUM_STATEFUL_DOMAINS=kardexpro.infinityfreeapp.com
SESSION_DOMAIN=kardexpro.infinityfreeapp.com

# Configuración de Base de Datos para InfinityFree
# Sustituye con los datos que te dio InfinityFree en su panel
DB_CONNECTION=mysql
DB_HOST=sqlXXX.epizy.com  <-- Cámbialo por tu Host de InfinityFree
DB_PORT=3306
DB_DATABASE=if0_xxxxx_kardex_db <-- Tu nombre de DB de InfinityFree
DB_USERNAME=if0_xxxxx <-- Tu usuario de InfinityFree
DB_PASSWORD=tu_password_de_hosting
```

> **Nota:** No olvides cambiar `APP_DEBUG=true` a `false` una vez que compruebes que todo funciona, por seguridad.


## 7. Solución de Problemas Comunes

### Enlace de Almacenamiento (Storage Link)
InfinityFree no permite ejecutar comandos SSH. Para crear el link simbólico de las imágenes:
1.  Crea una ruta temporal en `routes/web.php`:
    ```php
    Route::get('/linkstorage', function () {
        Artisan::call('storage:link');
        return 'Storage link created';
    });
    ```
2.  Visita `tudominio.com/linkstorage` una sola vez y luego borra la ruta.

### Versión de PHP
Asegúrate de que tu cuenta de InfinityFree esté configurada para usar **PHP 8.2** o superior (Laravel 11 lo requiere). Esto se cambia en el panel de control en "PHP Config".

### Problemas con HTTPS
Si usas SSL (Cloudflare o el gratuito de Infinity), añade esto al inicio de `app/Providers/AppServiceProvider.php` en el método `boot`:
```php
use Illuminate\Support\Facades\URL;

if (app()->environment('production')) {
    URL::forceScheme('https');
}
```

---
**Nota Final:** Recuerda que InfinityFree tiene límites de recursos. Si el sistema de Kardex maneja muchos archivos o procesos pesados, podrías experimentar lentitud.
