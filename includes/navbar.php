<!-- includes/navbar.php -->
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top border-top small shadow-sm" style="z-index: 1030">
  <div class="container">
    <!-- Brand -->
    <a class="navbar-brand d-flex align-items-center gap-2 py-0" href="index.php">
      <img src="../../img/logo_masjid.png" alt="Logo Masjid Nurul Huda" style="height: 60px" />
    </a>

    <!-- Toggler (butuh navbar-light supaya ikon muncul) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php' ? 'active fw-semibold' : '' ?>" href="index.php">Beranda</a>
        </li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='profil.php' ? 'active fw-semibold' : '' ?>" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='berita.php' ? 'active fw-semibold' : '' ?>" href="berita.php">Berita</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='event.php' ? 'active fw-semibold' : '' ?>" href="event.php">Acara</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='reservasi.php' ? 'active fw-semibold' : '' ?>" href="reservasi.php">Pemesanan</a></li>
        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
          <a class="btn btn-primary d-flex align-items-center gap-2 px-3" href="login.php" style="background-color: #538AF7; border-color: #538AF7; border-radius: 8px"> <i class="bi bi-box-arrow-in-right"></i> Masuk </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Warna link pasif & aktif agar mirip screenshot -->
<style>
  .navbar .nav-link {
    color: #9aa0a6;
    text-decoration: none;
  }
  .navbar .nav-link:hover {
    color: #6b7280;
  }
  .navbar .nav-link.active {
    color: #0d6efd !important;
  }
</style>
