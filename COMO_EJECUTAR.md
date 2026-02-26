# Cómo ejecutar el backend TripNDrop

Sigue estos pasos en orden.

---

## Paso 0: Instalar lo necesario (solo la primera vez)

En tu PC no están en el PATH **PHP** ni **Composer**. Necesitas instalarlos.

### Opción A – Laragon (recomendada en Windows)
1. Descarga **Laragon** (incluye PHP, MySQL, Composer): https://laragon.org/download/
2. Instala y abre Laragon → **Start All**.
3. Clic derecho en Laragon → **Terminal** (abre una consola con PHP y Composer ya en el PATH).

### Opción B – Instalaciones por separado
1. **PHP 8.1 o 8.2**  
   - https://windows.php.net/download/  
   - Descomprime en `C:\php`, añade `C:\php` al PATH del sistema.
2. **Composer**  
   - https://getcomposer.org/download/  
   - Instala y marca “Add to PATH”.
3. **MySQL** (o XAMPP que trae PHP + MySQL)  
   - https://dev.mysql.com/downloads/installer/ o https://www.apachefriends.org/

Después de instalar, **cierra y vuelve a abrir** la terminal (o CMD/PowerShell) para que reconozca los comandos.

---

## Paso 1: Comprobar que PHP y Composer funcionan

Abre una terminal (CMD o PowerShell) y ejecuta:

```bash
php -v
composer -V
```

Debes ver la versión de PHP (8.1 o superior) y la de Composer. Si no, revisa el PATH o usa la terminal de Laragon.

---

## Paso 2: Ir a la carpeta del proyecto

```bash
cd l:\luiggi\TripNDrop_SourceCode\Backend\tripndrop_backend-development
```

---

## Paso 3: Instalar dependencias

```bash
composer install
```

Espera a que termine (puede tardar un poco).

---

## Paso 4: Generar la clave de la aplicación

```bash
php artisan key:generate
```

---

## Paso 5: Configurar la base de datos

1. Crea una base de datos en MySQL (por ejemplo: `tripndrop`).
2. Abre el archivo **`.env`** en la raíz del proyecto.
3. Ajusta estas líneas con tu MySQL:

```env
DB_DATABASE=tripndrop
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

(Usa el nombre de la BD que creaste y tu usuario/contraseña de MySQL.)

---

## Paso 6: Crear las tablas en la base de datos

```bash
php artisan migrate
```

Si preguntan si quieres crear la base de datos, di que sí.

*(Opcional)* Para cargar datos de prueba (incluido el nombre "TripNDrop" en configuración):

```bash
php artisan db:seed
```

---

## Paso 7: Levantar el servidor

```bash
php artisan serve
```

Verás algo como:

```
Starting Laravel development server: http://127.0.0.1:8000
```

Abre en el navegador: **http://127.0.0.1:8000**

---

## Resumen rápido (cuando ya tengas PHP, Composer y MySQL listos)

```bash
cd l:\luiggi\TripNDrop_SourceCode\Backend\tripndrop_backend-development
composer install
php artisan key:generate
# Configura .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
php artisan migrate
php artisan serve
```

---

## Si algo falla

- **"composer no se reconoce"** → Composer no está en el PATH o no está instalado. Usa la terminal de Laragon o reinstala Composer marcando “Add to PATH”.
- **"php no se reconoce"** → PHP no está en el PATH. Añade la carpeta de PHP al PATH o usa Laragon.
- **Error de conexión a la base de datos** → Revisa que MySQL esté encendido y que en `.env` estén bien `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`.

Cuando tengas PHP y Composer instalados y funcionando, vuelve y te guío con los siguientes comandos si lo necesitas.
