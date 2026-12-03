<?php
if (!isset($pdo)) {
    ob_start();
    $config = (file_exists(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : []) + [
        'db_host' => 'localhost',
        'db_name' => 'ty',
        'db_user' => 'root',
        'db_pass' => '',
        'debug'   => false,
    ];
    ini_set('display_errors', $config['debug'] ? '1' : '0');
    $pdo = new PDO("mysql:host={$config['db_host']};dbname={$config['db_name']}", $config['db_user'], $config['db_pass']);

    function e($v)
    {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }

    function require_admin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['admin'])) {
            while (ob_get_level()) {
                ob_end_clean();
            }
            header('Location: admin_login.php');
            exit;
        }
    }
}
include 'design.php';

?>
