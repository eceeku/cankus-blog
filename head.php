<?php
/**
 * head.php — Ortak <head> bölümü
 * Bu dosya <!DOCTYPE html>, <head> ve <body> etiketlerini açar;
 * sayfa gövdesi bitince footer.php bunları kapatır.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$sayfaBaslik = $sayfaBaslik ?? 'Cankuş ile Kankuş';
?>
<!DOCTYPE html>
<html lang="tr" data-tema="">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Cankuş ile Kankuş — kendi blog yazılarını kolayca oluşturup yönetebileceğin basit ve hızlı blog platformu.">
  <meta name="author" content="Damla Şimşek, Ece Kurucu">
  <title><?= htmlspecialchars($sayfaBaslik, ENT_QUOTES, 'UTF-8') ?> — Cankuş ile Kankuş</title>

  <!-- Google Fonts: Poppins (başlıklar) + Inter (metin) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 (hazır arayüz altyapısı) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">

  <!-- Özel CSS3 katmanı -->
  <link rel="stylesheet" href="style.css">
</head>
<body>
<a class="visually-hidden-focusable" href="#icerik">İçeriğe geç</a>
