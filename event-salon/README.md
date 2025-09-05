
# Sistema de gestión para un salón de eventos

Tecnologías: HTML, Bootstrap 5, CSS, JavaScript, PHP (sin framework), MySQL (phpMyAdmin).

## Estructura
- `/config` Configuración y conexión PDO.
- `/partials` Header/Sidebar/Footer reutilizables (Front y Back).
- `/public` Sitio público y autenticación (inicio, login, registro clientes).
- `/admin` Panel con CRUD por entidad (eventos, clientes, proveedores, finanzas).

## Requisitos
- PHP >= 8.0 con PDO_MySQL habilitado
- MySQL 5.7+ / MariaDB 10+
- Servidor web (Apache recomendado) con `DocumentRoot` apuntando a `/public` o configuración adecuada.

## Instalación rápida
1. Cree una BD y usuario en MySQL. Ej.: BD `salon_eventos`.
2. Importe `sql/schema.sql` desde phpMyAdmin.
3. Copie la carpeta del proyecto al servidor (por ejemplo `htdocs/event-salon`).
4. Edite `config/config.php` con las credenciales de MySQL.
5. (Opcional) Ejecute `public/seed_admin.php` una vez para crear/ajustar el usuario admin por defecto.
6. Acceda a `http://localhost/event-salon/public/`

**Credenciales por defecto (si ejecutó el seeder):**
- Administrador: `admin@salon.com` / `Admin123*`

## Notas
- Se usó un enfoque modular (pseudo framework simple) con helpers para autenticación y control de acceso por rol.
- Los formularios usan Bootstrap 5; JavaScript simple valida campos y confirma eliminaciones.
- Comentarios en cada archivo para ayudar a otros desarrolladores.
