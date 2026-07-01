<?php

return [

    /*
    |--------------------------------------------------------------------------
    | PDO Fetch Style
    |--------------------------------------------------------------------------
    |
    | By default, database results will be returned as instances of the PHP
    | stdClass object; however, you may desire to retrieve records in an
    | array format for simplicity. Here you can tweak the fetch style.
    |
    */

    'fetch' => PDO::FETCH_CLASS,

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => env('DB_CONNECTION', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'database' => database_path('database.sqlite'),
            'prefix' => '',
        ],

        'mysql' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', 'localhost'),
            'database' => env('DB_DATABASE', 'forge'),
            'port' => env('DB_PORT', '3306'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'biblioteca' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST_BIBLIOTECA', 'localhost'),
            'database' => env('DB_DATABASE_BIBLIOTECA', 'forge'),
            'port' => env('DB_PORT_BIBLIOTECA', '3306'),
            'username' => env('DB_USERNAME_BIBLIOTECA', 'forge'),
            'password' => env('DB_PASSWORD_BIBLIOTECA', ''),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'tesoreria' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST_TESORERIA', 'localhost'),
            'database' => env('DB_DATABASE_TESORERIA', 'forge'),
            'port' => env('DB_PORT_TESORERIA', '3306'),
            'username' => env('DB_USERNAME_TESORERIA', 'forge'),
            'password' => env('DB_PASSWORD_TESORERIA', ''),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'host' => env('DB_HOST_SVA', 'localhost'),
            'port' => env('DB_PORT_SVA', '5432'),
            'database' => env('DB_DATABASE_SVA', 'forge'),
            'username' => env('DB_USERNAME_SVA', 'forge'),
            'password' => env('DB_PASSWORD_SVA', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'schema' => 'public',
        ],

        'posgrado' => [
            'driver' => 'pgsql',
            'host' => env('DB_HOST_PG', 'localhost'),
            'port' => env('DB_PORT_PG', '5432'),
            'database' => env('DB_DATABASE_PG', 'forge'),
            'username' => env('DB_USERNAME_PG', 'forge'),
            'password' => env('DB_PASSWORD_PG', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'schema' => 'app',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'host' => env('DB_HOST_MSSQL', 'localhost'),
            'database' => env('DB_DATABASE_MSSQL', 'forge'),
            'username' => env('DB_USERNAME_MSSQL', 'forge'),
            'password' => env('DB_PASSWORD_MSSQL', ''),
            'port' => '1433',
            //  'collation' => 'Modern_Spanish_CI_AS',
            'charset' => 'utf8',
            // 'charset' => 'latin1',
            'prefix' => '',
        ],
        'barranca' => [
            'driver' => 'sqlsrv',
            'host' => env('DB_HOST_MSSQL', 'localhost'),
            'database' => env('DB_DATABASE_MSSQL_BARRANCA', 'forge'),
            'username' => env('DB_USERNAME_MSSQL', 'forge'),
            'password' => env('DB_PASSWORD_MSSQL', ''),
            'port' => '1433',
            //  'collation' => 'Modern_Spanish_CI_AS',
            'charset' => 'utf8',
            // 'charset' => 'latin1',
            'prefix' => '',
        ],
        'sqlsrv_cap' => [
            'driver' => 'sqlsrv',
            'host' => env('DB_HOST2_MSSQL', 'localhost'),
            'database' => env('DB_DATABASE2_MSSQL', 'forge'),
            'username' => env('DB_USERNAME2_MSSQL', 'forge'),
            'password' => env('DB_PASSWORD2_MSSQL', ''),
            //  'collation' => 'Modern_Spanish_CI_AS',
            'charset' => 'utf8',
            // 'charset' => 'latin1',
            'prefix' => '',
        ],


        /* Integracion V1 **/
        'admision' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST_INTEGRACION', 'localhost'),
            'database' => env('DB_DATABASE_INTEGRACION_ADMISION', 'forge'),
            'username' => env('DB_USERNAME_INTEGRACION', 'forge'),
            'password' => env('DB_PASSWORD_INTEGRACION', ''),
            'port' => env('DB_PORT_INTEGRACION', '3306'),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null
        ],
        'egresados' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST_INTEGRACION', 'localhost'),
            'database' => env('DB_DATABASE_INTEGRACION_EGRESADOS', 'forge'),
            'username' => env('DB_USERNAME_INTEGRACION', 'forge'),
            'password' => env('DB_PASSWORD_INTEGRACION', ''),
            'port' => env('DB_PORT_INTEGRACION', '3306'),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null
        ],
        'comedor' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST_INTEGRACION', 'localhost'),
            'database' => env('DB_DATABASE_INTEGRACION_COMEDOR', 'forge'),
            'username' => env('DB_USERNAME_INTEGRACION', 'forge'),
            'password' => env('DB_PASSWORD_INTEGRACION', ''),
            'port' => env('DB_PORT_INTEGRACION', '3306'),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null
        ],
        'dbu' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST_INTEGRACION', 'localhost'),
            'database' => env('DB_DATABASE_INTEGRACION_DBU', 'forge'),
            'username' => env('DB_USERNAME_INTEGRACION', 'forge'),
            'password' => env('DB_PASSWORD_INTEGRACION', ''),
            'port' => env('DB_PORT_INTEGRACION', '3306'),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null
        ],
        'api_biblioteca' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST_API_BIBLIOTECA', 'localhost'),
            'database' => env('DB_DATABASE_API_BIBLIOTECA', 'forge'),
            'username' => env('DB_USERNAME_API_BIBLIOTECA', 'forge'),
            'password' => env('DB_PASSWORD_API_BIBLIOTECA', ''),
            'port' => env('DB_PORT_API_BIBLIOTECA', '3306'),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer set of commands than a typical key-value systems
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
    */

    'redis' => [

        'cluster' => false,

        'default' => [
            'host' => env('REDIS_HOST', 'localhost'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', 6379),
            'database' => 0,
        ],

    ],

];
