<?php
/**
 * kullanici_sil.php — Admin tarafından kullanıcı silme (CSRF korumalı)
 */
require_once 'db.php';
adminGerekli();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!csrfGecerli($_GET['token'] ?? null)) {
    mesajKoy('hata', 'Güvenlik doğrulaması başarısız. Silme işlemi yapılmadı.');
    header('Location: admin.php');
    exit;
}

// Admin kendi hesabını silemez
if ($id === (int) $_SESSION['kullanici_id']) {
    mesajKoy('hata', 'Kendi yönetici hesabınızı silemezsiniz.');
    header('Location: admin.php');
    exit;
}

$sorgu = db()->prepare('SELECT ad FROM Kullanicilar WHERE id = :id');
$sorgu->execute([':id' => $id]);
$ad = $sorgu->fetchColumn();

if (!$ad) {
    mesajKoy('hata', 'Kullanıcı bulunamadı.');
    header('Location: admin.php');
    exit;
}

// Yazilar tablosunda ON DELETE CASCADE tanımlı olduğu için yazıları da silinir
$sil = db()->prepare('DELETE FROM Kullanicilar WHERE id = :id');
$sil->execute([':id' => $id]);

mesajKoy('basari', $ad . ' adlı kullanıcı ve yazıları silindi.');
header('Location: admin.php');
exit;
