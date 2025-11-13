<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Masjid Nurul Huda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
      /* navbar setting */
      body {
        padding-top: 80px;
      }
      /* end navbar */

      /* === CSS BARU UNTUK HERO CAROUSEL === */

      /* Ini untuk pembungkus carousel */
      #hero-section .carousel {
        position: relative; /* Diperlukan untuk overlay */
      }

      /* [PERUBAHAN 1: GRADASI]
    Ini adalah lapisan gradasi baru. 
    Kita pakai pseudo-element '::after'
  */
      .carousel-item::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        /* Gradasi: dari gelap transparan di atas, ke warna primer Anda di bawah */
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2) 0%, rgba(27, 107, 106, 0.8) 100%);
        z-index: 5; /* Posisinya di bawah teks, tapi di atas gambar */
      }

      .carousel-caption-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start; /* Teks rata kiri */
        padding-left: 10%; /* Sesuaikan padding kiri */
        text-align: left;
        color: white; /* Warna teks putih */
        z-index: 10; /* Pastikan teks di atas gradasi */
      }

      .carousel-caption-overlay h1 {
        font-size: 3.5rem; /* Ukuran judul */
        font-weight: bold;
        margin-bottom: 0.5rem;
        position: relative; /* Untuk garis hijau */
      }

      .carousel-caption-overlay h1::before {
        content: "";
        position: absolute;
        left: -30px; /* Jarak garis dari teks */
        top: 50%;
        transform: translateY(-50%);
        width: 10px; /* Lebar garis */
        height: 60px; /* Tinggi garis */
        background-color: #1b6b6a; /* Warna garis primer Anda */
      }

      .carousel-caption-overlay p {
        font-size: 1.5rem; /* Ukuran sub-judul */
        margin-bottom: 1.5rem;
      }

      .carousel-caption-overlay .btn {
        padding: 10px 25px;
        font-size: 1.1rem;
        border-radius: 5px;
      }

      /* [PERUBAHAN 2: UKURAN GAMBAR FIX]
    filter:brightness(60%) dihapus karena sudah diganti gradasi.
    min-height: 500px diubah menjadi height: 650px (FIXED).
  */
      .carousel-item img {
        height: 650px; /* Ukuran tinggi fix sesuai permintaan */
        object-fit: cover; /* Ini bagian "auto cut" */
        width: 100%;
      }
      .carousel-control-prev,
      .carousel-control-next {
        z-index: 11; /* Angka ini harus lebih tinggi dari 10 (teks) dan 5 (gradasi) */
      }
      /* === END hero === */
      /* sekilas info */
      .section-tentang {
        /* Terapkan font Roboto ke seluruh bagian ini */
        font-family: "Roboto", sans-serif;
      }

      .section-tentang h2 {
        font-weight: 600; /* 600 adalah 'Semi-Bold' */
        font-size: 31.5px;
        color: #212529;
      }

      .section-tentang p {
        font-weight: 400; /* 400 adalah 'Regular' (tidak bold) */
        font-size: 15px;
        color: #6c757d; /* Warna text-muted */
        line-height: 1.6;
      }
      /* end info */
      /* === STYLE UNTUK BLOK KONTEN === */
      .content-block-section .row {
        /* Memastikan baris-baris menempel */
        --bs-gutter-x: 0;
      }

      .content-block {
        padding: 4rem; /* Padding besar di dalam blok teks */
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 400px; /* Tinggi minimal agar tidak gepeng di layar kecil */
        font-family: "Roboto", sans-serif;
      }

      .content-block.bg-primary-custom {
        background-color: #1b6b6a; /* Warna Primer Anda */
        color: #ffffff; /* Teks Putih */
      }

      .content-block.bg-white-custom {
        background-color: #ffffff; /* Warna PUTIH */
        color: #212529; /* Teks Hitam */
      }
      .content-block.bg-secondary-custom {
        background-color: #a9d3cf; /* Warna SEKUNDER Anda */
        color: #212529; /* Teks Hitam */
      }

      .content-block h2 {
        font-weight: 600;
        font-size: 31.5px;
      }

      .content-block p {
        font-weight: 400;
        font-size: 15px;
        opacity: 0.9;
      }

      .btn-tertiary-custom {
        background-color: #ccab80; /* Warna Ketiga Anda */
        border-color: #ccab80;
        color: #212529; /* Teks gelap di atas tombol */
        font-weight: 600;
        max-width: 200px; /* Agar tombol tidak terlalu lebar */
        margin-top: 1rem;
      }

      .btn-tertiary-custom:hover {
        background-color: #b99a73; /* Versi sedikit lebih gelap saat hover */
        border-color: #b99a73;
        color: #212529;
      }

      .content-img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Ini kuncinya agar gambar terpotong rapi */
        min-height: 400px;
      }
      /* === END STYLE BLOK KONTEN === */
      /* === STYLE UNTUK BERITA SLIDER === */
      /* Ganti blok CSS .berita-card Anda dengan ini */
      .berita-card {
        width: 100%; /* Akan 100% di HP, tapi dibatasi maks 620px */
        max-width: 620px; /* Ukuran lebar tetap Anda */
        height: 342.41px; /* Ukuran tinggi tetap Anda */

        background-color: #ffffff;
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);

        /* Penting agar .row di dalamnya bisa mengisi tinggi */
        display: flex;
        flex-direction: column;
      }
      .berita-card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        height: 100%;
        justify-content: center; /* <-- TAMBAHKAN INI */
      }
      .berita-card-text {
        font-weight: 400; /* Regular */
        font-size: 15px;
        color: #6c757d;
        margin-top: 0.5rem;
      }

      /* Pastikan .row mengisi kartu */
      .berita-card .row {
        flex-grow: 1; /* Pastikan .row mengisi sisa tinggi card */
        height: 100%;
      }

      /* Ganti blok CSS .berita-card-img Anda dengan ini */
      .berita-card-img {
        object-fit: cover;
        width: 100%;
        height: 100%; /* PENTING: Ubah ini ke 100% */
        border-radius: 12px 0 0 12px;
      }
      .berita-card-link {
        font-weight: 600;
        font-size: 0.875rem; /* 14px */
        color: #ccab80;
        text-decoration: none;
        margin-top: 1rem; /* <-- UBAH INI (beri jarak normal) */
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
      }
      .beritaSwiper .swiper-slide {
        width: auto; /* Biarkan swiper mengikuti lebar card di dalamnya */
      }
      /* === END STYLE BERITA SLIDER === */
      /* === STYLE UNTUK PROMO SECTION (YT & IG) === */
      .promo-section {
        font-family: "Roboto", sans-serif;
        overflow-x: hidden; /* Mencegah horizontal scroll */
      }

      .promo-subjudul {
        font-weight: 600; /* Semi-bold */
        font-size: 0.875rem; /* 14px */
        color: #ccab80; /* Warna Aksen Anda */
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.5rem;
      }

      .promo-judul {
        font-weight: 600; /* Semi-Bold */
        font-size: 31.5px;
        color: #212529; /* Teks gelap */
        margin-top: 0;
        margin-bottom: 1rem;
      }

      /* Ini untuk kata 'Subscribe' atau 'Follow' */
      .promo-judul .regular-word {
        font-weight: 400; /* Regular */
        color: #ccab80; /* Warna Aksen */
      }

      .promo-text {
        font-weight: 400;
        font-size: 1rem; /* 16px */
        color: #6c757d;
        line-height: 1.7;
        margin-bottom: 1.5rem;
      }

      /* Ini untuk membuat embed video responsif 16:9 */
      .promo-video {
        position: relative;
        overflow: hidden;
        padding-top: 56.25%; /* 16:9 Aspect Ratio */
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      }
      .promo-video iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
      }

      /* Ini untuk gambar biasa (IG) */
      .promo-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        min-height: 350px;
      }
      /* === END STYLE PROMO === */
      /* === STYLE UNTUK JUDUL SECTION BARU === */
      .section-kicker {
        font-family: "Roboto", sans-serif;
        font-weight: 600; /* Semi-bold */
        font-size: 0.875rem; /* 14px */
        color: #6c757d; /* Abu-abu (muted) */
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.25rem;
      }
      .section-heading {
        font-family: "Roboto", sans-serif;
        font-weight: 600; /* Semi-Bold */
        font-size: 31.5px;
        color: #212529;
        margin-bottom: 2.5rem; /* Jarak ke konten */
      }

      /* === STYLE UNTUK JUDUL SECTION (jika belum ada) === */
      .section-kicker {
        font-family: "Roboto", sans-serif;
        font-weight: 600;
        font-size: 0.875rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.25rem;
      }
      .section-heading {
        font-family: "Roboto", sans-serif;
        font-weight: 600;
        font-size: 31.5px;
        color: #212529;
        margin-bottom: 2.5rem;
      }

      /* === STYLE UNTUK SLIDER BERITA TERKINI (DOKUMENTASI) === */
      .berita-terkini-section {
        background-color: #f8f9fa; /* Latar abu-abu muda */
        font-family: "Roboto", sans-serif;
      }

      /* Container utama Swiper untuk berita */
      .beritaTerkiniSwiper {
        padding-bottom: 3rem; /* Ruang untuk pagination */
      }

      /* Setiap slide akan memiliki lebar otomatis agar card di dalamnya menentukan lebar */
      .beritaTerkiniSwiper .swiper-slide {
        width: auto; /* Ini kunci agar slider horizontal berfungsi */
        height: auto;
        display: flex; /* Memastikan card di tengah slide */
        justify-content: center;
      }

      /* Style untuk card berita */
      .berita-card-item {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden; /* Agar gambar mengikuti sudut card */

        /* Ukuran card yang fix - sesuaikan jika perlu */
        width: 320px; /* Lebar card */
        min-height: 400px; /* Tinggi minimal card, akan menyesuaikan konten */
        display: flex;
        flex-direction: column;
      }

      /* Gambar di dalam card */
      .berita-card-item .card-img-top {
        width: 100%;
        height: 180px; /* Tinggi gambar fix */
        object-fit: cover; /* Agar gambar terpotong rapi */
        border-radius: 12px 12px 0 0; /* Sudut atas bulat */
      }

      /* Wrapper untuk badge tanggal */
      .berita-card-item .card-img-wrapper {
        position: relative;
      }

      /* Badge tanggal */
      .berita-card-item .date-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background-color: #a9d3cf; /* Warna Sekunder Anda */
        color: #1b6b6a; /* Warna Primer Anda */
        border-radius: 50%; /* Bulat sempurna */
        padding: 0.5rem 0.6rem;
        font-weight: 700;
        font-size: 0.9rem;
        text-align: center;
        line-height: 1;
        width: 50px; /* Lebar dan tinggi sama untuk bulat */
        height: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
      }
      .berita-card-item .date-badge span {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 2px;
      }

      /* Body card */
      .berita-card-item .card-body {
        padding: 1rem; /* Padding lebih kecil */
        display: flex;
        flex-direction: column;
        flex-grow: 1; /* Mendorong konten ke atas jika ada ruang kosong */
      }

      /* Kategori berita */
      .berita-card-item .card-category {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 0.5rem;
      }

      /* Judul berita */
      .berita-card-item .card-title {
        font-size: 1.125rem; /* 18px */
        font-weight: 600;
        color: #212529;
        text-decoration: none;
        line-height: 1.4;
        flex-grow: 1; /* Agar judul mengambil ruang dan mendorong footer jika ada */
      }
      .berita-card-item .card-title:hover {
        color: #1b6b6a;
      }

      /* Style untuk titik-titik pagination Swiper */
      .beritaTerkiniSwiper .swiper-pagination-bullet {
        background: #a9d3cf; /* Warna Sekunder */
        opacity: 0.5;
      }
      .beritaTerkiniSwiper .swiper-pagination-bullet-active {
        background: #1b6b6a; /* Warna Primer */
        opacity: 1;
      }

      /* === STYLE UNTUK SLIDER KEGIATAN (GALERI) === */
      .kegiatan-slider-section {
        background-color: #f8f9fa;
        padding-bottom: 5rem;
      }
      .kegiatanSwiper {
        padding-bottom: 3rem; /* Ruang untuk pagination di bawah */
      }
      .kegiatanSwiper .swiper-slide {
        width: auto;
        height: auto;
        display: flex;
        justify-content: center;
        align-items: center;
      }
      .kegiatanSwiper .swiper-slide img {
        height: 200px;
        width: auto; /* Biarkan lebar mengikuti proporsi asli gambar */
        max-width: 100%; /* Batasi agar tidak keluar slide */
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); /* Sedikit bayangan */
      }

      /* Posisi panah dan paginasi untuk kegiatan (dibawah slider) */
      .kegiatanSwiper .swiper-nav-wrapper {
        position: relative;
        width: 100%;
        height: 30px;
        margin-top: 1rem;
        display: flex; /* Menggunakan flexbox untuk layout */
        justify-content: center; /* Mempusatkan konten */
        align-items: center;
        gap: 1.5rem; /* Jarak antara pagination dan panah */
      }

      .kegiatanSwiper .swiper-button-next,
      .kegiatanSwiper .swiper-button-prev {
        position: static; /* Mengubah posisi dari absolute ke static */
        width: 30px; /* Ukuran panah */
        height: 30px;
        margin: 0;
        transform: none;
      }
      .kegiatanSwiper .swiper-button-prev::after,
