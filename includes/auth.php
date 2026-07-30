<?php

session_start();

if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config.php';
}


function require_login()
{
    if (empty($_SESSION['user_id'])) {

        header('Location: ' . rtrim(BASE_URL, '/') . '/login.php');
        exit;

    }
}


function require_admin()
{

    require_login();


    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {

        header('Location: ' . rtrim(BASE_URL, '/') . '/');
        exit;

    }

}

?>