<?php
/**
 * yazi_sil.php — Yazı silme (yalnızca yazı sahibi veya admin, CSRF korumalı)
 */
require_once 'db.php';
girisGerekli();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!csrfGecerli($_GET['token'] ?? null)) {
    mesajKoy('hata', 'Güvenlik doğrulaması başarısız. Silme işlemi yapılmadı.');
    header('Location: panel.php');
    exit;
}

$sorgu = db()->prepare('SELECT id, baslik, kullanici_id FROM Yazilar WHERE id = :id');
$sorgu->execute([':id' => $id]);
$yazi = $sorgu->fetch();

if (!$yazi) {
    mesajKoy('hata', 'Silinmek istenen yazı bulunamadı.');
    header('Location: panel.php');
    exit;
}

if ((int) $yazi['kullanici_id'] !== (int) $_SESSION['kullanici_id'] && !adminMi()) {
    mesajKoy('hata', 'Bu yazıyı silme yetkiniz yok.');
    header('Location: panel.php');
    exit;
}

$sil = db()->prepare('DELETE FROM Yazilar WHERE id = :id');
$sil->execute([':id' => $id]);

mesajKoy('basari', '“' . $yazi['baslik'] . '” yazısı silindi.');

// Admin ise admin paneline, üye ise kendi paneline dön
header('Location: ' . (adminMi() ? 'admin.php' : 'panel.php'));
exit;