.kegiatanSwiper

      /* === STYLE UNTUK SLIDER KEGIATAN === */
      .kegiatan-slider-section {
        background-color: #f8f9fa;
        padding-bottom: 5rem; /* Jarak ekstra di bawah */
      }

      .kegiatanSwiper .swiper-slide {
        /* Biarkan lebar otomatis untuk gambar dengan lebar bervariasi */
        width: auto;
      }

      .kegiatanSwiper .swiper-slide img {
        height: 200px; /* Tinggi tetap untuk semua gambar galeri */
        width: auto;
        border-radius: 10px;
      }

      /* Style untuk panah navigasi */
      .kegiatanSwiper .swiper-button-next,
      .kegiatanSwiper .swiper-button-prev {
        color: #ccab80; /* Warna Aksen Anda */
        top: auto; /* Pindahkan ke bawah */
        bottom: 0;
        height: 20px; /* Kecilkan */
      }
      /* Posisikan panah di samping paginasi */
      .kegiatanSwiper .swiper-button-prev {
        left: auto;
        right: 100px; /* Posisi panah kiri */
      }
      .kegiatanSwiper .swiper-button-next {
        right: 50px; /* Posisi panah kanan */
      }
      .kegiatanSwiper .swiper-button-disabled {
        opacity: 0.3;
      }

      /* Style untuk paginasi "1 of 61" */
      .kegiatanSwiper .swiper-pagination-fraction {
        font-family: "Roboto", sans-serif;
        font-size: 1rem;
        color: #212529;
        bottom: 0; /* Posisikan di bawah */
        left: auto;
        width: auto;
        right: 80px; /* Posisikan di tengah panah */
      }
      /* === END STYLE BARU === */
      /* === STYLE UNTUK FOOTER === */
      .footer-section {
        font-family: "Roboto", sans-serif;
        background-color: #1b6b6a; /* Warna Primer Anda */
        color: rgba(255, 255, 255, 0.8); /* Teks putih transparan */
        padding-top: 4rem;
        padding-bottom: 2rem;
      }

      .footer-section .footer-title {
        font-size: 1.25rem; /* 20px */
        font-weight: 600; /* Semi-bold */
        color: #ffffff; /* Teks putih pekat */
        margin-bottom: 1.5rem;
      }

      .footer-section .footer-logo {
        height: 60px; /* Samakan dengan logo navbar */
        margin-bottom: 1rem;
        /* Jika logo Anda gelap, Anda mungkin perlu filter agar jadi putih */
        /* filter: brightness(0) invert(1); */
      }

      .footer-section .footer-text {
        font-size: 0.9rem; /* 14.4px */
        line-height: 1.7;
      }

      .footer-section .social-icons a {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.5);
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.1rem;
        text-decoration: none;
        margin-right: 0.5rem;
        transition: all 0.3s ease;
      }
      .footer-section .social-icons a:hover {
        background-color: #ffffff;
        color: #1b6b6a; /* Warna Primer */
        border-color: #ffffff;
      }

      .footer-section .footer-links {
        list-style: none;
        padding-left: 0;
      }
      .footer-section .footer-links li {
        margin-bottom: 0.75rem;
      }
      .footer-section .footer-links a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s ease;
      }
      .footer-section .footer-links a:hover {
        color: #ffffff;
        padding-left: 5px;
      }

      .footer-section .footer-map iframe {
        border-radius: 12px;
        width: 100%;
        height: 250px;
        border: 0;
      }
      /* === END STYLE FOOTER === */
    </style>
  </head>

  <body>
    <!-- start navbar -->
