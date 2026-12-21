<?php
/**
 * cikis.php — Oturumu kapat
 */
require_once 'db.php';

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

session_destroy();
session_start();
mesajKoy('bilgi', 'Çıkış yapıldı. Görüşmek üzere!');
header('Location: index.php');
exit;
