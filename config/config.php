<?php
/**
 * Configuracion de conexion a la base de datos.
 *
 * Lee primero las variables de entorno (asi se configura en Railway/Render
 * en produccion). Si no existen (por ejemplo, en XAMPP local), usa los
 * valores por defecto de desarrollo.
 */
return [
    'host'     => getenv('DB_HOST')     ?: 'localhost',
    'dbname'   => getenv('DB_NAME')     ?: 'biblioteca',
    'usuario'  => getenv('DB_USER')     ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
    'puerto'   => getenv('DB_PORT')     ?: '3306',
    // En produccion, algunos proveedores (Railway/Render) exigen SSL.
    // Se activa automaticamente si existe la variable DB_SSL=true.
    'ssl'      => filter_var(getenv('DB_SSL') ?: 'false', FILTER_VALIDATE_BOOLEAN),
];