<?php include dirname(__DIR__) . '/includes/navbar.php'; ?>



    <!-- end navbar -->
    <!-- hero -->
    <section id="hero-section">
      <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-caption-overlay">
          <h1>Masjid Nurul Huda</h1>
          <p>Pilar Aktifitas Masyarakat</p>
          <a href="#" class="btn btn-primary" style="background-color: #1b6b6a; border-color: #1b6b6a">Sejarah Masjid</a>
        </div>

        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="img/masjid.jpg" class="d-block w-100" alt="Masjid Nurul Huda 1" />
          </div>

          <div class="carousel-item">
            <img src="img/masjid2.jpg" class="d-block w-100" alt="Masjid Nurul Huda 2" />
          </div>

          <div class="carousel-item">
            <img src="img/ms3.png" class="d-block w-100" alt="Masjid Nurul Huda 3" />
          </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </section>
    <!-- end hero -->
    <!-- sekilas info -->
    <section id="about" class="py-5 section-tentang" style="background-color: #f8f9fa">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 text-center">
            <h2>Sekilas Tentang Masjid Nurul Huda Tanjunganom</h2>

            <p class="mt-3">
              Website Masjid Nurul Huda hadir sebagai pusat informasi publik, menampilkan dashboard utama dengan semua jadwal kegiatan dan event. Melalui website ini, masyarakat umum dapat dengan mudah mengakses layanan penyewaan fasilitas
              masjid, peralatan banjari, hingga jasa livestreaming. Selain itu, website ini menyediakan akses langsung ke seluruh kanal media sosial resmi masjid.
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- end info -->
    <!-- konten 1 -->
    <section class="content-block-section">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-6 p-0">
            <img src="https://via.placeholder.com/800x600/6c757d/FFFFFF?text=Foto+Sejarah" alt="Sejarah Masjid" class="content-img" />
          </div>
          <div class="col-lg-6 content-block bg-primary-custom">
            <h2><span style="font-weight: 400">Sejarah</span><br />Masjid Nurul Huda</h2>

            <p>Masjid Nurul Huda merupakan salah satu masjid besar di kabupaten Brebes. Berikut sejarah masjid nurul huda...</p>
            <a href="#" class="btn btn-tertiary-custom">READ MORE →</a>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6 p-0 order-lg-2">
            <img src="https://via.placeholder.com/800x600/A9D3CF/FFFFFF?text=Foto+Kegiatan" alt="Kegiatan Masjid" class="content-img" />
          </div>
          <div class="col-lg-6 content-block bg-white-custom order-lg-1">
            <h2><span style="font-weight: 400">Kegiatan</span><br />Masjid Nurul Huda</h2>

            <p>Untuk memberdayakan jamaah, Masjid Nurul Huda memiliki beragam kegiatan yang bisa diikuti oleh jamaah dari berbagai kalangan. Berikut adalah kegiatan-kegiatan di Masjid Nurul Huda....</p>
            <a href="#" class="btn btn-tertiary-custom">READ MORE →</a>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6 p-0">
            <img src="https://via.placeholder.com/800x600/6c757d/FFFFFF?text=Foto+Layanan" alt="Layanan Masjid" class="content-img" />
          </div>
          <div class="col-lg-6 content-block bg-secondary-custom">
            <h2><span style="font-weight: 400">Layanan</span><br />Masjid Nurul Huda</h2>

            <p>Masjid Nurul Huda hadir melayani kebutuhan umat dalam rangka beribadah. Layanan ini kami hadirkan untuk memberikan kemudahan bagi jamaah untuk bisa memanfaatkannya. Berikut layanan di Masjid Nurul Huda...</p>
            <a href="#" class="btn btn-tertiary-custom">READ MORE →</a>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6 p-0 order-lg-2">
            <img src="https://via.placeholder.com/800x600/A9D3CF/FFFFFF?text=Foto+Remaja+Masjid" alt="Remaja Masjid" class="content-img" />
          </div>
          <div class="col-lg-6 content-block bg-primary-custom order-lg-1">
            <h2><span style="font-weight: 400">Remaja dan Pengurus</span><br />Masjid Nurul Huda</h2>

            <p>Remaja Masjid Nurul Huda atau yang dikenal dengan nama REMAS, merupakan kumpulan remaja yang aktif dengan kegiatan-kegiatan di masjid untuk pemberdayaan dan pendidikan. Berikut adalah profil REMAS....</p>
            <a href="#" class="btn btn-tertiary-custom">READ MORE →</a>
          </div>
        </div>
      </div>
    </section>
    <!-- end -->
    <!-- kegiatan -->
    <section class="berita-section py-5" style="background-color: #f8f9fa">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 text-center section-title">
            <h2>Kegiatan & Berita Terbaru</h2>
          </div>
        </div>

        <div class="swiper beritaSwiper pt-4 pb-5">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="card berita-card">
                <div class="row g-0">
                  <div class="col-md-5">
                    <img src="https://via.placeholder.com/300x350/A9D3CF/FFFFFF?text=Pengajian+Ibu" class="berita-card-img" alt="Pengajian Ibu-Ibu" />
                  </div>
                  <div class="col-md-7">
                    <div class="card-body berita-card-body">
                      <h5 class="berita-card-title">Pengajian Ibu-Ibu</h5>
                      <p class="berita-card-text">Pengajian Ibu-Ibu merupakan kegiatan edukasi untuk para ibu yang ada di sekitar Masjid...</p>
                      <a href="#" class="berita-card-link">SEE MORE <i class="bi bi-arrow-right-short"></i></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="card berita-card">
                <div class="row g-0">
                  <div class="col-md-5">
                    <img src="https://via.placeholder.com/300x350/CCAB80/FFFFFF?text=Pengajian+Tri+In+One" class="berita-card-img" alt="Pengajian Tri In One" />
                  </div>
                  <div class="col-md-7">
                    <div class="card-body berita-card-body">
                      <h5 class="berita-card-title">Pengajian Tri In One</h5>
                      <p class="berita-card-text">Pengajian Tri In One hadir untuk para jamaah yang ingin mendengarkan ceramah agama...</p>
                      <a href="#" class="berita-card-link">SEE MORE →</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="card berita-card">
                <div class="row g-0">
                  <div class="col-md-5">
                    <img src="https://via.placeholder.com/300x350/6c757d/FFFFFF?text=Berita+Lain" class="berita-card-img" alt="Berita Lain" />
                  </div>
                  <div class="col-md-7">
                    <div class="card-body berita-card-body">
                      <h5 class="berita-card-title">Jumat Berkah</h5>
                      <p class="berita-card-text">Kegiatan berbagi makanan gratis setiap hari Jumat setelah sholat Jumat selesai...</p>
                      <a href="#" class="berita-card-link">SEE MORE →</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section>
    <!-- end kegiatan -->
    <!-- ig & yt -->
    <section class="promo-section py-5">
      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col-lg-5">
            <h6 class="promo-subjudul">Video Masjid Nurul Huda</h6>
            <h2 class="promo-judul"><span class="regular-word">Subscribe</span> Video-video Masjid Nurul Huda di Channel Youtube.</h2>
            <p class="promo-text">Ikuti terus tayangan terbaru dari channel Youtube Masjid Nurul Huda dengan cara berlangganan Gratis!</p>

            <a href="https://www.youtube.com/@masjidnurulhudanganjuk" class="btn btn-tertiary-custom" target="_blank">TONTON VIDEO</a>
          </div>

          <div class="col-lg-6 mt-4 mt-lg-0">
            <div class="promo-video">
              <iframe src="https://www.youtube.com/watch?v=kZd3mq0bqnQ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="promo-section py-5" style="background-color: #f8f9fa">
      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col-lg-6 order-lg-1">
            <img src="https://via.placeholder.com/600x400/A9D3CF/FFFFFF?text=Post+Instagram" alt="Post Instagram" class="promo-image" />
          </div>

          <div class="col-lg-5 order-lg-2 mt-4 mt-lg-0">
            <h6 class="promo-subjudul">Instagram Masjid Nurul</h6>
            <h2 class="promo-judul"><span class="regular-word">Follow</span> Instagram Masjid Nurul Huda.</h2>
            <p class="promo-text">Ikuti terus tayangan terbaru dari postigan reels, feeds, dan story Instagram Masjid Nurul Huda dengan cara follow instagram kami.</p>

            <a href="https://www.instagram.com/masjidnurulhudatanjunganom/?hl=en" class="btn btn-tertiary-custom" target="_blank">FOLLOW</a>
          </div>
        </div>
      </div>
    </section>
    <!-- end -->
    <!-- berita dan kegiatan -->
    <section class="berita-terkini-section py-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 text-center">
            <h6 class="section-kicker">DOKUMENTASI</h6>
            <h2 class="section-heading">Berita Terkini</h2>
          </div>
        </div>

        <div class="swiper beritaTerkiniSwiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="berita-card-item">
                <div class="card-img-wrapper">
                  <img src="https://via.placeholder.com/400x180/A9D3CF/FFFFFF?text=Berita+1" class="card-img-top" alt="Berita 1" />
                  <div class="date-badge">10 <span>Okt</span></div>
                </div>
                <div class="card-body">
                  <h6 class="card-category">Berita</h6>
                  <a href="#" class="card-title stretched-link">Kebiasaan Rasulullah SAW Saat Hendak Tidur</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="berita-card-item">
                <div class="card-img-wrapper">
                  <img src="https://via.placeholder.com/400x180/CCAB80/FFFFFF?text=Berita+2" class="card-img-top" alt="Berita 2" />
                  <div class="date-badge" style="background-color: #ccab80; color: #fff">06 <span>Okt</span></div>
                </div>
                <div class="card-body">
                  <h6 class="card-category">Berita</h6>
                  <a href="#" class="card-title stretched-link">Pahala Saat Gagal Dapat Sesuatu</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="berita-card-item">
                <div class="card-img-wrapper">
                  <img src="https://via.placeholder.com/400x180/1B6B6A/FFFFFF?text=Berita+3" class="card-img-top" alt="Berita 3" />
                  <div class="date-badge" style="background-color: #1b6b6a; color: #fff">24 <span>Sep</span></div>
                </div>
                <div class="card-body">
                  <h6 class="card-category">Berita</h6>
                  <a href="#" class="card-title stretched-link">TNI Angkatan Laut Gelar Maulid Nabi Muhammad di Masjid Cut Meutia</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="berita-card-item">
                <div class="card-img-wrapper">
                  <img src="https://via.placeholder.com/400x180/6c757d/FFFFFF?text=Berita+4" class="card-img-top" alt="Berita 4" />
                  <div class="date-badge" style="background-color: #6c757d; color: #fff">20 <span>Sep</span></div>
                </div>
                <div class="card-body">
                  <h6 class="card-category">Berita</h6>
                  <a href="#" class="card-title stretched-link">Tips Menjaga Hati di Bulan Ramadhan</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="berita-card-item">
                <div class="card-img-wrapper">
                  <img src="https://via.placeholder.com/400x180/A9D3CF/FFFFFF?text=Berita+5" class="card-img-top" alt="Berita 5" />
                  <div class="date-badge">15 <span>Sep</span></div>
                </div>
                <div class="card-body">
                  <h6 class="card-category">Berita</h6>
                  <a href="#" class="card-title stretched-link">Manfaat Sholat Tahajud Bagi Kesehatan</a>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section>
    <section classs="kegiatan-slider-section pt-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 text-center">
            <h6 class="section-kicker">EVENT MASJID</h6>
            <h2 class="section-heading">Kegiatan Masjid Nurul Huda</h2>
          </div>
        </div>

        <div class="swiper kegiatanSwiper pb-5">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <img src="https://via.placeholder.com/300x200/A9D3CF/FFFFFF?text=Kegiatan+1" alt="Kegiatan 1" />
            </div>
            <div class="swiper-slide">
              <img src="https://via.placeholder.com/300x200/CCAB80/FFFFFF?text=Kegiatan+2" alt="Kegiatan 2" />
            </div>
            <div class="swiper-slide">
              <img src="https://via.placeholder.com/300x200/1B6B6A/FFFFFF?text=Kegiatan+3" alt="Kegiatan 3" />
            </div>
            <div class="swiper-slide">
              <img src="https://via.placeholder.com/300x200/6c757d/FFFFFF?text=Kegiatan+4" alt="Kegiatan 4" />
            </div>
            <div class="swiper-slide">
              <img src="https://via.placeholder.com/300x200/A9D3CF/FFFFFF?text=Kegiatan+5" alt="Kegiatan 5" />
            </div>
          </div>

          <div class="swiper-nav-wrapper" style="position: relative; width: 100%; height: 30px; margin-top: 1rem">
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
          </div>
        </div>
      </div>
    </section>
    <!-- end -->
    <!-- footer -->
    <footer class="footer-section">
      <div class="container">
        <div class="row g-4 justify-content-between">
          <div class="col-lg-4 col-md-6">
            <img src="img/logo_masjid.png" alt="Logo Masjid Nurul Huda" class="footer-logo" />

            <p class="footer-text">Website resmi Masjid Nurul Huda. Temukan jadwal kegiatan, info layanan (penyewaan fasilitas, banjari, livestreaming), dan akses media sosial kami</p>
            <div class="social-icons mt-4">
              <a href="#" target="_blank"><i class="bi bi-facebook"></i></a>
              <a href="#" target="_blank"><i class="bi bi-youtube"></i></a>
              <a href="#" target="_blank"><i class="bi bi-instagram"></i></a>
              <a href="#" target="_blank"><i class="bi bi-tiktok"></i></a>
              <a href="#" target="_blank"><i class="bi bi-whatsapp"></i></a>
            </div>
          </div>

          <div class="col-lg-2 col-md-6">
            <h5 class="footer-title">Pages</h5>
            <ul class="footer-links">
              <li><a href="#">Home</a></li>
              <li><a href="#">Profile masjid</a></li>
              <li><a href="#">Berita</a></li>
              <li><a href="#">Event</a></li>
              <li><a href="#">Reservasi</a></li>
            </ul>
          </div>

          <div class="col-lg-5 col-md-12">
            <h5 class="footer-title">Maps Location</h5>
            <div class="footer-map">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613!3d-6.1944201!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f428941a00c5%3A0x691e622b513b0082!2sMonumen%20Nasional!5e0!3m2!1sen!2sid!4v1678888888888!5m2!1sen!2sid"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              >
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <!-- end footer -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
      var swiper = new Swiper(".beritaSwiper", {
        slidesPerView: "auto",
        spaceBetween: 15, // <-- SAYA PERKECIL LAGI MENJADI 15
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
      });
    </script>
    <script>
      var swiperBerita = new Swiper(".beritaTerkiniSwiper", {
        slidesPerView: "auto",
        spaceBetween: 30, // <-- JARAK BARU
        centeredSlides: true,
        loop: true,

        pagination: {
          el: ".beritaTerkiniSwiper .swiper-pagination",
          clickable: true,
        },
      });
    </script>
  </body>
</html>
