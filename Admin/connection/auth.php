<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin.com') {
    header('Location: ../../Fontend/login.html');
    exit;
}
