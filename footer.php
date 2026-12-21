<?php
// Ortak alt bilgi (footer) - tüm sayfalarda kullanılır
?>
<footer class="site-footer">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-5 col-md-6">
        <h3 class="footer-baslik">Cankuş ile Kankuş</h3>
        <p class="footer-metin">
          Kendi yazılarını kolayca oluşturup yönetebileceğin basit ve hızlı blog platformu.
          İzmir Konak Meslek Yüksekokulu Bilgisayar Programcılığı projesi olarak geliştirildi.
        </p>
      </div>
      <div class="col-lg-3 col-md-6">
        <h3 class="footer-baslik">Sayfalar</h3>
        <ul class="footer-liste">
          <li><a href="index.php">Ana Sayfa</a></li>
          <li><a href="yazilar.php">Yazılar</a></li>
          <li><a href="hakkimizda.php">Hakkımızda &amp; SSS</a></li>
          <li><a href="iletisim.php">İletişim</a></li>
        </ul>
      </div>
      <div class="col-lg-4 col-md-12">
        <h3 class="footer-baslik">İletişim</h3>
        <address class="footer-adres">
          İzmir Konak Meslek Yüksekokulu<br>
          Bilgisayar Programcılığı Programı<br>
          Konak / İzmir<br>
          <a href="mailto:info@cankus-kankus.local">info@cankus-kankus.local</a>
        </address>
      </div>
    </div>
    <p class="footer-alt">
      &copy; <?= date('Y') ?> Cankuş ile Kankuş &mdash; Damla Şimşek &amp; Ece Kurucu.
      İnternet Programcılığı dersi proje ödevi.
    </p>
  </div>
</footer>

<button type="button" class="tema-buton" id="temaButon" aria-pressed="false" aria-label="Karanlık tema geçişi">
  <span id="temaIkon" aria-hidden="true">🌙</span>
  <span id="temaYazi">Karanlık</span>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
<script src="script.js"></script>
</body>
</html>
