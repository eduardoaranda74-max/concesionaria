# Auto Credit Solutions - Concesionaria Web

Sistema de gestión web para concesionaria de vehículos de lujo, desarrollado con PHP y MySQL.

## Funcionalidades

- **Catálogo público** de vehículos con detalle y galería de imágenes (Lightbox)
- **Panel de administración** protegido por login para gestión de:
  - Vehículos (CRUD)
  - Clientes (CRUD)
  - Pedidos (CRUD)
  - Sugerencias de clientes
- **Formulario de sugerencias** público

## Tecnologías

- PHP 8+
- MySQL
- Bootstrap 5
- Lightbox2
- JavaScript / jQuery

## Instalación local

1. Clonar el repositorio en la carpeta `htdocs` de XAMPP (o similar)
2. Importar `concesionaria.sql` en phpMyAdmin
3. Verificar los datos de conexión en `php/db_connection.php`:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "concesionaria";
   ```
4. Acceder en el navegador: `http://localhost/concesionaria`

## Credenciales de administrador (desarrollo)

- Usuario: `juaanperezadmin`
- Contraseña: ver archivo `juaanperezadmin.php`
