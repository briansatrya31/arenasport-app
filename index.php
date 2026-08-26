<?php
/**
 * ==========================================================================
 * ARENASPORT - DESKTOP WEB APPLICATION (PHP & DATABASE)
 * Full-width Desktop Layout with Responsive Mobile Support
 * ==========================================================================
 */

require_once __DIR__ . '/db.php';
$pdo = getDBConnection();

// Fetch initial data from Database
$venuesStmt = $pdo->query("SELECT * FROM venues ORDER BY id ASC");
$venues = $venuesStmt->fetchAll();

// Check if user is logged in
$currentUser = null;
if (!empty($_SESSION['user_id'])) {
    $userStmt = $pdo->prepare("SELECT id, name, email, phone, role FROM users WHERE id = :id");
    $userStmt->execute([':id' => $_SESSION['user_id']]);
    $currentUser = $userStmt->fetch();
} else {
    // Default demo user for instant test
    $currentUser = [
        'id' => 1,
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'phone' => '081298765432',
        'role' => 'Gold Member'
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ArenaSport - Platform Booking Lapangan Olahraga Online</title>
  
  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- FontAwesome 6 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <!-- CSS Stylesheet -->
  <link rel="stylesheet" href="styles.css">
</head>
<body class="desktop-web-app">

  <!-- ================= DESKTOP HEADER & NAVIGATION ================= -->
  <header class="main-desktop-navbar">
    <div class="navbar-container">
      <!-- Brand Logo -->
      <div class="desktop-brand" onclick="navigateToScreen('home')">
        <div class="brand-logo-icon">
          <i class="fa-solid fa-futbol"></i>
        </div>
        <span class="brand-name">ArenaSport</span>
      </div>

      <!-- Navigation Links -->
      <nav class="desktop-nav-menu">
        <a href="javascript:void(0)" class="nav-item active" id="menu-home" onclick="navigateToScreen('home')">
          <i class="fa-solid fa-house"></i> Beranda
        </a>
        <a href="javascript:void(0)" class="nav-item" id="menu-fields" onclick="navigateToScreen('home'); document.getElementById('fieldsSection').scrollIntoView({behavior:'smooth'});">
          <i class="fa-solid fa-trophy"></i> Cari Lapangan
        </a>
        <a href="javascript:void(0)" class="nav-item" onclick="applyPromoBannerCode('MAINKAN')">
          <i class="fa-solid fa-tag"></i> Promo Spesial
        </a>
        <a href="javascript:void(0)" class="nav-item" onclick="showBookingHistoryModal()">
          <i class="fa-solid fa-calendar-check"></i> Riwayat Booking
        </a>
      </nav>

      <!-- Search Box in Header -->
      <div class="header-search-bar">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input 
          type="text" 
          id="headerSearchInput" 
          placeholder="Cari lapangan favoritmu..." 
          oninput="handleSearch(this.value)"
        >
      </div>

      <!-- User Actions & Auth Profile -->
      <div class="desktop-user-actions">
        <button class="icon-circle-btn" onclick="toggleFavoriteList()" title="Lapangan Favorit">
          <i class="fa-regular fa-heart"></i>
          <span class="badge-dot" id="favBadgeDot" style="display:none;"></span>
        </button>
        <button class="icon-circle-btn" onclick="showNotifications()" title="Notifikasi">
          <i class="fa-regular fa-bell"></i>
          <span class="badge-dot"></span>
        </button>

        <div id="desktopAuthSlot">
          <?php if ($currentUser): ?>
            <button class="btn-user-profile" onclick="openUserMenu()">
              <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
              <div class="user-text-wrap">
                <span class="user-name-text"><?= htmlspecialchars($currentUser['name']) ?></span>
                <span class="user-role-tag"><?= htmlspecialchars($currentUser['role']) ?></span>
              </div>
              <i class="fa-solid fa-chevron-down caret-icon"></i>
            </button>
          <?php else: ?>
            <button class="btn-primary-login" onclick="openLoginModal()">
              <i class="fa-solid fa-user"></i> Masuk / Daftar
            </button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </header>

  <!-- ================= MAIN WEB APP CONTENT ================= -->
  <main class="main-content-layout">
    <div class="content-wrapper-center">

      <!-- ================= SCREEN 1: HOME PAGE (BERANDA) ================= -->
      <section class="screen-view active" id="screenHome">
        
        <!-- Hero Promo Banner (Diskon 30% Booking Malam Minggu) -->
        <div class="hero-promo-card-desktop" onclick="applyPromoBannerCode('MAINKAN')">
          <div class="promo-bg-pattern"></div>
          <div class="promo-content-left">
            <div class="promo-badge-pill">
              <i class="fa-solid fa-fire"></i> Promo Hari Ini
            </div>
            <h1 class="promo-headline">Diskon 30% Booking Malam Minggu</h1>
            <p class="promo-subtitle">Gunakan kode voucher: <strong>MAINKAN</strong> saat melakukan pembayaran.</p>
            <div class="promo-cta-row">
              <button class="btn-use-voucher">
                <span>Klaim Promo Sekarang</span>
                <i class="fa-solid fa-arrow-right"></i>
              </button>
              <span class="promo-terms">*Berlaku untuk semua jenis lapangan</span>
            </div>
          </div>
          <div class="promo-ball-graphic">
            <i class="fa-solid fa-futbol"></i>
          </div>
        </div>

        <!-- Kategori Lapangan -->
        <div class="section-container">
          <div class="section-header-row">
            <div>
              <h2 class="section-title">Kategori Lapangan</h2>
              <p class="section-subtext">Pilih jenis permukaan lapangan sesuai kebutuhan tim Anda</p>
            </div>
            <button class="section-link-btn" onclick="filterByCategory('all')">Lihat Semua Kategori</button>
          </div>

          <div class="category-grid">
            <!-- Cat 1: Rumput Asli -->
            <div class="category-item active" onclick="filterByCategory('rumput-asli', this)">
              <div class="category-icon-box">
                <i class="fa-solid fa-leaf"></i>
              </div>
              <div class="category-text-wrap">
                <span class="category-label">Rumput Asli</span>
                <span class="category-count">Standar Alami</span>
              </div>
            </div>

            <!-- Cat 2: Sintetis -->
            <div class="category-item" onclick="filterByCategory('sintetis', this)">
              <div class="category-icon-box">
                <i class="fa-solid fa-grip"></i>
              </div>
              <div class="category-text-wrap">
                <span class="category-label">Sintetis</span>
                <span class="category-count">Standar FIFA</span>
              </div>
            </div>

            <!-- Cat 3: Mini Soccer -->
            <div class="category-item" onclick="filterByCategory('mini-soccer', this)">
              <div class="category-icon-box">
                <i class="fa-solid fa-trophy"></i>
              </div>
              <div class="category-text-wrap">
                <span class="category-label">Mini Soccer</span>
                <span class="category-count">7 vs 7 Players</span>
              </div>
            </div>

            <!-- Cat 4: Indoor -->
            <div class="category-item" onclick="filterByCategory('indoor', this)">
              <div class="category-icon-box">
                <i class="fa-solid fa-building"></i>
              </div>
              <div class="category-text-wrap">
                <span class="category-label">Indoor</span>
                <span class="category-count">Vinyl / Interlock</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Lapangan Populer Grid (Loaded from Database) -->
        <div class="section-container" id="fieldsSection">
          <div class="section-header-row">
            <div>
              <h2 class="section-title">Lapangan Populer</h2>
              <p class="section-subtext">Pilihan lapangan sepak bola & mini soccer dengan ulasan terbaik</p>
            </div>
            <button class="section-link-btn" onclick="openMapViewModal()">
              <i class="fa-solid fa-map-location-dot"></i> Tampilkan Peta
            </button>
          </div>

          <div class="fields-grid-layout" id="fieldsListContainer">
            <?php foreach ($venues as $venue): ?>
            <div class="field-card-desktop" data-category="<?= htmlspecialchars($venue['category']) ?>">
              <div class="field-image-wrapper" onclick="goToDetail('<?= htmlspecialchars($venue['slug']) ?>')">
                <img 
                  src="<?= htmlspecialchars($venue['image_url']) ?>" 
                  alt="<?= htmlspecialchars($venue['name']) ?>" 
                  class="field-img"
                  loading="lazy"
                >
                <div class="rating-floating-badge">
                  <i class="fa-solid fa-star star-icon"></i>
                  <span><?= htmlspecialchars($venue['rating']) ?></span>
                </div>
                <button class="fav-heart-btn" onclick="toggleFavorite(event, '<?= htmlspecialchars($venue['slug']) ?>')" title="Favorit">
                  <i class="fa-regular fa-heart"></i>
                </button>
                <div class="field-court-pill"><?= htmlspecialchars($venue['court_type']) ?></div>
              </div>

              <div class="field-info-body">
                <div class="field-main-info" onclick="goToDetail('<?= htmlspecialchars($venue['slug']) ?>')">
                  <h3 class="field-name"><?= htmlspecialchars($venue['name']) ?></h3>
                  <p class="field-location">
                    <i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($venue['location']) ?>
                  </p>
                </div>

                <div class="field-action-footer">
                  <div class="field-price-tag">
                    <span class="price-value">Rp <?= number_format($venue['base_price'], 0, ',', '.') ?></span>
                    <span class="price-unit">/ jam</span>
                  </div>
                  <div class="field-btn-group">
                    <button class="btn-detail-outline" onclick="goToDetail('<?= htmlspecialchars($venue['slug']) ?>')">
                      Detail
                    </button>
                    <button class="btn-pesan-pill" onclick="goToSchedule('<?= htmlspecialchars($venue['slug']) ?>')">
                      Pesan
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Cari Berdasarkan Lokasi Banner Card -->
        <div class="location-gps-banner-desktop">
          <div class="gps-banner-content">
            <div class="gps-icon-badge">
              <i class="fa-solid fa-location-crosshairs"></i>
            </div>
            <div class="gps-text-block">
              <h3 class="gps-card-title">Cari Berdasarkan Lokasi Terdekat</h3>
              <p class="gps-card-desc">
                Aktifkan GPS perangkat Anda untuk menemukan lapangan mini soccer dan futsal dalam radius 5 km dari posisi Anda saat ini.
              </p>
            </div>
            <button class="btn-gps-action-desktop" onclick="requestGPSLocation()">
              <i class="fa-solid fa-location-arrow"></i>
              <span>Aktifkan GPS &amp; Cari</span>
            </button>
          </div>
          <div class="gps-map-watermark">
            <i class="fa-solid fa-map-location-dot"></i>
          </div>
        </div>

      </section>


      <!-- ================= SCREEN 2: DETAIL LAPANGAN ================= -->
      <section class="screen-view" id="screenDetail">
        
        <!-- Breadcrumb / Back Navigation -->
        <div class="desktop-breadcrumb-bar">
          <button class="btn-back-breadcrumb" onclick="navigateBack()">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
          </button>
          <div class="breadcrumb-trail">
            <span>Beranda</span> &gt; <span>Lapangan</span> &gt; <strong id="breadcrumbVenueName">Stadion Hijau Pratama</strong>
          </div>
          <div class="breadcrumb-actions">
            <button class="btn-icon-sub" onclick="shareVenue()" title="Bagikan">
              <i class="fa-solid fa-share-nodes"></i> Bagikan
            </button>
            <button class="btn-icon-sub" id="detailFavBtn" onclick="toggleFavorite(event, 'stadion-hijau-pratama')" title="Favorit">
              <i class="fa-regular fa-heart"></i> Simpan
            </button>
          </div>
        </div>

        <!-- 2-Column Desktop Grid Layout -->
        <div class="desktop-split-layout">
          
          <!-- LEFT COLUMN: Gallery & Details -->
          <div class="split-main-col">
            
            <!-- Gallery Grid (1 Large Left + 2 Stacked Right) -->
            <div class="detail-gallery-grid-desktop">
              <div class="gallery-main" onclick="openGalleryLightbox(0)">
                <img 
                  src="https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=1200&q=80" 
                  alt="Stadion Hijau Pratama View" 
                  id="detailMainImg"
                >
                <div class="gallery-zoom-hint"><i class="fa-solid fa-expand"></i> Lihat Foto Penuh</div>
              </div>
              <div class="gallery-side-stack">
                <div class="gallery-thumb" onclick="openGalleryLightbox(1)">
                  <img 
                    src="https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=600&q=80" 
                    alt="Turf Grass Close up"
                  >
                </div>
                <div class="gallery-thumb more-photos" onclick="openGalleryLightbox(2)">
                  <img 
                    src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=600&q=80" 
                    alt="Locker & Indoor Facility"
                  >
                  <div class="thumb-overlay-badge">+5 Foto Lainnya</div>
                </div>
              </div>
            </div>

            <!-- Title & Rating Header -->
            <div class="detail-header-block">
              <div class="popularity-badge">
                <span># TERPOPULER DI JAKARTA</span>
              </div>
              <h1 class="detail-venue-name" id="detailVenueName">Stadion Hijau Pratama</h1>
              
              <div class="detail-meta-rating">
                <div class="rating-stars">
                  <i class="fa-solid fa-star star-filled"></i>
                  <strong class="rating-score">4.8</strong>
                  <span class="review-count">(120+ Ulasan Pengguna)</span>
                </div>
                <span class="meta-separator">•</span>
                <div class="availability-status">
                  <span class="status-dot-green"></span>
                  <span class="status-text">Tersedia Hari Ini</span>
                </div>
                <span class="meta-separator">•</span>
                <div class="location-tag">
                  <i class="fa-solid fa-location-dot"></i> Jakarta Pusat
                </div>
              </div>
            </div>

            <!-- Tentang Lapangan -->
            <div class="detail-section-card">
              <h3 class="detail-card-heading">Tentang Lapangan</h3>
              <p class="detail-description-text" id="detailDescText">
                Stadion Hijau Pratama menawarkan pengalaman bermain sepak bola kelas dunia dengan rumput sintetis standar FIFA. Terletak di pusat kota dengan akses mudah, lapangan ini dirancang untuk pertandingan intensitas tinggi maupun latihan santai bersama teman. Keamanan dan kenyamanan Anda adalah prioritas kami.
              </p>
            </div>

            <!-- Fasilitas Unggulan (4 Items) -->
            <div class="detail-section-card">
              <h3 class="detail-card-heading">Fasilitas Unggulan</h3>
              <div class="facilities-grid-desktop">
                <div class="facility-card-item">
                  <div class="facility-icon-circle">
                    <i class="fa-solid fa-square-parking"></i>
                  </div>
                  <div class="facility-text">
                    <strong>Parkir Luas</strong>
                    <span>Mobil &amp; Motor Aman</span>
                  </div>
                </div>

                <div class="facility-card-item">
                  <div class="facility-icon-circle">
                    <i class="fa-solid fa-shower"></i>
                  </div>
                  <div class="facility-text">
                    <strong>Ruang Ganti</strong>
                    <span>Loker &amp; Shower Bersih</span>
                  </div>
                </div>

                <div class="facility-card-item">
                  <div class="facility-icon-circle">
                    <i class="fa-solid fa-lightbulb"></i>
                  </div>
                  <div class="facility-text">
                    <strong>Lampu Malam</strong>
                    <span>Penerangan LED Standar</span>
                  </div>
                </div>

                <div class="facility-card-item">
                  <div class="facility-icon-circle">
                    <i class="fa-solid fa-wifi"></i>
                  </div>
                  <div class="facility-text">
                    <strong>Free WiFi</strong>
                    <span>Koneksi Cepat Area Cafe</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Lokasi & Peta -->
            <div class="detail-section-card">
              <div class="block-header-inline">
                <h3 class="detail-card-heading">Lokasi Lapangan</h3>
                <a href="javascript:void(0)" class="location-direction-link" onclick="openDirectionsMap()">
                  Petunjuk Arah <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
              </div>
              
              <p class="location-address-text" id="detailAddressText">
                Jl. Atletik No. 45, Jakarta Pusat, DKI Jakarta
              </p>

              <!-- Interactive Map Preview Banner -->
              <div class="map-preview-banner-desktop" onclick="openDirectionsMap()">
                <div class="map-bg-graphics">
                  <div class="map-road road-1"></div>
                  <div class="map-road road-2"></div>
                </div>
                <div class="map-center-pin">
                  <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="map-hover-hint">
                  <i class="fa-solid fa-map"></i> Buka Google Maps
                </div>
              </div>
            </div>

          </div>

          <!-- RIGHT COLUMN: Sticky Booking Widget -->
          <div class="split-sidebar-col">
            <div class="sticky-booking-widget-card">
              <div class="widget-header">
                <span class="widget-label">Tarif Sewa Lapangan</span>
                <div class="widget-price-wrap">
                  <span class="widget-price" id="detailBottomPrice">Rp 250.000</span>
                  <span class="widget-unit">/ jam</span>
                </div>
              </div>

              <div class="widget-divider"></div>

              <!-- Pilih Jadwal Tersedia (Date Selector) -->
              <div class="widget-section">
                <label class="widget-input-label">Pilih Jadwal Tersedia:</label>
                <div class="schedule-pills-wrap">
                  <button class="date-pill active" onclick="selectDetailDate(this, 'Sen, 22 Mei')">
                    <span>Sen, 22 Mei</span>
                  </button>
                  <button class="date-pill" onclick="selectDetailDate(this, 'Sel, 23 Mei')">
                    <span>Sel, 23 Mei</span>
                  </button>
                  <button class="date-pill" onclick="selectDetailDate(this, 'Rab, 24 Mei')">
                    <span>Rab, 24 Mei</span>
                  </button>
                  <button class="date-pill" onclick="selectDetailDate(this, 'Kam, 25 Mei')">
                    <span>Kam, 25 Mei</span>
                  </button>
                </div>
              </div>

              <!-- Benefits List -->
              <ul class="widget-benefits-list">
                <li><i class="fa-solid fa-check text-green"></i> Konfirmasi Booking Instan</li>
                <li><i class="fa-solid fa-check text-green"></i> Gratis Bola &amp; Rompi Tim</li>
                <li><i class="fa-solid fa-check text-green"></i> Pembatalan Gratis s/d 48 Jam</li>
              </ul>

              <!-- CTA Button -->
              <button class="btn-widget-cta" onclick="goToSchedule('stadion-hijau-pratama')">
                <i class="fa-solid fa-calendar-plus"></i>
                <span>Pesan Sekarang</span>
              </button>

              <div class="widget-footer-note">
                <i class="fa-solid fa-shield-halved text-green"></i> Transaksi dijamin aman &amp; terenkripsi SSL 256-bit
              </div>
            </div>
          </div>

        </div>
      </section>


      <!-- ================= SCREEN 4: JADWAL SEWA ================= -->
      <section class="screen-view" id="screenSchedule">
        
        <!-- Breadcrumb / Back -->
        <div class="desktop-breadcrumb-bar">
          <button class="btn-back-breadcrumb" onclick="navigateBack()">
            <i class="fa-solid fa-arrow-left"></i> Kembali
          </button>
          <div class="breadcrumb-trail">
            <span>Beranda</span> &gt; <span>Pilih Jadwal</span> &gt; <strong id="scheduleBreadcrumbName">Arena Futsal Pro-1</strong>
          </div>
        </div>

        <div class="desktop-split-layout">
          
          <!-- LEFT COLUMN: Calendar & Slot Selector -->
          <div class="split-main-col">
            
            <!-- Venue Summary Card Header -->
            <div class="schedule-venue-header-desktop">
              <div class="venue-thumb-box-desktop">
                <img 
                  src="https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=400&q=80" 
                  alt="Arena Futsal Pro-1" 
                  id="scheduleVenueImg"
                >
              </div>
              <div class="venue-header-text-desktop">
                <h2 class="schedule-venue-name" id="scheduleVenueName">Arena Futsal Pro-1</h2>
                <p class="schedule-venue-location" id="scheduleVenueLoc">
                  <i class="fa-solid fa-location-dot"></i> Jakarta Selatan, DKI Jakarta
                </p>
                <div class="schedule-venue-rate">
                  <span class="rate-price" id="scheduleVenueRate">Rp 150.000</span>
                  <span class="rate-unit">/ jam</span>
                </div>
              </div>
            </div>

            <!-- Pilih Tanggal Section -->
            <div class="detail-section-card">
              <div class="schedule-section-header">
                <div>
                  <h3 class="detail-card-heading">Pilih Tanggal Booking</h3>
                  <p class="section-subtext">Tentukan tanggal main sepak bola atau mini soccer</p>
                </div>
                <span class="calendar-month-badge-desktop" id="scheduleMonthText">
                  <i class="fa-regular fa-calendar"></i> Mei 2024
                </span>
              </div>

              <div class="date-calendar-desktop-row">
                <!-- Date Item 1 (Active) -->
                <div class="date-card-desktop active" onclick="selectBookingDate(this, '20', 'Sen', '20 Mei 2024')">
                  <span class="date-day-name">Senin</span>
                  <span class="date-number">20</span>
                  <span class="date-month-sm">Mei</span>
                </div>

                <!-- Date Item 2 -->
                <div class="date-card-desktop" onclick="selectBookingDate(this, '21', 'Sel', '21 Mei 2024')">
                  <span class="date-day-name">Selasa</span>
                  <span class="date-number">21</span>
                  <span class="date-month-sm">Mei</span>
                </div>

                <!-- Date Item 3 -->
                <div class="date-card-desktop" onclick="selectBookingDate(this, '22', 'Rab', '22 Mei 2024')">
                  <span class="date-day-name">Rabu</span>
                  <span class="date-number">22</span>
                  <span class="date-month-sm">Mei</span>
                </div>

                <!-- Date Item 4 -->
                <div class="date-card-desktop" onclick="selectBookingDate(this, '23', 'Kam', '23 Mei 2024')">
                  <span class="date-day-name">Kamis</span>
                  <span class="date-number">23</span>
                  <span class="date-month-sm">Mei</span>
                </div>

                <!-- Date Item 5 -->
                <div class="date-card-desktop" onclick="selectBookingDate(this, '24', 'Jum', '24 Mei 2024')">
                  <span class="date-day-name">Jumat</span>
                  <span class="date-number">24</span>
                  <span class="date-month-sm">Mei</span>
                </div>
              </div>
            </div>

            <!-- Pilih Waktu Grid (3x3 matching wireframe) -->
            <div class="detail-section-card">
              <div class="schedule-section-header">
                <div>
                  <h3 class="detail-card-heading">Pilih Slot Waktu</h3>
                  <p class="section-subtext">Pilih satu atau beberapa sesi jam bermain</p>
                </div>
                <div class="slot-legend-row">
                  <span class="legend-item"><span class="dot-legend-full"></span> Penuh</span>
                  <span class="legend-item"><span class="dot-legend-avail"></span> Tersedia</span>
                </div>
              </div>

              <!-- 3x3 Time Slot Grid Matching Mockup -->
              <div class="time-slots-grid-desktop" id="timeSlotsGrid">
                <div class="time-slot-card-desktop" onclick="toggleTimeSlot(this, '08:00', 150000)">
                  <span class="slot-time">08:00</span>
                  <span class="slot-status-avail">Tersedia</span>
                </div>

                <div class="time-slot-card-desktop" onclick="toggleTimeSlot(this, '10:00', 150000)">
                  <span class="slot-time">10:00</span>
                  <span class="slot-status-avail">Tersedia</span>
                </div>

                <div class="time-slot-card-desktop disabled-slot" title="Jadwal ini sudah terisi penuh">
                  <span class="slot-time">12:00</span>
                  <span class="slot-status-full">Penuh</span>
                </div>

                <div class="time-slot-card-desktop" onclick="toggleTimeSlot(this, '14:00', 150000)">
                  <span class="slot-time">14:00</span>
                  <span class="slot-price-tag">Rp 150k</span>
                </div>

                <div class="time-slot-card-desktop" onclick="toggleTimeSlot(this, '16:00', 150000)">
                  <span class="slot-time">16:00</span>
                  <span class="slot-price-tag">Rp 150k</span>
                </div>

                <div class="time-slot-card-desktop" onclick="toggleTimeSlot(this, '18:00', 180000)">
                  <span class="slot-time">18:00</span>
                  <span class="slot-price-tag">Rp 180k</span>
                </div>

                <div class="time-slot-card-desktop" onclick="toggleTimeSlot(this, '20:00', 200000)">
                  <span class="slot-time">20:00</span>
                  <span class="slot-price-tag">Rp 200k</span>
                </div>

                <div class="time-slot-card-desktop" onclick="toggleTimeSlot(this, '22:00', 200000)">
                  <span class="slot-time">22:00</span>
                  <span class="slot-price-tag">Rp 200k</span>
                </div>

                <div class="time-slot-card-desktop" onclick="toggleTimeSlot(this, '00:00', 150000)">
                  <span class="slot-time">00:00</span>
                  <span class="slot-status-avail">Tersedia</span>
                </div>
              </div>
            </div>

            <!-- Cancellation Policy Box -->
            <div class="cancellation-policy-box-desktop">
              <div class="policy-icon">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
              <div class="policy-content">
                <strong>Kebijakan Pembatalan &amp; Garansi</strong>
                <p class="policy-text">
                  Pembatalan gratis hingga 48 jam sebelum jadwal dimulai. Uang kembali 100% langsung ke e-wallet Anda. Harap membaca pertanggungjawaban olahraga yang berlaku.
                </p>
              </div>
            </div>

          </div>

          <!-- RIGHT COLUMN: Sticky Schedule Summary -->
          <div class="split-sidebar-col">
            <div class="sticky-booking-widget-card">
              <h3 class="widget-title">Ringkasan Sesi</h3>

              <div class="selected-schedule-info">
                <div class="info-row">
                  <span class="lbl"><i class="fa-regular fa-calendar"></i> Tanggal:</span>
                  <strong class="val" id="summarySelectedDateText">Senin, 20 Mei 2024</strong>
                </div>
                <div class="info-row">
                  <span class="lbl"><i class="fa-regular fa-clock"></i> Sesi Terpilih:</span>
                  <strong class="val text-green" id="scheduleSessionCount">0 sesi dipilih</strong>
                </div>
              </div>

              <div class="widget-divider"></div>

              <div class="widget-price-summary-row">
                <span class="total-lbl">Total Biaya:</span>
                <span class="total-amt" id="scheduleTotalCost">Rp 0</span>
              </div>

              <button class="btn-widget-cta" id="btnScheduleProceed" onclick="proceedToCheckout()" disabled>
                <span>Lanjut ke Konfirmasi</span>
                <i class="fa-solid fa-arrow-right"></i>
              </button>

              <p class="widget-help-text">
                <i class="fa-solid fa-circle-info"></i> Pilih minimal satu slot jam bermain untuk melanjutkan ke pembayaran.
              </p>
            </div>
          </div>

        </div>
      </section>


      <!-- ================= SCREEN 3: KONFIRMASI & PEMBAYARAN ================= -->
      <section class="screen-view" id="screenCheckout">
        
        <!-- Step Wizard Desktop Indicator -->
        <div class="desktop-wizard-bar">
          <div class="wizard-step-desktop completed">
            <div class="step-circle"><i class="fa-solid fa-check"></i></div>
            <div class="step-text">
              <span class="step-num">Langkah 1</span>
              <strong class="step-name">Pilih Jadwal</strong>
            </div>
          </div>
          <div class="wizard-connector active"></div>

          <div class="wizard-step-desktop active">
            <div class="step-circle">2</div>
            <div class="step-text">
              <span class="step-num">Langkah 2</span>
              <strong class="step-name">Konfirmasi Pesanan</strong>
            </div>
          </div>
          <div class="wizard-connector"></div>

          <div class="wizard-step-desktop">
            <div class="step-circle">3</div>
            <div class="step-text">
              <span class="step-num">Langkah 3</span>
              <strong class="step-name">Pembayaran Selesai</strong>
            </div>
          </div>
        </div>

        <div class="desktop-split-layout">
          
          <!-- LEFT COLUMN: Venue Details & Payment Methods -->
          <div class="split-main-col">
            
            <!-- Venue Summary Card -->
            <div class="checkout-summary-card-desktop">
              <div class="checkout-venue-banner-desktop">
                <img 
                  src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=800&q=80" 
                  alt="Arena Sport Kuningan" 
                  class="checkout-venue-img"
                  id="checkoutVenueImg"
                >
                <div class="checkout-venue-badge">Rumput Sintetis FIFA</div>
              </div>

              <div class="checkout-venue-details-desktop">
                <div class="checkout-venue-header-row">
                  <div>
                    <h3 class="checkout-venue-name" id="checkoutVenueName">Arena Sport Kuningan</h3>
                    <p class="checkout-venue-loc" id="checkoutVenueLoc">
                      <i class="fa-solid fa-location-dot"></i> Jakarta Selatan, DKI Jakarta
                    </p>
                  </div>
                  <span class="verified-partner-tag"><i class="fa-solid fa-certificate"></i> Verified Arena</span>
                </div>

                <div class="checkout-meta-grid-desktop">
                  <div class="meta-item-box">
                    <div class="meta-item-label">
                      <i class="fa-regular fa-calendar text-green"></i>
                      <span>Tanggal Booking</span>
                    </div>
                    <strong class="meta-item-val" id="checkoutDateText">Sabtu, 24 Mei 2024</strong>
                  </div>

                  <div class="meta-item-box">
                    <div class="meta-item-label">
                      <i class="fa-regular fa-clock text-green"></i>
                      <span>Waktu &amp; Durasi</span>
                    </div>
                    <strong class="meta-item-val" id="checkoutTimeText">19:00 - 21:00 (2 Jam)</strong>
                  </div>

                  <div class="meta-item-box">
                    <div class="meta-item-label">
                      <i class="fa-regular fa-futbol text-green"></i>
                      <span>Jenis Lapangan</span>
                    </div>
                    <strong class="meta-item-val" id="checkoutCourtText">Lapangan A (Vinyl)</strong>
                  </div>
                </div>
              </div>
            </div>

            <!-- Metode Pembayaran -->
            <div class="detail-section-card">
              <h3 class="detail-card-heading">Pilih Metode Pembayaran</h3>
              <p class="section-subtext">Semua transaksi dienkripsi dengan standar keamanan perbankan</p>

              <div class="payment-methods-grid-desktop">
                <!-- Option 1: E-Wallet -->
                <label class="payment-card-desktop active" onclick="selectPaymentMethod('ewallet', this)">
                  <div class="payment-icon-box ewallet-icon">
                    <i class="fa-solid fa-wallet"></i>
                  </div>
                  <div class="payment-text-info">
                    <strong class="payment-name">E-Wallet (Gopay / OVO / Dana)</strong>
                    <span class="payment-sub">Konfirmasi Instan 24 Jam Otomatis</span>
                  </div>
                  <div class="custom-radio-circle">
                    <div class="radio-inner-dot"></div>
                  </div>
                </label>

                <!-- Option 2: Virtual Account -->
                <label class="payment-card-desktop" onclick="selectPaymentMethod('va', this)">
                  <div class="payment-icon-box bank-icon">
                    <i class="fa-solid fa-building-columns"></i>
                  </div>
                  <div class="payment-text-info">
                    <strong class="payment-name">Transfer Bank (Virtual Account)</strong>
                    <span class="payment-sub">BCA, Mandiri, BRI, BNI</span>
                  </div>
                  <div class="custom-radio-circle">
                    <div class="radio-inner-dot"></div>
                  </div>
                </label>

                <!-- Option 3: QRIS Quick Pay -->
                <label class="payment-card-desktop" onclick="selectPaymentMethod('qris', this)">
                  <div class="payment-icon-box qris-icon">
                    <i class="fa-solid fa-qrcode"></i>
                  </div>
                  <div class="payment-text-info">
                    <strong class="payment-name">QRIS Quick Pay</strong>
                    <span class="payment-sub">Scan dari semua m-Banking &amp; E-Wallet</span>
                  </div>
                  <div class="custom-radio-circle">
                    <div class="radio-inner-dot"></div>
                  </div>
                </label>
              </div>
            </div>

          </div>

          <!-- RIGHT COLUMN: Ringkasan Biaya & Pay Button -->
          <div class="split-sidebar-col">
            <div class="cost-summary-card-desktop">
              <h3 class="widget-title">RINGKASAN BIAYA</h3>

              <div class="cost-breakdown-list">
                <div class="cost-row">
                  <span class="cost-label" id="costRentalLabel">Sewa Lapangan (2 Jam)</span>
                  <span class="cost-val" id="costRentalVal">Rp 300.000</span>
                </div>

                <div class="cost-row">
                  <span class="cost-label">Biaya Layanan Sistem</span>
                  <span class="cost-val">Rp 2.500</span>
                </div>

                <div class="cost-row discount-row" id="promoDiscountRow">
                  <span class="cost-label"><i class="fa-solid fa-tag"></i> PROMO "MAINKAN"</span>
                  <span class="cost-val discount-val" id="costPromoVal">- Rp 15.000</span>
                </div>

                <!-- Promo Code Input Box -->
                <div class="promo-input-row-desktop">
                  <div class="promo-field-wrap">
                    <i class="fa-solid fa-ticket promo-field-icon"></i>
                    <input type="text" id="promoCodeInput" placeholder="KODE PROMO" value="MAINKAN">
                  </div>
                  <button class="btn-apply-promo" onclick="applyCustomPromo()">Terapkan</button>
                </div>

                <div class="cost-divider"></div>

                <div class="cost-total-row-desktop">
                  <span class="total-label">Total Pembayaran</span>
                  <span class="total-amount" id="costFinalTotal">Rp 287.500</span>
                </div>
              </div>

              <!-- SSL Guarantee Note -->
              <div class="ssl-guarantee-note-desktop">
                <i class="fa-solid fa-shield-check text-green"></i>
                <span class="ssl-text">Pembayaran aman dengan enkripsi SSL 256-bit</span>
              </div>

              <!-- CTA Pay Button -->
              <button class="btn-pay-now-desktop" onclick="executePayment()">
                <span>Bayar Sekarang</span>
                <i class="fa-solid fa-arrow-right"></i>
              </button>
            </div>
          </div>

        </div>
      </section>

    </div>
  </main>


  <!-- ================= MODALS & POPUPS ================= -->

  <!-- 1. LOGIN / REGISTER MODAL -->
  <div class="app-modal-backdrop" id="loginModalBackdrop" style="display: none;">
    <div class="app-modal-dialog">
      <button class="modal-close-btn" onclick="closeLoginModal()">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="auth-modal-header">
        <div class="auth-logo-badge">
          <i class="fa-solid fa-futbol"></i>
        </div>
        <h3 class="auth-title" id="authModalTitle">Masuk ke ArenaSport</h3>
        <p class="auth-subtitle" id="authModalSubtitle">Nikmati kemudahan booking lapangan futsal &amp; mini soccer terbaik.</p>
      </div>

      <div class="auth-tabs-bar">
        <button class="auth-tab-btn active" id="tabBtnLogin" onclick="switchAuthTab('login')">Masuk</button>
        <button class="auth-tab-btn" id="tabBtnRegister" onclick="switchAuthTab('register')">Daftar Akun</button>
      </div>

      <!-- Quick 1-Click Demo Login Button -->
      <div class="demo-quick-login-card">
        <div class="demo-info">
          <strong><i class="fa-solid fa-bolt text-amber"></i> Quick Demo Login</strong>
          <span>Masuk otomatis sebagai Budi Santoso (Member)</span>
        </div>
        <button class="btn-demo-quick" onclick="doDemoLogin()">1-Klik Masuk</button>
      </div>

      <div class="auth-divider"><span>atau masuk dengan email</span></div>

      <!-- Login Form -->
      <form id="loginForm" onsubmit="handleLoginForm(event)">
        <div class="form-group">
          <label class="form-label">Email atau No. Handphone</label>
          <div class="input-with-icon">
            <i class="fa-regular fa-envelope input-icon"></i>
            <input type="text" id="loginEmail" class="form-input" placeholder="contoh: budi@gmail.com" required value="budi@example.com">
          </div>
        </div>

        <div class="form-group">
          <div class="form-label-between">
            <label class="form-label">Kata Sandi</label>
            <a href="javascript:void(0)" class="link-forgot-pwd" onclick="showToast('Link reset kata sandi dikirim!')">Lupa Sandi?</a>
          </div>
          <div class="input-with-icon">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" id="loginPassword" class="form-input" placeholder="Masukkan sandi..." required value="password123">
            <button type="button" class="btn-toggle-pwd" onclick="togglePasswordVisibility('loginPassword')">
              <i class="fa-regular fa-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-auth-submit">
          Masuk Sekarang
        </button>
      </form>

      <!-- Register Form -->
      <form id="registerForm" onsubmit="handleRegisterForm(event)" style="display: none;">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <div class="input-with-icon">
            <i class="fa-regular fa-user input-icon"></i>
            <input type="text" id="regName" class="form-input" placeholder="Nama lengkap Anda" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Email</label>
          <div class="input-with-icon">
            <i class="fa-regular fa-envelope input-icon"></i>
            <input type="email" id="regEmail" class="form-input" placeholder="nama@email.com" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">No. WhatsApp / HP</label>
          <div class="input-with-icon">
            <i class="fa-solid fa-phone input-icon"></i>
            <input type="tel" id="regPhone" class="form-input" placeholder="08123456789" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Kata Sandi Baru</label>
          <div class="input-with-icon">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" id="regPassword" class="form-input" placeholder="Minimal 6 karakter" required>
          </div>
        </div>

        <button type="submit" class="btn-auth-submit">
          Buat Akun Baru
        </button>
      </form>

      <div class="auth-social-buttons">
        <button class="btn-social-oauth" onclick="doSocialLogin('Google')">
          <i class="fa-brands fa-google text-red"></i> Google
        </button>
        <button class="btn-social-oauth" onclick="doSocialLogin('Apple')">
          <i class="fa-brands fa-apple"></i> Apple
        </button>
      </div>

    </div>
  </div>


  <!-- 2. PAYMENT SUCCESS & E-TICKET RECEIPT MODAL -->
  <div class="app-modal-backdrop" id="ticketModalBackdrop" style="display: none;">
    <div class="app-modal-dialog receipt-dialog">
      <button class="modal-close-btn" onclick="closeTicketModal()">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="success-animation-badge">
        <i class="fa-solid fa-check"></i>
      </div>

      <h3 class="receipt-headline">Pembayaran Berhasil!</h3>
      <p class="receipt-subhead">Booking Anda telah tersimpan di Database dan dikonfirmasi secara otomatis oleh sistem ArenaSport.</p>

      <!-- E-Ticket Card -->
      <div class="eticket-card">
        <div class="eticket-header">
          <div class="eticket-brand">
            <i class="fa-solid fa-futbol"></i>
            <span>ArenaSport Pass</span>
          </div>
          <span class="eticket-booking-id" id="ticketCode">#BK-20240524</span>
        </div>

        <div class="eticket-body">
          <h4 class="eticket-venue" id="ticketVenue">Arena Sport Kuningan</h4>
          <p class="eticket-location" id="ticketLocation">Jakarta Selatan, DKI Jakarta</p>
          
          <div class="eticket-info-grid">
            <div class="info-cell">
              <span class="info-cell-lbl">Tanggal</span>
              <strong class="info-cell-val" id="ticketDate">24 Mei 2024</strong>
            </div>
            <div class="info-cell">
              <span class="info-cell-lbl">Waktu</span>
              <strong class="info-cell-val" id="ticketTime">19:00 - 21:00</strong>
            </div>
            <div class="info-cell">
              <span class="info-cell-lbl">Pemesan</span>
              <strong class="info-cell-val" id="ticketCustomer">Budi Santoso</strong>
            </div>
            <div class="info-cell">
              <span class="info-cell-lbl">Status</span>
              <strong class="info-cell-val text-green">LUNAS</strong>
            </div>
          </div>

          <div class="eticket-qr-box">
            <div class="qr-code-placeholder">
              <i class="fa-solid fa-qrcode"></i>
            </div>
            <span class="qr-hint">Tunjukkan QR ini kepada staf lapangan saat tiba</span>
          </div>
        </div>

        <div class="eticket-footer">
          <button class="btn-eticket-action" onclick="printOrSaveTicket()">
            <i class="fa-solid fa-file-pdf"></i> Download PDF
          </button>
          <button class="btn-eticket-action primary" onclick="closeTicketModal(); navigateToScreen('home');">
            Kembali ke Beranda
          </button>
        </div>
      </div>

    </div>
  </div>


  <!-- 3. USER PROFILE / MENU MODAL -->
  <div class="app-modal-backdrop" id="userMenuModalBackdrop" style="display: none;">
    <div class="app-modal-dialog small-dialog">
      <button class="modal-close-btn" onclick="closeUserMenu()">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="user-menu-header">
        <div class="user-big-avatar" id="userMenuAvatar">
          <i class="fa-solid fa-user"></i>
        </div>
        <div class="user-menu-text">
          <h4 class="user-full-name" id="userMenuName">Budi Santoso</h4>
          <span class="user-email-text" id="userMenuEmail">budi@example.com</span>
          <span class="user-member-badge"><i class="fa-solid fa-crown text-amber"></i> Gold Member</span>
        </div>
      </div>

      <div class="user-menu-nav-list">
        <button class="user-nav-item" onclick="showBookingHistoryModal(); closeUserMenu();">
          <i class="fa-solid fa-receipt"></i>
          <span>Riwayat Pemesanan (Database)</span>
          <i class="fa-solid fa-chevron-right chevron"></i>
        </button>
        <button class="user-nav-item" onclick="toggleFavoriteList(); closeUserMenu();">
          <i class="fa-solid fa-heart"></i>
          <span>Lapangan Favorit</span>
          <i class="fa-solid fa-chevron-right chevron"></i>
        </button>
        <button class="user-nav-item" onclick="showToast('Fitur kupon promo aktif!'); closeUserMenu();">
          <i class="fa-solid fa-tag"></i>
          <span>Kupon &amp; Promo Saya</span>
          <i class="fa-solid fa-chevron-right chevron"></i>
        </button>
        <button class="user-nav-item" onclick="showToast('Pengaturan akun!'); closeUserMenu();">
          <i class="fa-solid fa-gear"></i>
          <span>Pengaturan Akun</span>
          <i class="fa-solid fa-chevron-right chevron"></i>
        </button>
        <button class="user-nav-item text-danger" onclick="doLogout()">
          <i class="fa-solid fa-arrow-right-from-bracket"></i>
          <span>Keluar dari Akun</span>
        </button>
      </div>
    </div>
  </div>


  <!-- 4. BOOKING HISTORY MODAL -->
  <div class="app-modal-backdrop" id="historyModalBackdrop" style="display: none;">
    <div class="app-modal-dialog">
      <button class="modal-close-btn" onclick="closeBookingHistoryModal()">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="modal-title-row">
        <i class="fa-solid fa-calendar-check modal-icon-title"></i>
        <h3 class="modal-heading">Riwayat Booking (Database)</h3>
      </div>

      <div class="booking-history-list" id="bookingHistoryContainer">
        <!-- Injected via JavaScript from PHP API -->
      </div>
    </div>
  </div>


  <!-- 5. MAP / GPS PICKER MODAL -->
  <div class="app-modal-backdrop" id="mapModalBackdrop" style="display: none;">
    <div class="app-modal-dialog map-dialog">
      <button class="modal-close-btn" onclick="closeMapModal()">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="modal-title-row">
        <i class="fa-solid fa-location-dot modal-icon-title text-green"></i>
        <h3 class="modal-heading">Peta Lapangan Terdekat</h3>
      </div>

      <div class="simulated-map-container">
        <div class="map-interactive-bg">
          <div class="map-marker pin-1" onclick="showToast('Stadion Hijau Pratama (1.2 km)')">
            <i class="fa-solid fa-location-dot"></i>
            <span class="marker-bubble">Stadion Hijau Pratama</span>
          </div>
          <div class="map-marker pin-2" onclick="showToast('Galaxy Mini Soccer (2.5 km)')">
            <i class="fa-solid fa-location-dot"></i>
            <span class="marker-bubble">Galaxy Mini Soccer</span>
          </div>
          <div class="map-marker pin-3" onclick="showToast('Arena Futsal Pro-1 (3.1 km)')">
            <i class="fa-solid fa-location-dot"></i>
            <span class="marker-bubble">Arena Futsal Pro-1</span>
          </div>
        </div>
      </div>

      <p class="map-modal-note">
        <i class="fa-solid fa-circle-info"></i> GPS aktif: Menampilkan lapangan sepak bola &amp; mini soccer dalam radius 5 km dari lokasi Anda.
      </p>
    </div>
  </div>

  <!-- TOAST NOTIFICATION CONTAINER -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- Footer Desktop -->
  <footer class="main-desktop-footer">
    <div class="footer-container">
      <div class="footer-col-brand">
        <div class="desktop-brand">
          <div class="brand-logo-icon">
            <i class="fa-solid fa-futbol"></i>
          </div>
          <span class="brand-name">ArenaSport</span>
        </div>
        <p class="footer-desc">
          Platform pemesanan lapangan olahraga futsal, mini soccer, dan sepak bola online terlengkap, tercepat, dan bergaransi resmi.
        </p>
      </div>

      <div class="footer-col-links">
        <h4>Kategori Lapangan</h4>
        <a href="javascript:void(0)" onclick="filterByCategory('rumput-asli')">Rumput Asli</a>
        <a href="javascript:void(0)" onclick="filterByCategory('sintetis')">Rumput Sintetis</a>
        <a href="javascript:void(0)" onclick="filterByCategory('mini-soccer')">Mini Soccer</a>
        <a href="javascript:void(0)" onclick="filterByCategory('indoor')">Indoor Futsal</a>
      </div>

      <div class="footer-col-links">
        <h4>Bantuan &amp; Keamanan</h4>
        <a href="javascript:void(0)" onclick="showToast('Kebijakan privasi aktif')">Kebijakan Privasi</a>
        <a href="javascript:void(0)" onclick="showToast('Syarat & Ketentuan booking')">Syarat &amp; Ketentuan</a>
        <a href="javascript:void(0)" onclick="showToast('Garansi keamanan 100%')">Garansi Pembatalan</a>
        <a href="javascript:void(0)" onclick="showToast('Hubungi CS WhatsApp kami: 0812-3456-789')">Hubungi Bantuan</a>
      </div>
    </div>
    <div class="footer-bottom-bar">
      <p>&copy; <?= date('Y') ?> ArenaSport Indonesia. Hak Cipta Dilindungi.</p>
    </div>
  </footer>

  <!-- Main JavaScript Logic -->
  <script src="app.js"></script>
</body>
</html>
