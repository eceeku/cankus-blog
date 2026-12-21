<?php
// Ortak üst menü (navbar) - tüm sayfalarda kullanılır.
// Önce <head> bölümünü açan head.php çağrılır (CSS bağlantıları orada).
require_once __DIR__ . '/head.php';

$aktifSayfa = $aktifSayfa ?? '';
if (!function_exists('aktif')) {
    function aktif($ad, $aktifSayfa) {
        return $ad === $aktifSayfa ? ' active' : '';
    }
}
?>
<header class="site-header">
  <nav class="navbar navbar-expand-lg navbar-dark site-navbar" aria-label="Ana menü">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <span class="brand-mark">CK</span>
        <span class="brand-text">Cankuş <span>ile</span> Kankuş</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#anaMenu"
              aria-controls="anaMenu" aria-expanded="false" aria-label="Menüyü aç/kapat">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="anaMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link<?= aktif('index', $aktifSayfa) ?>" href="index.php">Ana Sayfa</a></li>
          <li class="nav-item"><a class="nav-link<?= aktif('yazilar', $aktifSayfa) ?>" href="yazilar.php">Yazılar</a></li>
          <li class="nav-item"><a class="nav-link<?= aktif('hakkimizda', $aktifSayfa) ?>" href="hakkimizda.php">Hakkımızda &amp; SSS</a></li>
          <li class="nav-item"><a class="nav-link<?= aktif('iletisim', $aktifSayfa) ?>" href="iletisim.php">İletişim</a></li>
          <?php if (isset($_SESSION['kullanici_id'])): ?>
            <li class="nav-item"><a class="nav-link<?= aktif('panel', $aktifSayfa) ?>" href="panel.php">Panelim</a></li>
            <?php if (($_SESSION['rol'] ?? '') === 'admin'): ?>
              <li class="nav-item"><a class="nav-link<?= aktif('admin', $aktifSayfa) ?>" href="admin.php">Admin</a></li>
            <?php endif; ?>
            <li class="nav-item">
              <a class="nav-link nav-cikis" href="cikis.php">
                Çıkış (<?= htmlspecialchars($_SESSION['ad'] ?? '', ENT_QUOTES, 'UTF-8') ?>)
              </a>
            </li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link<?= aktif('giris', $aktifSayfa) ?>" href="giris.php">Giriş</a></li>
            <li class="nav-item"><a class="nav-link btn-kayit" href="kayit.php">Kayıt Ol</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
