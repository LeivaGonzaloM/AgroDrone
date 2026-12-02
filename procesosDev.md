# Bitacora de desarrollo - AgroDrone

## Objetivo
Construir un MVP simple de gestion agricola con drones usando Symfony, Doctrine y EasyAdmin. El sistema funciona dentro de `/admin` y solo permite acceso a usuarios autenticados.

## 1. Reinicio limpio del proyecto
- Comando/accion: `git reset --hard 1c56484` y `git clean -fd`; luego se restauro la linea `DATABASE_URL` del `.env` original.
- Porque: la implementacion anterior presentaba un problema de login (recargaba la pagina sin autenticar) y se pidio rehacer el proyecto con comandos basicos, de forma mas simple.
- Para que: partir desde una base limpia, conservando la base de datos configurada en `.env`.

## 2. Verificacion de requisitos e instalacion de librerias
- Comandos:
  - `symfony check:requirements`
  - `composer require symfony/webapp-pack --no-interaction`
  - `composer require symfony/orm-pack symfony/security-bundle symfony/maker-bundle symfony/twig-bundle symfony/form symfony/validator symfony/asset-mapper phpoffice/phpspreadsheet dompdf/dompdf easycorp/easyadmin-bundle --no-interaction`
- Porque: se pidio seguir la secuencia basica de instalacion y asegurar todas las dependencias necesarias para web, seguridad, ORM, EasyAdmin y exportacion.
- Para que: tener el entorno y paquetes listos antes de generar entidades y panel.

## 3. Preparacion de base de datos y carpeta de archivos
- Comandos:
  - `mkdir -p public/uploads`
  - `php bin/console doctrine:database:drop --force --if-exists`
  - `php bin/console doctrine:database:create`
- Porque: se necesitaba una base limpia para evitar conflictos con el esquema anterior y la carpeta `public/uploads` es requerida para adjuntos.
- Para que: migrar desde cero y guardar archivos de forma correcta.

## 4. Creacion de entidades
- Comandos:
  - `php bin/console make:user User --is-entity --identity-property-name=email --with-password --no-interaction`
  - `php bin/console make:entity ... --no-interaction` para User (campos extra), Establecimiento, Parcela, Insumo, Dron, Mision, Mantenimiento, Archivo y LogEvento.
- Ajustes minimos necesarios:
  - Se mantuvieron fechas como `datetime` (`DateTime`) segun el MER, no `datetime_immutable`. Se corrigio la implementacion anterior porque usaba `DateTimeImmutable` y causaba errores de mapeo/hidratacion.
  - Se agregaron `__toString()` para relaciones en EasyAdmin.
  - Se agrego validacion en `Archivo` para exigir mision o dron.
  - Se agregaron constantes de estados/tipos para usar opciones simples en formularios.
- Porque: el modelo y los tipos deben respetar el enunciado/MER y funcionar con EasyAdmin sin complejidad.
- Para que: tener un esquema simple, coherente y funcional.

## 5. Autenticacion, registro y acceso
- Comandos:
  - `php bin/console make:security:form-login --controller-name=SecurityController --firewall-name=main --user-class=App\\Entity\\User --username-field=email --logout --no-interaction`
  - `php bin/console make:registration-form --user-class=App\\Entity\\User --username-field=email --password-field=password --unique-entity --redirect-route=app_login --no-interaction`
- Ajustes manuales minimos:
  - Se completo `APP_SECRET` en `.env` (estaba vacio). Esto era importante para sesiones/CSRF.
  - `security.yaml`: acceso publico a `/login` y `/register`, `/admin` protegido por `ROLE_USER`, login redirige a `admin`, logout redirige a `app_login`.
  - Se agrego jerarquia de roles: `ROLE_ADMIN -> ROLE_SUPERVISOR -> ROLE_USER` y `ROLE_PILOTO -> ROLE_USER`.
  - Se creo `HomeController` para redirigir `/` segun sesion.
  - Se estilizaron login y registro con una apariencia simple de campo/drones.
- Porque: el login recargaba sin autenticar en la prueba anterior; ademas el sistema debe exigir usuarios registrados y tener flujo claro.
- Para que: permitir ingreso real al panel y cumplir las reglas de acceso.

## 6. Dashboard y CRUDs EasyAdmin
- Comandos:
  - `php bin/console make:admin:dashboard --no-interaction`
  - `php bin/console make:admin:crud "App\\Entity\\..." --no-interaction` para todas las entidades.
- Ajustes:
  - Dashboard redirige con `AdminUrlGenerator` al CRUD correcto segun rol.
  - Menu usa `MenuItem::linkTo(...)` (API de EasyAdmin 5), no `linkToCrud`.
  - Permisos: Admin ve todo; Piloto ve Misiones/Archivos/Mantenimientos y solo crea/ver; Supervisor idem pero puede editar y exportar; nadie excepto Admin elimina.
  - Exportacion PDF/Excel en Misiones, Archivos y Mantenimientos con Dompdf y PhpSpreadsheet.
- Porque: se pidio control por rol, panel en `/admin` y exportacion para supervisor.
- Para que: cumplir el comportamiento solicitado con la configuracion mas simple posible.

## 7. Migraciones, fixtures y validacion
- Comandos:
  - `php bin/console make:migration --no-interaction`
  - `php bin/console doctrine:migrations:migrate --no-interaction`
  - `php bin/console doctrine:fixtures:load --no-interaction`
  - `php bin/console lint:container`
  - `php bin/console lint:twig templates`
  - `php bin/console lint:yaml config`
- Prueba funcional rapida:
  - Se ejecuto un login programatico con `KernelBrowser` sobre el kernel de Symfony. Resultado: login de admin redirige a `/admin/user` (HTTP 200 tras seguir redirecciones) y piloto a `/admin/mision`.
- Porque: era necesario confirmar que el esquema, datos de prueba y autenticacion funcionan realmente.
- Para que: entregar un MVP listo para probar.

## Credenciales de prueba
- Administrador: `admin@agrodrone.test` / `admin123`
- Piloto: `piloto@agrodrone.test` / `piloto123`
- Supervisor: `supervisor@agrodrone.test` / `supervisor123`
