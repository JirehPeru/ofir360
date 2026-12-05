# Ofir360 — Sistema de gestión y punto de venta para minimarkets

Ofir360 es un sistema web para minimarkets que reúne en un solo lugar el punto de venta, el inventario, las compras a proveedores, los clientes, la caja con arqueo por turno, los reportes y las copias de seguridad. Funciona en la red local del negocio, sin necesidad de internet.

Proyecto del curso **Ingeniería de Software I** — Escuela Profesional de Ingeniería Estadística e Informática, Universidad Nacional del Altiplano - Puno (2026).
Docente: Dr. Milton Antonio López Cueva.

## Integrantes

| Apellidos y nombres | Código |
|---|---|
| Fontanil Barrera, Carlos Paolo | 161578 |
| Cordova Apaza, Adelmi | 230850 |
| Hualla Esperilla, Abigahid Mayumi | 200564 |
| Cutipa Juli, Franklin Andrés | 236317 |

## Tecnologías

- Laravel 11 (PHP 8.2 o superior), patrón Modelo–Vista–Controlador
- MySQL / MariaDB (base de datos `tpv_minimarket`, 22 tablas)
- Blade, Tailwind CSS 3.4, Alpine.js 3.17 y Chart.js 4.5 (incluidos en `public/assets`, no usan CDN)

## Módulos y roles

| Rol | Acceso |
|---|---|
| Administrador | Todo el sistema, más configuración, usuarios y roles, y copias de seguridad |
| Gerente | Productos, ventas, compras, clientes, proveedores, caja, reportes y promociones |
| Cajero | Punto de venta, ventas, caja y clientes |
| Almacenero | Productos, compras, proveedores y reportes |

## Requisitos

- [XAMPP](https://www.apachefriends.org/) con PHP 8.2 o superior y MySQL/MariaDB (o Laragon)
- [Composer](https://getcomposer.org/)
- Git (para clonar el repositorio)

## Instalación y ejecución

1. Inicie **Apache** y **MySQL** en el panel de XAMPP.
2. Clone el repositorio dentro de `C:\xampp\htdocs` y entre a la carpeta:
   ```bash
   cd C:\xampp\htdocs
   git clone <URL-del-repositorio> tvp-minimarket
   cd tvp-minimarket
   ```
3. Instale las dependencias de PHP:
   ```bash
   composer install
   ```
4. Cree el archivo de configuración y genere la clave de la aplicación:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Por defecto se conecta a la base `tpv_minimarket` con el usuario `root` sin contraseña. Si su MySQL tiene contraseña, cámbiela en `DB_PASSWORD` del archivo `.env`.
5. Cree la base de datos con el script incluido (elija una opción):
   - **phpMyAdmin:** abra `http://localhost/phpmyadmin`, pestaña **Importar**, elija `database/install.sql` y pulse **Importar**. El script crea la base `tpv_minimarket`, sus tablas y los datos de demostración.
   - **Consola:**
     ```bash
     C:\xampp\mysql\bin\mysql -u root < database\install.sql
     ```
   - **Migraciones de Laravel** (crea primero una base vacía `tpv_minimarket`):
     ```bash
     php artisan migrate --seed
     ```
6. Inicie el servidor y abra el sistema en el navegador:
   ```bash
   php artisan serve
   ```
   Dirección: **http://127.0.0.1:8000**

También puede ejecutar `INSTALAR.bat`, que hace los pasos 3 a 5 de forma automática.

## Script de la base de datos

`database/install.sql` crea la base de datos `tpv_minimarket` con sus 22 tablas, claves primarias, claves foráneas y datos de demostración: 4 roles, 4 usuarios de prueba, los datos de la empresa, la configuración, 12 categorías, 2 cajas, 4 proveedores y 33 productos.

## Credenciales de prueba

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `admin123` |
| Gerente | `gerente` | `gerente123` |
| Cajero | `cajero` | `cajero123` |
| Almacenero | `almacenero` | `almacenero123` |

También se puede ingresar con el correo del usuario (por ejemplo `admin@tpvminimarket.com`). Cambie estas contraseñas desde **Usuarios y roles** antes de usar el sistema en un negocio real.

## Primer uso

1. Ingrese como `admin`.
2. Para vender, abra un turno en **Caja** (elija la caja y el monto inicial) y luego entre a **Punto de venta**.
3. Los datos de la empresa que salen en el ticket se cambian en **Configuración**.

## Estructura principal

```
app/Http/Controllers/   Controladores de cada módulo (Auth/LoginController para el inicio de sesión)
app/Http/Middleware/    Control de acceso por rol y permiso
app/Models/             Modelos Eloquent
database/install.sql    Script de la base de datos
database/migrations/    Migraciones
database/seeders/       Datos de demostración
resources/views/        Vistas Blade de cada módulo
routes/web.php          Rutas del sistema
public/                 Punto de entrada (index.php) y recursos (CSS, JS, fuentes)
```
