<?php
defined('BASEPATH') or exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

/*
 * Semua konfigurasi database dibaca dari environment variable.
 * Set variabel ini di Coolify / Docker Compose / .env.
 * Jangan pernah hard-code credential di sini!
 *
 * Variabel yang dibutuhkan:
 *   DB_HOST  — hostname atau IP:port (contoh: mysql-service:3306)
 *   DB_USER  — username database
 *   DB_PASS  — password database
 *   DB_NAME  — nama database
 */

// Baca dari .env (via vlucas/phpdotenv yang sudah di-load di config.php)
// atau dari environment variable sistem (Docker / server)
$db_host = getenv('DB_HOST') ?: $_ENV['DB_HOST'] ?? 'localhost';
$db_user = getenv('DB_USER') ?: $_ENV['DB_USER'] ?? 'root';
$db_pass = getenv('DB_PASS') ?: $_ENV['DB_PASS'] ?? '';
$db_name = getenv('DB_NAME') ?: $_ENV['DB_NAME'] ?? 'db_erp';

$db['default'] = array(
    'dsn'          => '',
    'hostname'     => $db_host,
    'username'     => $db_user,
    'password'     => $db_pass,
    'database'     => $db_name,
    'dbdriver'     => 'mysqli',
    'dbprefix'     => '',
    'pconnect'     => FALSE,
    'db_debug'     => (ENVIRONMENT !== 'production'),
    'cache_on'     => FALSE,
    'cachedir'     => '',
    'char_set'     => 'utf8mb4',
    'dbcollat'     => 'utf8mb4_general_ci',
    'swap_pre'     => '',
    'encrypt'      => FALSE,
    'compress'     => FALSE,
    'stricton'     => FALSE,
    'failover'     => array(),
    'save_queries' => TRUE,
);

// Debug log — nonaktifkan di production jika tidak diperlukan
if (ENVIRONMENT !== 'production') {
    log_message('debug', '=== DATABASE CONFIG DEBUG ===');
    log_message('debug', 'DB_HOST: ' . $db_host);
    log_message('debug', 'DB_USER: ' . $db_user);
    log_message('debug', 'DB_NAME: ' . $db_name);
    log_message('debug', 'ENVIRONMENT: ' . ENVIRONMENT);
}