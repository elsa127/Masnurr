<!-- berita.php -->
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Berita — Masjid Nurul Huda</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root{
      --brand: #538AF7;         /* aksen hijau */
      --muted: #6b7280;         /* abu-abu teks */
      --card-bg: #ffffff;
    }
    body{ background:#fff; }
    .page-wrap{ padding-top:92px; } /* ruang untuk navbar fixed-top */

    /* ===== HERO ===== */
    .hero-wrap{
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(0,0,0,.08);
    }
    .hero-img{
      width:100%; height:420px; object-fit:cover;
      filter: saturate(1.02);
    }
    .hero-overlay{
      position:absolute; inset:0;
      background: linear-gradient(180deg, rgba(0,0,0,.15) 0%, rgba(0,0,0,.55) 90%);
    }
    .hero-content{
      position:absolute; inset:0;
      display:flex; flex-direction:column; justify-content:flex-end;
      color:#fff; padding:2.25rem;
    }
    .hero-meta{ opacity:.85; font-size:.9rem; margin-bottom:.25rem }
    .hero-title{ font-weight:800; font-size:2rem; line-height:1.2; margin:0 0 .5rem }
    .hero-desc{ opacity:.9; max-width:720px }

    /* ===== SECTION HEADINGS ===== */
    .section-title{ font-weight:700; font-size:1.6rem; color:#111827; }

    /* ===== POSTINGAN TERBARU (3 cards) ===== */
    .new-card{
      background:var(--card-bg); border:0; border-radius:14px;
      box-shadow: 0 8px 20px rgba(0,0,0,.06); overflow:hidden;
    }
    .new-thumb{ width:100%; height:220px; object-fit:cover; background:#d1d5db; }
    .badge-cat{
      position:absolute; left:16px; bottom:12px;
      background:#fff; color:#111827; font-weight:600; font-size:.75rem;
      border-radius:6px; padding:.25rem .5rem;
    }
    .new-title{ font-weight:700; font-size:1rem; line-height:1.35; margin: .25rem 0 .35rem }
    .new-meta{ color:#6b7280; font-size:.85rem }

    /* ===== LIST BERITA (kiri gambar / kanan teks) ===== */
    .post-row{ margin-bottom:2.25rem; }
    .post-thumb{
      width:100%; height:260px; object-fit:cover; border-radius:12px; background:#d1d5db;
    }
    .post-title{
      font-weight:800; font-size:1.25rem; line-height:1.3; color:#111827; margin-bottom:.35rem;
    }
    .post-excerpt{ color:var(--muted); }
    .post-meta{ color:var(--muted); font-size:.9rem; margin:.35rem 0 1rem; }

    /* ===== PAGINATION ===== */
    .pag-wrap .page-link{
      border:0; color:#1f2937;
    }
    .pag-wrap .page-item.active .page-link{
      background:#0d6efd; color:#fff; border-radius:.5rem;
    }
    .pag-wrap .page-item .page-link:focus{ box-shadow:none; }

    /* ===== FOOTER quick style (kalau belum punya footer include) ===== */
    .footer-lite{ background:#5fa3ff; background: linear-gradient(180deg, #5fa3ff 0, #4d8cf0 100%); color:#fff; }
    .footer-lite a{ color:#fff; opacity:.9; text-decoration:none }
    .footer-lite a:hover{ opacity:1 }

    @media (min-width: 992px){
      .hero-img{ height:460px; }
      .hero-title{ font-size:2.25rem; }
    }
  </style>
</head>
<body>

<?php include __DIR__ . '/../includes/navbar.php'; ?>


<main class="page-wrap">
  <div class="container">

    <!-- ===== HERO ===== -->
    <section class="mb-5 position-relative hero-wrap">
      <img class="hero-img" src="https://images.unsplash.com/photo-1545569341-9eb8b30979d9?q=80&w=1600&auto=format&fit=crop" alt="Hero">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <div class="hero-meta">Masnur • 14 Mei 2025 • <span class="ms-1">8 menit yang lalu</span></div>
        <h1 class="hero-title">Masjid Besar Nurul Huda Tanjunganom Siap Direnovasi, Ini Tampilan Desain Modernnya</h1>
        <p class="hero-desc">Nganjuk – Pembangunan wajah baru Masjid Besar Nurul Huda Tanjunganom akan resmi dimulai pada awal tahun 2026…</p>
      </div>
    </section>

    <!-- ===== POSTINGAN TERBARU ===== -->
    <section class="mb-4">
      <h2 class="section-title mb-3">Postingan Terbaru</h2>
      <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-md-6 col-lg-4">
          <article class="new-card position-relative">
            <img class="new-thumb" src="https://picsum.photos/seed/a/800/600" alt="">
            <span class="badge-cat">Innovation</span>
            <div class="p-3">
              <h3 class="new-title">Charge Two Devices at the Same Time With This Magnetic Wireless Charging Dock</h3>
              <div class="new-meta">Floyd Miles • 3 Days Ago</div>
            </div>
          </article>
        </div>
        <!-- Card 2 -->
        <div class="col-md-6 col-lg-4">
          <article class="new-card position-relative">
            <img class="new-thumb" src="https://picsum.photos/seed/b/800/600" alt="">
            <span class="badge-cat">Science</span>
            <div class="p-3">
              <h3 class="new-title">Charge Two Devices at the Same Time With This Magnetic Wireless Charging Dock</h3>
              <div class="new-meta">Floyd Miles • 3 Days Ago</div>
            </div>
          </article>
        </div>
        <!-- Card 3 -->
        <div class="col-md-6 col-lg-4">
          <article class="new-card position-relative">
            <img class="new-thumb" src="https://picsum.photos/seed/c/800/600" alt="">
            <span class="badge-cat">Industry</span>
            <div class="p-3">
              <h3 class="new-title">Charge Two Devices at the Same Time With This Magnetic Wireless Charging Dock</h3>
              <div class="new-meta">Floyd Miles • 3 Days Ago</div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== DAFTAR BERITA ===== -->
    <section class="mt-4">
      <h2 class="section-title mb-3">Berita</h2>

      <!-- Row 1 -->
      <div class="row align-items-start post-row">
        <div class="col-lg-6 mb-3 mb-lg-0">
          <img class="post-thumb" src="https://picsum.photos/seed/x1/900/700" alt="">
        </div>
        <div class="col-lg-6">
          <h3 class="post-title">Charge Two Devices at the Same Time With This Magnetic Wireless Charging Dock</h3>
          <div class="post-meta">Floyd Miles • 3 Days Ago</div>
          <p class="post-excerpt">Leverage agile frameworks to provide a robust synopsis for high level overviews. Iterative approaches to corporate strategy foster collaborative thinking to further the overall value proposition…</p>
        </div>
      </div>

      <!-- Row 2 -->
      <div class="row align-items-start post-row">
        <div class="col-lg-6 mb-3 mb-lg-0">
          <img class="post-thumb" src="https://picsum.photos/seed/x2/900/700" alt="">
        </div>
        <div class="col-lg-6">
          <h3 class="post-title">Charge Two Devices at the Same Time With This Magnetic Wireless Charging Dock</h3>
          <div class="post-meta">Floyd Miles • 3 Days Ago</div>
          <p class="post-excerpt">Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward, a new normal that has evolved from generation X is on the runway…</p>
        </div>
      </div>

      <!-- Row 3 -->
      <div class="row align-items-start post-row">
        <div class="col-lg-6 mb-3 mb-lg-0">
          <img class="post-thumb" src="https://picsum.photos/seed/x3/900/700" alt="">
        </div>
        <div class="col-lg-6">
          <h3 class="post-title">Charge Two Devices at the Same Time With This Magnetic Wireless Charging Dock</h3>
          <div class="post-meta">Floyd Miles • 3 Days Ago</div>
          <p class="post-excerpt">Organically grow the holistic world view of disruptive innovation via workplace diversity and empowerment. Bring to the table win-win strategies…</p>
        </div>
      </div>

      <!-- Pagination -->
      <nav class="mt-3">
        <ul class="pagination pag-wrap justify-content-start gap-2">
          <li class="page-item disabled"><a class="page-link" href="#" aria-label="Previous"><i class="bi bi-chevron-left"></i></a></li>
          <li class="page-item active"><a class="page-link" href="#">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><a class="page-link" href="#">4</a></li>
          <li class="page-item"><a class="page-link" href="#">5</a></li>
          <li class="page-item"><a class="page-link" href="#" aria-label="Next"><i class="bi bi-chevron-right"></i></a></li>
        </ul>
      </nav>
    </section>

  </div>
</main>

<?php /* kalau belum ada footer include, kamu bisa pakai footer-lite ini */
if (!file_exists(__DIR__.'/includes/footer.php')): ?>
  <footer class="footer-lite mt-5">
    <div class="container py-5">
      <div class="row g-4">
        <div class="col-lg-4">
          <img src="../img/logo_masjid.png" alt="" height="46" class="mb-3">
          <p class="mb-2">Website resmi Masjid Nurul Huda. Temukan jadwal kegiatan, info layanan (penyewaan fasilitas, banjari, livestreaming), dan akses media sosial kami.</p>
          <div class="d-flex gap-3 fs-5">
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-youtube"></i></a>
            <a href="#"><i class="bi bi-tiktok"></i></a>
          </div>
        </div>
        <div class="col-lg-3">
          <h6 class="fw-bold mb-3">Halaman</h6>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="index.php">Beranda</a></li>
            <li class="mb-2"><a href="profil.php">Profile masjid</a></li>
            <li class="mb-2"><a href="berita.php">Berita</a></li>
            <li class="mb-2"><a href="acara.php">Acara</a></li>
            <li class="mb-2"><a href="pemesanan.php">Pemesanan</a></li>
          </ul>
        </div>
        <div class="col-lg-5">
          <h6 class="fw-bold mb-3">Lokasi</h6>
          <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
            <iframe src="https://www.google.com/maps?q=Masjid%20Cut%20Meutia&output=embed" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>
  </footer>
<?php else: include __DIR__.'/includes/footer.php'; endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
