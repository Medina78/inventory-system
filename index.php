<?php
session_start();

if (!empty($_SESSION['user_id'])) {

    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/index.php");
        exit;
    }

    if ($_SESSION['role'] === 'client') {
        header("Location: client/client-index.php");
        exit;
    }

} else {

    header("Location: guest/index.php");
    exit;

}