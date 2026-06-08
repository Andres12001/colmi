# Colmi CV

Plataforma SaaS para crear, editar y descargar currículums profesionales con asistencia de IA. Construida con Laravel, Blade y Tailwind CSS.

## Requisitos

| Herramienta | Versión mínima |
|---|---|
| PHP | 8.2+ |
| Composer | 2.x |
| Node.js | 18+ |
| NPM | 9+ |
| Base de datos | SQLite (por defecto) o MySQL 8+ |

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/Andres12001/colmi.git
cd colmi
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias JS

```bash
npm install
```

### 4. Configurar el entorno

```bash
# Windows (PowerShell)
Copy-Item .env.example .env

# Mac / Linux
cp .env.example .env
```

Luego genera la clave de la aplicación:

```bash
php artisan key:generate
```

### 5. Configurar la base de datos

**Opción A — SQLite (más fácil, sin instalar nada extra):**

```bash
# Windows (PowerShell)
New-Item -ItemType File database/database.sqlite

# Mac / Linux
touch database/database.sqlite
```

Asegúrate de que en `.env` quede:

```env
DB_CONNECTION=sqlite
```

**Opción B — MySQL:**

Crea una base de datos en MySQL y configura `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=colmi
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### 6. Ejecutar migraciones

```bash
php artisan migrate
```

### 7. Crear el enlace de storage

```bash
php artisan storage:link
```

### 8. Compilar assets

```bash
# Desarrollo
npm run dev

# Producción
npm run build
```

### 9. Levantar el servidor

```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`.

---

## Variables de entorno requeridas

Después de copiar `.env.example`, configura las siguientes variables según los servicios que uses:

### IA (DeepSeek) — requerido para análisis de CV y chatbot

```env
DEEPSEEK_API_KEY=sk-...
DEEPSEEK_IA_KEY=sk-...
```

### Pagos con PayPal (opcional)

```env
PAYPAL_CLIENT_ID=...
PAYPAL_CLIENT_SECRET=...
PAYPAL_MODE=sandbox   # cambiar a "live" en producción
```

### Pagos con MercadoPago (opcional)

```env
MERCADOPAGO_ACCESS_TOKEN=...
MERCADOPAGO_PUBLIC_KEY=...
MERCADOPAGO_CLIENT_ID=...
MERCADOPAGO_CLIENT_SECRET=...
MERCADOPAGO_CURRENCY=CLP
MERCADOPAGO_SANDBOX=true
```

### Email (opcional, para notificaciones)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.ejemplo.com
MAIL_PORT=587
MAIL_USERNAME=tu@email.com
MAIL_PASSWORD=tu_password
MAIL_FROM_ADDRESS=tu@email.com
MAIL_FROM_NAME="Colmi CV"
```

> Sin configurar el mail, los emails se registran en el log (`storage/logs/laravel.log`), lo cual funciona para desarrollo.

---

## Comandos útiles

```bash
# Limpiar cachés
php artisan optimize:clear

# Ejecutar colas de trabajo (suscripciones, etc.)
php artisan queue:work

# Expirar suscripciones vencidas (programar en cron en producción)
php artisan schedule:run
```

---

## Notas por sistema operativo

### Windows

- Se recomienda usar [Laravel Herd](https://herd.laravel.com/) o [XAMPP](https://www.apachefriends.org/) para tener PHP y MySQL listos.
- Si usas PowerShell y ves errores con rutas que tienen espacios, ejecuta los comandos desde la carpeta del proyecto o usa comillas dobles en la ruta.

### Mac

- Se recomienda instalar PHP y Composer vía [Homebrew](https://brew.sh/):
  ```bash
  brew install php composer node
  ```
- También puedes usar [Laravel Herd](https://herd.laravel.com/) para Mac.

---

## Licencia

MIT
