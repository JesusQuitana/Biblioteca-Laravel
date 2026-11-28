<div align="center">
  <h1>Proyecto de biblioteca en Laravel/PHP</h1>
</div>

## Descripción

El siguiente proyecto trata sobre una pequeña aplicacion de biblioteca virtual donde los usuarios que ingresen podran ver el listado de libros y filtrarlos segun la categoria de libros que quiera ver, adicional el usuario podra gestionar los registros existente con todas las operaciones del CRUD("CREATE", "READ", "UPDATE", "DELETE"), a su vez, el usuario podra hacer las mismas gestiones pero con las categorias de Libros.

El archivo fue creado usando el Framework de Laravel y el gestor de base de datos MySQL, para ejecutar el proyecto debemos seguir los siguiente pasos:

## Instalación y ejecución

1. Instalar PHP 8.3, MySQL y Composer.
2. Crear DataBase "library_laravel".
3. Clonar el repositorio desde GitHub.
4. Una vez en la carpeta, instalar dependencias de Laravel/PHP:

   ```bash
   composer install
   ```

5. Configurar el archivo ".env" y generar clave de aplicacion:
   - Copia el archivo ".env.example" y renombralo como ".env".
   - Usar comando "php artisan key:generate" para generar clave de aplicación.
   - Una vez generada la clave y el archivo ".env" configuraremos los datos de la base de datos(DB_CONNECTION=mysql, DB_HOST="host_mysql", DB_PORT="puerto_mysql", DB_DATABASE=library_laravel, DB_USERNAME="usuario_base_datos", DB_PASSWORD="clave_base_datos"), las configuraciones iniciales son DB_CONNECTION=mysql y DB_DATABASE=library_laravel, las demas variables se tomaron por defecto sin embargo se debe asignar los valores que se tiene configurado en su maquina en su instalacion local.

   ```env
   DB_CONNECTION=mysql
   DB_HOST="host_mysql"
   DB_PORT="puerto_mysql"
   DB_DATABASE=library_laravel
   DB_USERNAME="usuario_base_datos"
   DB_PASSWORD="clave_base_datos"
   ```
6. Ejecutar migraciones y seeders:

   ```bash
   php artisan migrate --seed
   ```

7. Arranque del servidor:

   ```bash
   php artisan serve
   ```

La aplicacion se creo siguiendo el estandar para desarrollo de aplicaciones en laravel, permitiendo una mejor lectura y mantenimiento de código.
