# AgroDrone

MVP de gestion agricola con drones desarrollado con Symfony 8, Doctrine ORM y EasyAdmin.

## Requisitos

- PHP 8.4+
- Composer
- MySQL/MariaDB
- Extensiones PHP: `ctype`, `iconv`, `pdo_mysql`, `xml`, `mbstring`, `intl`, `gd`

## Instalacion rapida

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/LeivaGonzaloM/AgroDrone.git
   cd agro_drone
   ```
2. Instalar dependencias:
   ```bash
   composer install
   ```
3. Configurar entorno local:
   - Editar `.env` y ajustar `DATABASE_URL` con usuario, contrasena, host, puerto y version de tu MySQL/MariaDB.
   - Verificar que `APP_SECRET` tenga un valor (ya viene uno por defecto para desarrollo; puedes cambiarlo).
   - Opcional: usar `.env.local` para sobreescrituras locales (no se commitea).
4. Crear base de datos y ejecutar migraciones:
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```
5. Cargar datos de prueba (opcional):
   ```bash
   php bin/console doctrine:fixtures:load
   ```
6. Iniciar servidor:
   ```bash
   symfony serve -d
   # o
   php -S 127.0.0.1:8000 -t public
   ```

## Usuarios de prueba (fixtures)

- Admin: `admin@agrodrone.test` / `admin123`
- Piloto: `piloto@agrodrone.test` / `piloto123`
- Supervisor: `supervisor@agrodrone.test` / `supervisor123`

## Roles

- `ROLE_ADMIN`: acceso completo, exportacion en todas las entidades.
- `ROLE_SUPERVISOR`: Misiones, Archivos, Mantenimientos (ver/crear/editar/exportar PDF y Excel, sin eliminar).
- `ROLE_PILOTO`: Misiones, Archivos, Mantenimientos (ver/crear).
- Usuario nuevo sin rol operativo: solo ve mensaje para solicitar rol.

## Estructura funcional

- `/` redirige al flujo de login/admin.
- `/login` inicio de sesion.
- `/register` registro de usuarios.
- `/admin` panel EasyAdmin.

## Documentacion

- `instalacion_agrodrone.txt`: guia de instalacion detallada.
- `procesosDev.md`: registro de procesos de desarrollo.
