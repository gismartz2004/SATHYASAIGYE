<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si las constantes ya están definidas antes de definirlas
if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}

if (!defined('DB_NAME')) {
    define('DB_NAME', 'sathya_sai_db');
}

if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}

if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}

if (!defined('SITE_URL')) {
    define('SITE_URL', 'http://localhost/SATHIA%20SAI%20DE%20GAYAQUIL');
}
?>