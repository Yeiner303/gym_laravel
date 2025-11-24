<?php

return [
    'default' => env('DB_CONNECTION', 'mongodb'),

    'connections' => [
        
        'mongodb' => [
        'driver' => 'mongodb',
        'dsn' => env('MONGODB_URI', 'mongodb://localhost:27017'),
        'database' => env('MONGODB_DATABASE', 'quibdo_fitness'),
    ],

        // Mantener MySQL como respaldo (opcional)
        'mysql' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST_MYSQL', '127.0.0.1'),
            'port' => env('DB_PORT_MYSQL', '3306'),
            'database' => env('DB_DATABASE_MYSQL'),
            'username' => env('DB_USERNAME_MYSQL'),
            'password' => env('DB_PASSWORD_MYSQL'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

    ],

    'migrations' => 'migrations',
];