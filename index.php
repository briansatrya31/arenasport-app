<?php
/**
 * ==========================================================================
 * ARENASPORT - MAIN PHP WEB APPLICATION
 * Full-stack PHP application with SQLite/MySQL Database Backend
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
    // Demo user fallback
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
  <title>ArenaSport (PHP & DB) - Booking Lapangan Olahraga Online</title>
  
  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- FontAwesome 6 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <!-- CSS Stylesheet -->
  <link rel="stylesheet" href="styles.css">
</head>
<body class="mode-android">

  <!-- ================= TOP CONTROLLER / VIEWPORT SWITCHER ================= -->
  <header class="top-control-bar">
    <div class="control-brand">
      <div class="control-logo-icon">
        <i class="fa-solid fa-futbol"></i>
      </div>
      <span class="control-title">ArenaSport <strong>PHP &amp; Database</strong></span>
    </div>

    <!-- View Mode Switcher -->
    <div class="view-mode-selector">
      <button class="mode-btn active" id="btnModeAndroid" onclick="switchViewMode('android')">
        <i class="fa-solid fa-mobile-screen-button"></i>
        <span>Android Phone</span>
      </button>
      <button class="mode-btn" id="btnModeDesktop" onclick="switchViewMode('desktop')">
        <i class="fa-solid fa-desktop"></i>
        <span>Desktop Web</span>
      </button>
      <button class="mode-btn" id="btnModeOverview" onclick="switchViewMode('overview')">
        <i class="fa-solid fa-table-columns"></i>
        <span>4-Layar Wireframe</span>
      </button>
    </div>

    <!-- Quick Navigation & Auth Actions -->
    <div class="control-actions">
      <div class="screen-quick-nav">
        <span class="nav-label">Halaman:</span>
        <button class="quick-nav-btn active" id="qnav-home" onclick="navigateToScreen('home')">Home</button>
        <button class="quick-nav-btn" id="qnav-detail" onclick="navigateToScreen('detail')">Detail</button>
        <button class="quick-nav-btn" id="qnav-schedule" onclick="navigateToScreen('schedule')">Jadwal</button>
        <button class="quick-nav-btn" id="qnav-checkout" onclick="navigateToScreen('checkout')">Konfirmasi</button>
      </div>

      <div class="user-auth-slot" id="topBarAuthSlot">
        <?php if ($currentUser): ?>
          <div class="user-logged-badge" onclick="openUserMenu()">
            <div class="user-avatar-circle"><i class="fa-solid fa-user"></i></div>
            <span><?= htmlspecialchars(explode(' ', $currentUser['name'])[0]) ?></span>
          </div>
        <?php else: ?>
          <button class="btn-top-login" onclick="openLoginModal()">
            <i class="fa-solid fa-user"></i> Masuk / Daftar
          </button>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- ================= APP CONTAINER ================= -->
  <main class="main-viewport-container" id="viewportContainer">

    <!-- ================= 4-SCREEN OVERVIEW MODE CONTAINER ================= -->
    <div class="overview-grid-view" id="overviewGridView">
      <div class="overview-header">
        <h2><i class="fa-solid fa-layer-group"></i> Perbandingan 4 Halaman Wireframe</h2>
        <p>Semua layar terhubung secara interaktif dengan database PHP. Klik tombol atau ganti mode untuk melihat pengalaman responsif desktop & smartphone.</p>
      </div>

      <div class="overview-screens-row">
        <!-- Mockup Column 1: Home -->
        <div class="overview-column">
          <div class="overview-col-label">Html &rarr; Body</div>
          <div class="mini-screen-wrapper" onclick="selectScreenFromOverview('home')">
            <div class="phone-frame-replica" id="replicaHome"></div>
          </div>
        </div>

        <!-- Mockup Column 2: Detail -->
        <div class="overview-column">
          <div class="overview-col-label">Html &rarr; Body</div>
          <div class="mini-screen-wrapper" onclick="selectScreenFromOverview('detail')">
            <div class="phone-frame-replica" id="replicaDetail"></div>
          </div>
        </div>

        <!-- Mockup Column 3: Konfirmasi -->
        <div class="overview-column">
          <div class="overview-col-label">Html &rarr; Body</div>
          <div class="mini-screen-wrapper" onclick="selectScreenFromOverview('checkout')">
            <div class="phone-frame-replica" id="replicaCheckout"></div>
          </div>
        </div>

        <!-- Mockup Column 4: Jadwal -->
        <div class="overview-column">
          <div class="overview-col-label">Html &rarr; Body</div>
          <div class="mini-screen-wrapper" onclick="selectScreenFromOverview('schedule')">
            <div class="phone-frame-replica" id="replicaSchedule"></div>
          </div>
        </div>
      </div>
    </div>


    <!-- ================= ACTIVE INTERACTIVE APPLICATION DEVICE / DESKTOP WRAPPER ================= -->
    <div class="app-device-frame" id="appDeviceFrame">
      
      <!-- Android Frame Chrome (Status Bar, Camera Punch-Hole, Home Indicator) -->
      <div class="android-phone-bezel">
        <div class="android-status-bar">
          <div class="status-time" id="statusClock">09:41</div>
          <div class="camera-punchhole"></div>
          <div class="status-icons">
            <i class="fa-solid fa-signal"></i>
            <i class="fa-solid fa-wifi"></i>
            <i class="fa-solid fa-battery-full"></i>
          </div>
        </div>

        <!-- DESKTOP TOP NAVIGATION BAR (Visible in Desktop Mode) -->
        <nav class="desktop-nav-header">
          <div class="desktop-nav-inner">
            <div class="desktop-brand" onclick="navigateToScreen('home')">
              <div class="brand-logo-icon">
                <i class="fa-solid fa-futbol"></i>
              </div>
              <span class="brand-name">ArenaSport</span>
            </div>

            <div class="desktop-nav-links">
              <a href="javascript:void(0)" class="nav-link active" onclick="navigateToScreen('home')">Beranda</a>
              <a href="javascript:void(0)" class="nav-link" onclick="filterByCategory('all')">Cari Lapangan</a>
              <a href="javascript:void(0)" class="nav-link" onclick="applyPromoBannerCode('MAINKAN')">Promo Spesial</a>
              <a href="javascript:void(0)" class="nav-link" onclick="showBookingHistoryModal()">Riwayat Booking</a>
            </div>

            <div class="desktop-nav-actions">
              <button class="icon-circle-btn" onclick="toggleFavoriteList()" title="Favorit">
                <i class="fa-regular fa-heart"></i>
                <span class="badge-dot" id="favBadgeDot" style="display:none;"></span>
              </button>
              <button class="icon-circle-btn" onclick="showNotifications()" title="Notifikasi">
                <i class="fa-regular fa-bell"></i>
                <span class="badge-dot"></span>
              </button>
              <div id="desktopAuthContainer">
                <?php if ($currentUser): ?>
                  <button class="user-logged-badge" onclick="openUserMenu()" style="background:var(--primary-soft); color:var(--primary-green); border:1px solid var(--primary-border);">
                    <div class="user-avatar-circle"><i class="fa-solid fa-user"></i></div>
                    <strong><?= htmlspecialchars($currentUser['name']) ?></strong>
                  </button>
                <?php else: ?>
                  <button class="btn-primary-sm" onclick="openLoginModal()">
                    <i class="fa-solid fa-user"></i> Masuk
                  </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </nav>

        <!-- SCREEN VIEW CONTAINER -->
        <div class="app-screen-viewport" id="appScreenViewport">

          <!-- ================= SCREEN 1: HOME PAGE ================= -->
          <section class="screen-view active" id="screenHome">
            
            <!-- Mobile Header (Screen 1) -->
            <div class="mobile-app-header">
              <div class="brand-badge" onclick="navigateToScreen('home')">
                <div class="brand-logo-icon">
                  <i class="fa-solid fa-futbol"></i>
                </div>
                <span class="brand-name">ArenaSport</span>
              </div>
              <div class="header-right-actions">
                <button class="icon-ghost-btn" onclick="showNotifications()" title="Notifikasi">
                  <i class="fa-regular fa-bell"></i>
                </button>
                <button class="icon-ghost-btn user-avatar-btn" id="mobileHeaderUserBtn" onclick="openUserMenu()" title="Akun">
                  <i class="fa-regular fa-circle-user"></i>
                </button>
              </div>
            </div>

            <!-- Scrollable Content Body -->
            <div class="screen-scroll-body">
              
              <!-- Search Bar -->
              <div class="search-bar-wrapper">
                <div class="search-input-box">
                  <i class="fa-solid fa-magnifying-glass search-icon"></i>
                  <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Cari lapangan favoritmu..." 
                    oninput="handleSearch(this.value)"
                  >
                  <button class="search-clear-btn" id="searchClearBtn" onclick="clearSearch()" style="display:none;">
                    <i class="fa-solid fa-xmark"></i>
                  </button>
                </div>
              </div>

              <!-- Hero Promo Banner (Diskon 30% Booking Malam Minggu) -->
              <div class="hero-promo-card" onclick="applyPromoBannerCode('MAINKAN')">
                <div class="promo-bg-pattern"></div>
                <div class="promo-content">
                  <div class="promo-badge-pill">
                    <span>Promo Hari Ini</span>
                  </div>
                  <h2 class="promo-headline">Diskon 30% Booking Malam Minggu</h2>
                  <p class="promo-subtitle">Gunakan kode: <strong>MAINKAN</strong></p>
                </div>
                <div class="promo-ball-graphic">
                  <i class="fa-solid fa-futbol"></i>
                </div>
              </div>

              <!-- Kategori Lapangan -->
              <div class="section-container">
                <div class="section-header-row">
                  <h3 class="section-title">Kategori Lapangan</h3>
                  <button class="section-link-btn" onclick="filterByCategory('all')">Lihat Semua</button>
                </div>

                <div class="category-grid">
                  <!-- Cat 1: Rumput Asli -->
                  <div class="category-item active" onclick="filterByCategory('rumput-asli', this)">
                    <div class="category-icon-box">
                      <i class="fa-solid fa-leaf"></i>
                    </div>
                    <span class="category-label">Rumput Asli</span>
                  </div>

                  <!-- Cat 2: Sintetis -->
                  <div class="category-item" onclick="filterByCategory('sintetis', this)">
                    <div class="category-icon-box">
                      <i class="fa-solid fa-grip"></i>
                    </div>
                    <span class="category-label">Sintetis</span>
                  </div>

                  <!-- Cat 3: Mini Soccer -->
                  <div class="category-item" onclick="filterByCategory('mini-soccer', this)">
                    <div class="category-icon-box">
                      <i class="fa-solid fa-trophy"></i>
                    </div>
                    <span class="category-label">Mini Soccer</span>
                  </div>

                  <!-- Cat 4: Indoor -->
                  <div class="category-item" onclick="filterByCategory('indoor', this)">
                    <div class="category-icon-box">
                      <i class="fa-solid fa-building"></i>
                    </div>
                    <span class="category-label">Indoor</span>
                  </div>
                </div>
              </div>

              <!-- Lapangan Populer (Loaded from PHP Database) -->
              <div class="section-container">
                <div class="section-header-row">
                  <h3 class="section-title">Lapangan Populer</h3>
                  <button class="section-link-btn" onclick="openMapViewModal()">Tampilkan Peta</button>
                </div>

                <div class="fields-list" id="fieldsListContainer">
                  <?php foreach ($venues as $venue): ?>
                  <div class="field-card" data-category="<?= htmlspecialchars($venue['category']) ?>">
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
                    </div>

                    <div class="field-info-body">
                      <div class="field-main-info" onclick="goToDetail('<?= htmlspecialchars($venue['slug']) ?>')">
                        <h4 class="field-name"><?= htmlspecialchars($venue['name']) ?></h4>
                        <p class="field-location">
                          <i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($venue['location']) ?>
                        </p>
                      </div>

                      <div class="field-action-footer">
                        <div class="field-price-tag">
                          <span class="price-value">Rp <?= number_format($venue['base_price'], 0, ',', '.') ?></span>
                          <span class="price-unit">/ jam</span>
                        </div>
                        <button class="btn-pesan-pill" onclick="goToSchedule('<?= htmlspecialchars($venue['slug']) ?>')">
                          Pesan
                        </button>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <!-- Cari Berdasarkan Lokasi Card -->
              <div class="location-gps-card">
                <div class="gps-card-content">
                  <h3 class="gps-card-title">Cari Berdasarkan Lokasi</h3>
                  <p class="gps-card-desc">
                    Temukan lapangan terdekat dari posisimu saat ini untuk kemudahan akses.
                  </p>
                  <button class="btn-gps-action" onclick="requestGPSLocation()">
                    <i class="fa-solid fa-location-crosshairs"></i>
                    <span>Aktifkan GPS</span>
                  </button>
                </div>
                <div class="gps-map-watermark">
                  <i class="fa-solid fa-map-location-dot"></i>
                </div>
              </div>

              <div class="bottom-spacer"></div>
            </div>

            <!-- Mobile Bottom Tab Bar -->
            <div class="mobile-bottom-nav">
              <button class="nav-tab-item active" onclick="navigateToScreen('home')">
                <i class="fa-solid fa-house"></i>
                <span>Beranda</span>
              </button>
              <button class="nav-tab-item" onclick="openMapViewModal()">
                <i class="fa-regular fa-compass"></i>
                <span>Eksplor</span>
              </button>
              <button class="nav-tab-item" onclick="showBookingHistoryModal()">
                <i class="fa-regular fa-calendar-check"></i>
                <span>Jadwal Saya</span>
              </button>
              <button class="nav-tab-item" onclick="openUserMenu()">
                <i class="fa-regular fa-user"></i>
                <span>Akun</span>
              </button>
            </div>
          </section>


          <!-- ================= SCREEN 2: DETAIL LAPANGAN ================= -->
          <section class="screen-view" id="screenDetail">
            
            <!-- Mobile Header Detail -->
            <div class="mobile-sub-header">
              <button class="btn-nav-back" onclick="navigateBack()" title="Kembali">
                <i class="fa-solid fa-arrow-left"></i>
              </button>
              <div class="header-center-brand">
                <div class="brand-logo-icon-sm">
                  <i class="fa-solid fa-futbol"></i>
                </div>
                <span class="brand-name-sm">ArenaSport</span>
              </div>
              <div class="header-right-icons">
                <button class="icon-sub-btn" onclick="shareVenue()" title="Bagikan">
                  <i class="fa-solid fa-share-nodes"></i>
                </button>
                <button class="icon-sub-btn" id="detailFavBtn" onclick="toggleFavorite(event, 'stadion-hijau-pratama')" title="Favorit">
                  <i class="fa-regular fa-heart"></i>
                </button>
              </div>
            </div>

            <!-- Scrollable Content Body -->
            <div class="screen-scroll-body">
              
              <!-- Gallery Grid (1 Large Left + 2 Small Stacked Right) -->
              <div class="detail-gallery-grid">
                <div class="gallery-main" onclick="openGalleryLightbox(0)">
                  <img 
                    src="https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=900&q=80" 
                    alt="Stadion Hijau Pratama View" 
                    id="detailMainImg"
                  >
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
                    <div class="thumb-overlay-badge">+5</div>
                  </div>
                </div>
              </div>

              <!-- Venue Details Content -->
              <div class="detail-info-container">
                
                <!-- Badge & Title -->
                <div class="detail-title-section">
                  <div class="popularity-badge">
                    <span># TERPOPULER DI JAKARTA</span>
                  </div>
                  <h1 class="detail-venue-name" id="detailVenueName">Stadion Hijau Pratama</h1>
                  
                  <div class="detail-meta-rating">
                    <div class="rating-stars">
                      <i class="fa-solid fa-star star-filled"></i>
                      <strong class="rating-score">4.8</strong>
                      <span class="review-count">(120+ Ulasan)</span>
                    </div>
                    <span class="meta-separator">•</span>
                    <div class="availability-status">
                      <span class="status-dot-green"></span>
                      <span class="status-text">Tersedia Hari Ini</span>
                    </div>
                  </div>
                </div>

                <!-- Tentang Lapangan -->
                <div class="detail-section-block">
                  <h3 class="detail-block-heading">Tentang Lapangan</h3>
                  <p class="detail-description-text" id="detailDescText">
                    Stadion Hijau Pratama menawarkan pengalaman bermain sepak bola kelas dunia dengan rumput sintetis standar FIFA. Terletak di pusat kota dengan akses mudah, lapangan ini dirancang untuk pertandingan intensitas tinggi maupun latihan santai bersama teman. Keamanan dan kenyamanan Anda adalah prioritas kami.
                  </p>
                </div>

                <!-- Fasilitas Unggulan (2x2 Grid) -->
                <div class="detail-section-block">
                  <h3 class="detail-block-heading">Fasilitas Unggulan</h3>
                  <div class="facilities-grid">
                    <div class="facility-card-item">
                      <div class="facility-icon-circle">
                        <i class="fa-solid fa-square-parking"></i>
                      </div>
                      <span class="facility-label">Parkir Luas</span>
                    </div>

                    <div class="facility-card-item">
                      <div class="facility-icon-circle">
                        <i class="fa-solid fa-shower"></i>
                      </div>
                      <span class="facility-label">Ruang Ganti</span>
                    </div>

                    <div class="facility-card-item">
                      <div class="facility-icon-circle">
                        <i class="fa-solid fa-lightbulb"></i>
                      </div>
                      <span class="facility-label">Lampu Malam</span>
                    </div>

                    <div class="facility-card-item">
                      <div class="facility-icon-circle">
                        <i class="fa-solid fa-wifi"></i>
                      </div>
                      <span class="facility-label">Free WiFi</span>
                    </div>
                  </div>
                </div>

                <!-- Lokasi -->
                <div class="detail-section-block">
                  <div class="block-header-inline">
                    <h3 class="detail-block-heading">Lokasi</h3>
                    <a href="javascript:void(0)" class="location-direction-link" onclick="openDirectionsMap()">
                      Petunjuk Arah <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                  </div>
                  
                  <p class="location-address-text" id="detailAddressText">
                    Jl. Atletik No. 45, Jakarta Pusat
                  </p>

                  <!-- Interactive Map Preview Banner -->
                  <div class="map-preview-banner" onclick="openDirectionsMap()">
                    <div class="map-bg-graphics">
                      <div class="map-road road-1"></div>
                      <div class="map-road road-2"></div>
                      <div class="map-area-pulse"></div>
                    </div>
                    <div class="map-center-pin">
                      <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="map-hover-hint">
                      <i class="fa-solid fa-map"></i> Buka Peta
                    </div>
                  </div>
                </div>

                <!-- Pilih Jadwal Tersedia (Date Pills) -->
                <div class="detail-section-block">
                  <h3 class="detail-block-heading">Pilih Jadwal Tersedia</h3>
                  <div class="schedule-pills-row">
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

                <div class="bottom-spacer-lg"></div>
              </div>
            </div>

            <!-- Sticky Bottom Booking Bar -->
            <div class="sticky-bottom-action-bar">
              <div class="booking-price-summary">
                <span class="price-start-label">Mulai dari</span>
                <div class="price-amount-wrap">
                  <span class="price-highlight" id="detailBottomPrice">Rp 250.000</span>
                  <span class="price-duration-label">/ jam</span>
                </div>
              </div>
              <button class="btn-cta-green" onclick="goToSchedule('stadion-hijau-pratama')">
                Pesan Sekarang
              </button>
            </div>
          </section>


          <!-- ================= SCREEN 4: JADWAL SEWA (Schedule Selector) ================= -->
          <section class="screen-view" id="screenSchedule">
            
            <!-- Mobile Header Jadwal Sewa -->
            <div class="mobile-sub-header">
              <button class="btn-nav-back" onclick="navigateBack()" title="Kembali">
                <i class="fa-solid fa-arrow-left"></i>
              </button>
              <h2 class="header-page-title">Jadwal Sewa</h2>
              <div class="header-right-icons">
                <button class="icon-sub-btn" onclick="showNotifications()" title="Info">
                  <i class="fa-regular fa-bell"></i>
                </button>
              </div>
            </div>

            <!-- Scrollable Content Body -->
            <div class="screen-scroll-body">
              
              <!-- Venue Header Card (Arena Futsal Pro-1) -->
              <div class="schedule-venue-header-card">
                <div class="venue-thumb-box">
                  <img 
                    src="https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=300&q=80" 
                    alt="Arena Futsal Pro-1" 
                    id="scheduleVenueImg"
                  >
                </div>
                <div class="venue-header-text">
                  <h3 class="schedule-venue-name" id="scheduleVenueName">Arena Futsal Pro-1</h3>
                  <p class="schedule-venue-location" id="scheduleVenueLoc">
                    <i class="fa-solid fa-location-dot"></i> Jakarta Selatan
                  </p>
                  <div class="schedule-venue-rate">
                    <span class="rate-price" id="scheduleVenueRate">Rp 150.000</span><span class="rate-unit">/jam</span>
                  </div>
                </div>
              </div>

              <!-- Pilih Tanggal Section -->
              <div class="schedule-section">
                <div class="schedule-section-header">
                  <h3 class="schedule-title">Pilih Tanggal</h3>
                  <span class="calendar-month-badge" id="scheduleMonthText">Mei 2024</span>
                </div>

                <div class="date-calendar-scroll">
                  <!-- Date Item 1 (Active by default) -->
                  <div class="date-card-item active" onclick="selectBookingDate(this, '20', 'Sen', '20 Mei 2024')">
                    <span class="date-day-name">Sen</span>
                    <span class="date-number">20</span>
                  </div>

                  <!-- Date Item 2 -->
                  <div class="date-card-item" onclick="selectBookingDate(this, '21', 'Sel', '21 Mei 2024')">
                    <span class="date-day-name">Sel</span>
                    <span class="date-number">21</span>
                  </div>

                  <!-- Date Item 3 -->
                  <div class="date-card-item" onclick="selectBookingDate(this, '22', 'Rab', '22 Mei 2024')">
                    <span class="date-day-name">Rab</span>
                    <span class="date-number">22</span>
                  </div>

                  <!-- Date Item 4 -->
                  <div class="date-card-item" onclick="selectBookingDate(this, '23', 'Kam', '23 Mei 2024')">
                    <span class="date-day-name">Kam</span>
                    <span class="date-number">23</span>
                  </div>

                  <!-- Date Item 5 -->
                  <div class="date-card-item" onclick="selectBookingDate(this, '24', 'Jum', '24 Mei 2024')">
                    <span class="date-day-name">Jum</span>
                    <span class="date-number">24</span>
                  </div>
                </div>
              </div>

              <!-- Pilih Waktu Section -->
              <div class="schedule-section">
                <div class="schedule-section-header">
                  <h3 class="schedule-title">Pilih Waktu</h3>
                  <div class="slot-legend-row">
                    <span class="legend-item"><span class="dot-legend-full"></span> Penuh</span>
                    <span class="legend-item"><span class="dot-legend-avail"></span> Tersedia</span>
                  </div>
                </div>

                <!-- 3x3 Time Slot Grid Matching Mockup -->
                <div class="time-slots-grid" id="timeSlotsGrid">
                  <div class="time-slot-card" onclick="toggleTimeSlot(this, '08:00', 150000)">
                    <span class="slot-time">08:00</span>
                    <span class="slot-status-avail">Tersedia</span>
                  </div>

                  <div class="time-slot-card" onclick="toggleTimeSlot(this, '10:00', 150000)">
                    <span class="slot-time">10:00</span>
                    <span class="slot-status-avail">Tersedia</span>
                  </div>

                  <div class="time-slot-card disabled-slot" title="Jadwal ini sudah terisi penuh">
                    <span class="slot-time">12:00</span>
                    <span class="slot-status-full">Penuh</span>
                  </div>

                  <div class="time-slot-card" onclick="toggleTimeSlot(this, '14:00', 150000)">
                    <span class="slot-time">14:00</span>
                    <span class="slot-price-tag">Rp 150k</span>
                  </div>

                  <div class="time-slot-card" onclick="toggleTimeSlot(this, '16:00', 150000)">
                    <span class="slot-time">16:00</span>
                    <span class="slot-price-tag">Rp 150k</span>
                  </div>

                  <div class="time-slot-card" onclick="toggleTimeSlot(this, '18:00', 180000)">
                    <span class="slot-time">18:00</span>
                    <span class="slot-price-tag">Rp 180k</span>
                  </div>

                  <div class="time-slot-card" onclick="toggleTimeSlot(this, '20:00', 200000)">
                    <span class="slot-time">20:00</span>
                    <span class="slot-price-tag">Rp 200k</span>
                  </div>

                  <div class="time-slot-card" onclick="toggleTimeSlot(this, '22:00', 200000)">
                    <span class="slot-time">22:00</span>
                    <span class="slot-price-tag">Rp 200k</span>
                  </div>

                  <div class="time-slot-card" onclick="toggleTimeSlot(this, '00:00', 150000)">
                    <span class="slot-time">00:00</span>
                    <span class="slot-status-avail">Tersedia</span>
                  </div>
                </div>
              </div>

              <!-- Cancellation Policy Box -->
              <div class="cancellation-policy-box">
                <div class="policy-icon">
                  <i class="fa-solid fa-shield-halved"></i>
                </div>
                <p class="policy-text">
                  Pembatalan gratis hingga 48 jam sebelum jadwal dimulai. Harap membaca pertanggungjawaban olahraga yang berlaku.
                </p>
              </div>

              <div class="bottom-spacer-lg"></div>
            </div>

            <!-- Sticky Bottom Schedule Action Bar -->
            <div class="sticky-bottom-action-bar">
              <div class="booking-price-summary">
                <span class="price-start-label">Total Biaya</span>
                <div class="price-amount-wrap">
                  <span class="price-highlight" id="scheduleTotalCost">Rp 0</span>
                  <span class="price-duration-label" id="scheduleSessionCount">(0 sesi)</span>
                </div>
              </div>
              <button class="btn-cta-green" id="btnScheduleProceed" onclick="proceedToCheckout()" disabled>
                Pesan Sekarang
              </button>
            </div>
          </section>


          <!-- ================= SCREEN 3: KONFIRMASI & PEMBAYARAN ================= -->
          <section class="screen-view" id="screenCheckout">
            
            <!-- Mobile Header Konfirmasi -->
            <div class="mobile-sub-header">
              <button class="btn-nav-back" onclick="navigateBack()" title="Kembali">
                <i class="fa-solid fa-arrow-left"></i>
              </button>
              <h2 class="header-page-title">Konfirmasi</h2>
              <div class="header-right-icons">
                <button class="icon-sub-btn" onclick="showNotifications()" title="Info">
                  <i class="fa-regular fa-bell"></i>
                </button>
              </div>
            </div>

            <!-- Scrollable Content Body -->
            <div class="screen-scroll-body">
              
              <!-- 3-Step Wizard Indicator (1 Pilih -> 2 Konfirmasi -> 3 Bayar) -->
              <div class="step-wizard-container">
                <div class="wizard-step completed">
                  <div class="step-circle"><i class="fa-solid fa-check"></i></div>
                  <span class="step-label">Pilih</span>
                </div>

                <div class="step-line active"></div>

                <div class="wizard-step active">
                  <div class="step-circle">2</div>
                  <span class="step-label">Konfirmasi</span>
                </div>

                <div class="step-line"></div>

                <div class="wizard-step">
                  <div class="step-circle">3</div>
                  <span class="step-label">Bayar</span>
                </div>
              </div>

              <!-- Venue Booking Summary Card -->
              <div class="checkout-summary-card">
                <div class="checkout-venue-banner">
                  <img 
                    src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=800&q=80" 
                    alt="Arena Sport Kuningan" 
                    class="checkout-venue-img"
                    id="checkoutVenueImg"
                  >
                  <div class="checkout-venue-badge">Rumput Sintetis</div>
                </div>

                <div class="checkout-venue-details">
                  <h3 class="checkout-venue-name" id="checkoutVenueName">Arena Sport Kuningan</h3>
                  <p class="checkout-venue-loc" id="checkoutVenueLoc">
                    <i class="fa-solid fa-location-dot"></i> Jakarta Selatan, DKI Jakarta
                  </p>

                  <div class="checkout-meta-list">
                    <div class="meta-row">
                      <div class="meta-label-group">
                        <i class="fa-regular fa-calendar meta-icon"></i>
                        <span>Tanggal</span>
                      </div>
                      <span class="meta-value-text" id="checkoutDateText">Sabtu, 24 Mei 2024</span>
                    </div>

                    <div class="meta-row">
                      <div class="meta-label-group">
                        <i class="fa-regular fa-clock meta-icon"></i>
                        <span>Waktu</span>
                      </div>
                      <span class="meta-value-text" id="checkoutTimeText">19:00 - 21:00 (2 Jam)</span>
                    </div>

                    <div class="meta-row">
                      <div class="meta-label-group">
                        <i class="fa-regular fa-futbol meta-icon"></i>
                        <span>Lapangan</span>
                      </div>
                      <span class="meta-value-text" id="checkoutCourtText">Lapangan A (Vinyl)</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Metode Pembayaran -->
              <div class="checkout-section">
                <h3 class="checkout-section-title">Metode Pembayaran</h3>
                
                <div class="payment-methods-list">
                  <label class="payment-method-card active" onclick="selectPaymentMethod('ewallet', this)">
                    <div class="payment-icon-box ewallet-icon">
                      <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div class="payment-text-info">
                      <strong class="payment-name">E-Wallet (Gopay/OVO)</strong>
                      <span class="payment-sub">Konfirmasi Instan</span>
                    </div>
                    <div class="custom-radio-circle">
                      <div class="radio-inner-dot"></div>
                    </div>
                  </label>

                  <label class="payment-method-card" onclick="selectPaymentMethod('va', this)">
                    <div class="payment-icon-box bank-icon">
                      <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <div class="payment-text-info">
                      <strong class="payment-name">Transfer Bank (Virtual Account)</strong>
                      <span class="payment-sub">BCA, Mandiri, BRI</span>
                    </div>
                    <div class="custom-radio-circle">
                      <div class="radio-inner-dot"></div>
                    </div>
                  </label>

                  <label class="payment-method-card" onclick="selectPaymentMethod('qris', this)">
                    <div class="payment-icon-box qris-icon">
                      <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div class="payment-text-info">
                      <strong class="payment-name">QRIS Pay (Semua Bank / E-Wallet)</strong>
                      <span class="payment-sub">Scan & Bayar Otomatis</span>
                    </div>
                    <div class="custom-radio-circle">
                      <div class="radio-inner-dot"></div>
                    </div>
                  </label>
                </div>
              </div>

              <!-- Ringkasan Biaya -->
              <div class="checkout-section">
                <div class="cost-summary-box">
                  <span class="cost-summary-header">RINGKASAN BIAYA</span>

                  <div class="cost-breakdown-list">
                    <div class="cost-row">
                      <span class="cost-label" id="costRentalLabel">Sewa Lapangan (2 Jam)</span>
                      <span class="cost-val" id="costRentalVal">Rp 300.000</span>
                    </div>

                    <div class="cost-row">
                      <span class="cost-label">Biaya Layanan</span>
                      <span class="cost-val">Rp 2.500</span>
                    </div>

                    <div class="cost-row discount-row" id="promoDiscountRow">
                      <span class="cost-label">PROMO "MAINKAN"</span>
                      <span class="cost-val discount-val" id="costPromoVal">- Rp 15.000</span>
                    </div>

                    <!-- Promo Code Input Box -->
                    <div class="promo-input-row">
                      <div class="promo-field-wrap">
                        <i class="fa-solid fa-ticket promo-field-icon"></i>
                        <input type="text" id="promoCodeInput" placeholder="Masukkan kode promo" value="MAINKAN">
                      </div>
                      <button class="btn-apply-promo" onclick="applyCustomPromo()">Terapkan</button>
                    </div>

                    <div class="cost-divider"></div>

                    <div class="cost-total-row">
                      <span class="total-label">Total Bayar</span>
                      <span class="total-amount" id="costFinalTotal">Rp 287.500</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- SSL Guarantee Note -->
              <div class="ssl-guarantee-note">
                <div class="ssl-badge-dot"></div>
                <p class="ssl-text">
                  Pembayaran aman dengan sistem enkripsi SSL 256-bit.
                </p>
              </div>

              <!-- Bottom Action CTA Button -->
              <div class="checkout-cta-wrap">
                <button class="btn-pay-now" onclick="executePayment()">
                  <span>Bayar Sekarang</span>
                  <i class="fa-solid fa-chevron-right"></i>
                </button>
              </div>

              <div class="bottom-spacer"></div>
            </div>
          </section>

        </div> <!-- End app-screen-viewport -->
      </div> <!-- End android-phone-bezel -->

    </div> <!-- End app-device-frame -->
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
        <p class="auth-subtitle" id="authModalSubtitle">Nikmati kemudahan booking lapangan futsal & mini soccer terbaik.</p>
      </div>

      <!-- Auth Tabs (Masuk / Daftar) -->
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
            <i class="fa-solid fa-download"></i> Simpan Tiket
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
          <span>Riwayat Pemesanan (DB)</span>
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

  <!-- Main JavaScript Logic (Connected to PHP APIs) -->
  <script src="app.js"></script>
</body>
</html>
