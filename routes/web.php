<?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use Pdo\Mysql;

// Route::get('/', function () {
//     try{
//         DB::connection()->getPdo();
//         echo 'Conexão com a base de dados ' . DB::connection()->getDatabaseName();

//     } catch(\Exception $e) {
//         die('Não foi possível conectar com a base de dados. Erro: ' . $e->getMessage());
//     }
// });

// Route::get('/conection_dynamic', function () {
//     Config::set('database.connections.mysql', [
//         'driver' => 'mysql',
//         'url' => '',
//         'host' => 'mysql',
//         'port' => '3306',
//         'database' => 'laravela',
//         'username' => 'saila',
//         'password' => 'password2a',
//         'unix_socket' => env('DB_SOCKET', ''),
//         'charset' => env('DB_CHARSET', 'utf8mb4'),
//         'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
//         'prefix' => '',
//         'prefix_indexes' => true,
//         'strict' => true,
//         'engine' => null,
//         'options' => extension_loaded('pdo_mysql') ? array_filter([
//             Mysql::ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
//         ]) : [],
//     ]);

//     try{
//         DB::connection()->getPdo();
//         echo 'Conexão com a base de dados sdfas' . DB::connection()->getDatabaseName();

//     } catch(\Exception $e) {
//         die('Não foi possível conectar com a base de dados. Erro: ' . $e->getMessage());
//     }
// });
