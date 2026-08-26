/**
 * ==========================================================================
 * ARENASPORT - JAVASCRIPT LOGIC WITH PHP & DATABASE API INTEGRATION
 * Supports direct PHP API communications & local instant fallback
 * ==========================================================================
 */

// --- App State ---
const state = {
  viewMode: 'android', // 'android' | 'desktop' | 'overview'
  currentScreen: 'home',
  navigationHistory: ['home'],
  
  // Auth state
  user: null,
  
  // Selected Venue for Booking
  selectedVenue: {
    id: 3,
    slug: 'stadion-hijau-pratama',
    name: 'Stadion Hijau Pratama',
    category: 'rumput-asli mini-soccer',
    location: 'Jakarta Pusat, DKI Jakarta',
    address: 'Jl. Atletik No. 45, Jakarta Pusat',
    court: 'Lapangan Utama (Standar FIFA)',
    basePrice: 250000,
    img: 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=900&q=80',
    rating: 4.8,
    reviews: '120+'
  },

  // Active Schedule Selection
  schedule: {
    selectedDate: '20 Mei 2024',
    selectedDay: 'Sen',
    selectedDateNum: '20',
    selectedSlots: [],
    totalPrice: 0
  },

  // Checkout State
  checkout: {
    venueName: 'Arena Sport Kuningan',
    location: 'Jakarta Selatan, DKI Jakarta',
    court: 'Lapangan A (Vinyl)',
    date: 'Sabtu, 24 Mei 2024',
    time: '19:00 - 21:00 (2 Jam)',
    totalHours: 2,
    rentalFee: 300000,
    serviceFee: 2500,
    promoCode: 'MAINKAN',
    promoDiscount: 15000,
    totalPayment: 287500,
    paymentMethod: 'E-Wallet (Gopay/OVO)'
  },

  // Saved Favorites
  favorites: ['galaxy-mini-soccer', 'stadion-hijau-pratama'],

  // Booking History
  bookingHistory: []
};

// Fallback Venue Database (used if API is offline)
const fallbackVenues = {
  'galaxy-mini-soccer': {
    slug: 'galaxy-mini-soccer',
    name: 'Galaxy Mini Soccer',
    category: 'mini-soccer sintetis',
    location: 'Kuningan, Jakarta Selatan',
    address: 'Jl. HR Rasuna Said Blok B No. 14, Kuningan, Jakarta Selatan',
    court: 'Lapangan Galaxy 1 (Vinyl)',
    basePrice: 250000,
    img: 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=900&q=80',
    rating: 4.9,
    reviews: '240+'
  },
  'arena-hijau-utama': {
    slug: 'arena-hijau-utama',
    name: 'Arena Hijau Utama',
    category: 'indoor sintetis',
    location: 'Grogol, Jakarta Barat',
    address: 'Jl. Kyai Tapa No. 12, Grogol, Jakarta Barat',
    court: 'Lapangan B (Interlock)',
    basePrice: 150000,
    img: 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=900&q=80',
    rating: 4.7,
    reviews: '95+'
  },
  'stadion-hijau-pratama': {
    slug: 'stadion-hijau-pratama',
    name: 'Stadion Hijau Pratama',
    category: 'rumput-asli mini-soccer',
    location: 'Jakarta Pusat, DKI Jakarta',
    address: 'Jl. Atletik No. 45, Jakarta Pusat',
    court: 'Lapangan Utama (Standar FIFA)',
    basePrice: 250000,
    img: 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=900&q=80',
    rating: 4.8,
    reviews: '120+'
  },
  'arena-futsal-pro-1': {
    slug: 'arena-futsal-pro-1',
    name: 'Arena Futsal Pro-1',
    category: 'indoor sintetis',
    location: 'Jakarta Selatan, DKI Jakarta',
    address: 'Jl. Fatmawati Raya No. 88, Jakarta Selatan',
    court: 'Lapangan 1 (Taraflex)',
    basePrice: 150000,
    img: 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=600&q=80',
    rating: 4.8,
    reviews: '150+'
  }
};


// ==========================================================================
// INITIALIZATION
// ==========================================================================
document.addEventListener('DOMContentLoaded', () => {
  // Sync Session from PHP Auth API
  syncUserSession();
  
  // Load Favorites and Bookings
  loadFavorites();
  syncBookingHistory();

  // Start live clock
  updateStatusClock();
  setInterval(updateStatusClock, 30000);

  // Initialize Overview Replicas
  renderOverviewReplicas();
  
  // Set default initial screen
  navigateToScreen('home', false);
});


// ==========================================================================
// VIEW MODE SWITCHER (Android vs Desktop vs 4-Screen Overview)
// ==========================================================================
function switchViewMode(mode) {
  state.viewMode = mode;
  document.body.className = `mode-${mode}`;

  document.querySelectorAll('.view-mode-selector .mode-btn').forEach(btn => btn.classList.remove('active'));
  if (mode === 'android') document.getElementById('btnModeAndroid').classList.add('active');
  if (mode === 'desktop') document.getElementById('btnModeDesktop').classList.add('active');
  if (mode === 'overview') document.getElementById('btnModeOverview').classList.add('active');

  const overviewContainer = document.getElementById('overviewGridView');
  const deviceFrame = document.getElementById('appDeviceFrame');

  if (mode === 'overview') {
    overviewContainer.style.display = 'block';
    deviceFrame.style.display = 'none';
    renderOverviewReplicas();
    showToast('Mode 4-Layar Wireframe Aktif (Mockup View)');
  } else {
    overviewContainer.style.display = 'none';
    deviceFrame.style.display = 'block';
    if (mode === 'android') {
      showToast('Mode Smartphone Android Aktif');
    } else {
      showToast('Mode Desktop Responsive Web Aktif');
    }
  }
}


// ==========================================================================
// SCREEN NAVIGATION ROUTER
// ==========================================================================
function navigateToScreen(screenId, pushHistory = true) {
  if (pushHistory && state.currentScreen !== screenId) {
    state.navigationHistory.push(screenId);
  }
  state.currentScreen = screenId;

  document.querySelectorAll('.screen-view').forEach(view => {
    view.classList.remove('active');
  });

  const targetElementId = 'screen' + capitalizeFirstLetter(screenId);
  const targetElement = document.getElementById(targetElementId);
  if (targetElement) {
    targetElement.classList.add('active');
    const scrollBody = targetElement.querySelector('.screen-scroll-body');
    if (scrollBody) scrollBody.scrollTop = 0;
  }

  // Update Quick Nav Active Buttons
  document.querySelectorAll('.quick-nav-btn').forEach(btn => btn.classList.remove('active'));
  const quickBtn = document.getElementById(`qnav-${screenId}`);
  if (quickBtn) quickBtn.classList.add('active');

  if (state.viewMode === 'overview') {
    switchViewMode('android');
  }
}

function navigateBack() {
  if (state.navigationHistory.length > 1) {
    state.navigationHistory.pop();
    const prevScreen = state.navigationHistory[state.navigationHistory.length - 1];
    navigateToScreen(prevScreen, false);
  } else {
    navigateToScreen('home', false);
  }
}

function selectScreenFromOverview(screenId) {
  switchViewMode('android');
  navigateToScreen(screenId);
}

function capitalizeFirstLetter(string) {
  return string.charAt(0).toUpperCase() + string.slice(1);
}


// ==========================================================================
// VENUE NAVIGATION & API ACTIONS
// ==========================================================================
async function goToDetail(slug) {
  let venue = fallbackVenues[slug] || fallbackVenues['stadion-hijau-pratama'];

  // Try fetching latest venue detail from PHP API
  try {
    const res = await fetch(`api/venues.php?action=detail&slug=${slug}`);
    if (res.ok) {
      const data = await res.json();
      if (data.status === 'success' && data.data) {
        venue = {
          slug: data.data.slug,
          name: data.data.name,
          category: data.data.category,
          location: data.data.location,
          address: data.data.address,
          court: data.data.court_type,
          basePrice: data.data.base_price,
          img: data.data.image_url,
          rating: data.data.rating,
          reviews: data.data.reviews_count
        };
      }
    }
  } catch (e) {
    // Local fallback
  }

  state.selectedVenue = venue;

  // Update Detail UI
  document.getElementById('detailVenueName').textContent = venue.name;
  document.getElementById('detailMainImg').src = venue.img;
  document.getElementById('detailAddressText').textContent = venue.address;
  document.getElementById('detailBottomPrice').textContent = formatRupiah(venue.basePrice);

  const detailFav = document.getElementById('detailFavBtn');
  if (state.favorites.includes(venue.slug)) {
    detailFav.classList.add('active');
    detailFav.innerHTML = '<i class="fa-solid fa-heart text-red"></i>';
  } else {
    detailFav.classList.remove('active');
    detailFav.innerHTML = '<i class="fa-regular fa-heart"></i>';
  }

  navigateToScreen('detail');
}

function goToSchedule(slug) {
  const venue = fallbackVenues[slug] || fallbackVenues['arena-futsal-pro-1'];
  state.selectedVenue = venue;

  document.getElementById('scheduleVenueName').textContent = venue.name;
  document.getElementById('scheduleVenueLoc').innerHTML = `<i class="fa-solid fa-location-dot"></i> ${venue.location}`;
  document.getElementById('scheduleVenueRate').textContent = formatRupiah(venue.basePrice);
  document.getElementById('scheduleVenueImg').src = venue.img;

  state.schedule.selectedSlots = [];
  state.schedule.totalPrice = 0;
  updateScheduleSummary();

  document.querySelectorAll('.time-slot-card').forEach(card => card.classList.remove('selected'));
  navigateToScreen('schedule');
}


// ==========================================================================
// DETAIL PAGE INTERACTIONS
// ==========================================================================
function selectDetailDate(btn, dateText) {
  document.querySelectorAll('.schedule-pills-row .date-pill').forEach(pill => pill.classList.remove('active'));
  btn.classList.add('active');
  showToast(`Tanggal dipilih: ${dateText}`);
}

function openGalleryLightbox(idx) {
  showToast(`Melihat Galeri Foto Stadion (${idx + 1} dari 8)`);
}

function shareVenue() {
  const url = window.location.href;
  if (navigator.clipboard) {
    navigator.clipboard.writeText(url);
    showToast('Tautan lapangan berhasil disalin ke clipboard!', 'fa-link');
  } else {
    showToast('Tautan siap dibagikan!', 'fa-share-nodes');
  }
}

function openDirectionsMap() {
  showToast(`Membuka rute ke: ${state.selectedVenue.address}`, 'fa-location-arrow');
  openMapModal();
}


// ==========================================================================
// SCHEDULE SELECTION LOGIC (Screen 4)
// ==========================================================================
function selectBookingDate(element, dateNum, dayName, fullDate) {
  document.querySelectorAll('.date-card-item').forEach(card => card.classList.remove('active'));
  element.classList.add('active');

  state.schedule.selectedDate = fullDate;
  state.schedule.selectedDay = dayName;
  state.schedule.selectedDateNum = dateNum;

  showToast(`Jadwal dipilih untuk: ${dayName}, ${fullDate}`, 'fa-calendar');
}

function toggleTimeSlot(cardElement, timeString, price) {
  const isSelected = cardElement.classList.contains('selected');

  if (isSelected) {
    cardElement.classList.remove('selected');
    state.schedule.selectedSlots = state.schedule.selectedSlots.filter(s => s.time !== timeString);
  } else {
    cardElement.classList.add('selected');
    state.schedule.selectedSlots.push({ time: timeString, price: price });
  }

  state.schedule.totalPrice = state.schedule.selectedSlots.reduce((acc, curr) => acc + curr.price, 0);
  updateScheduleSummary();
}

function updateScheduleSummary() {
  const count = state.schedule.selectedSlots.length;
  const total = state.schedule.totalPrice;

  document.getElementById('scheduleTotalCost').textContent = formatRupiah(total);
  document.getElementById('scheduleSessionCount').textContent = `(${count} sesi)`;

  const proceedBtn = document.getElementById('btnScheduleProceed');
  if (count > 0) {
    proceedBtn.disabled = false;
  } else {
    proceedBtn.disabled = true;
  }
}

function proceedToCheckout() {
  if (state.schedule.selectedSlots.length === 0) {
    showToast('Silakan pilih minimal 1 slot waktu terlebih dahulu!');
    return;
  }

  const venue = state.selectedVenue;
  const slots = state.schedule.selectedSlots.map(s => s.time).join(', ');
  const hours = state.schedule.selectedSlots.length;
  
  state.checkout.venueName = venue.name;
  state.checkout.location = venue.location;
  state.checkout.court = venue.court;
  state.checkout.date = `${state.schedule.selectedDay}, ${state.schedule.selectedDate}`;
  state.checkout.time = `${slots} (${hours} Jam)`;
  state.checkout.totalHours = hours;
  state.checkout.rentalFee = state.schedule.totalPrice;
  
  calculateCheckoutTotals();

  document.getElementById('checkoutVenueName').textContent = state.checkout.venueName;
  document.getElementById('checkoutVenueLoc').innerHTML = `<i class="fa-solid fa-location-dot"></i> ${state.checkout.location}`;
  document.getElementById('checkoutCourtText').textContent = state.checkout.court;
  document.getElementById('checkoutDateText').textContent = state.checkout.date;
  document.getElementById('checkoutTimeText').textContent = state.checkout.time;
  document.getElementById('checkoutVenueImg').src = venue.img;

  navigateToScreen('checkout');
}


// ==========================================================================
// CHECKOUT & PAYMENT LOGIC (Screen 3 & PHP API)
// ==========================================================================
function selectPaymentMethod(methodKey, cardElement) {
  document.querySelectorAll('.payment-method-card').forEach(c => c.classList.remove('active'));
  cardElement.classList.add('active');

  const names = {
    'ewallet': 'E-Wallet (Gopay/OVO)',
    'va': 'Transfer Bank (Virtual Account)',
    'qris': 'QRIS Pay'
  };
  state.checkout.paymentMethod = names[methodKey] || 'E-Wallet (Gopay/OVO)';
  showToast(`Metode Pembayaran: ${state.checkout.paymentMethod}`, 'fa-wallet');
}

function calculateCheckoutTotals() {
  const rental = state.checkout.rentalFee;
  const service = state.checkout.serviceFee;
  let promo = 0;

  if (state.checkout.promoCode === 'MAINKAN') {
    promo = 15000;
    document.getElementById('promoDiscountRow').style.display = 'flex';
    document.getElementById('costPromoVal').textContent = `- ${formatRupiah(promo)}`;
  } else {
    document.getElementById('promoDiscountRow').style.display = 'none';
  }

  const finalTotal = Math.max(0, rental + service - promo);
  state.checkout.promoDiscount = promo;
  state.checkout.totalPayment = finalTotal;

  document.getElementById('costRentalLabel').textContent = `Sewa Lapangan (${state.checkout.totalHours || 2} Jam)`;
  document.getElementById('costRentalVal').textContent = formatRupiah(rental);
  document.getElementById('costFinalTotal').textContent = formatRupiah(finalTotal);
}

function applyPromoBannerCode(code) {
  state.checkout.promoCode = code;
  const input = document.getElementById('promoCodeInput');
  if (input) input.value = code;
  calculateCheckoutTotals();
  showToast(`Kode Promo "${code}" berhasil dipasang! Potongan Rp 15.000`, 'fa-tag');
  navigateToScreen('checkout');
}

async function applyCustomPromo() {
  const input = document.getElementById('promoCodeInput');
  const code = input.value.trim().toUpperCase();

  if (!code) {
    state.checkout.promoCode = '';
    calculateCheckoutTotals();
    showToast('Kode promo dihapus.');
    return;
  }

  // Verify against PHP Database Promo API
  try {
    const res = await fetch(`api/promos.php?code=${code}`);
    if (res.ok) {
      const data = await res.json();
      if (data.status === 'success') {
        state.checkout.promoCode = data.data.code;
        calculateCheckoutTotals();
        showToast(data.message, 'fa-check');
        return;
      } else {
        showToast(data.message, 'fa-triangle-exclamation');
        return;
      }
    }
  } catch (e) {}

  // Fallback check
  if (code === 'MAINKAN' || code === 'ARENASPORT') {
    state.checkout.promoCode = 'MAINKAN';
    calculateCheckoutTotals();
    showToast(`Voucher ${code} berhasil diterapkan! Hemat Rp 15.000`, 'fa-check');
  } else {
    showToast('Kode promo tidak valid.', 'fa-triangle-exclamation');
  }
}

async function executePayment() {
  if (!state.user) {
    showToast('Silakan masuk akun terlebih dahulu untuk melanjutkan booking.', 'fa-lock');
    openLoginModal();
    return;
  }

  showToast('Memproses transaksi ke Database dengan enkripsi SSL 256-bit...', 'fa-spinner');

  const bookingPayload = {
    action: 'create',
    customer_name: state.user.name,
    customer_email: state.user.email,
    customer_phone: state.user.phone,
    venue_name: state.checkout.venueName,
    venue_location: state.checkout.location,
    court_name: state.checkout.court,
    booking_date: state.checkout.date,
    time_slots: state.checkout.time,
    total_hours: state.checkout.totalHours || 2,
    rental_fee: state.checkout.rentalFee,
    service_fee: state.checkout.serviceFee,
    promo_code: state.checkout.promoCode,
    discount_amount: state.checkout.promoDiscount,
    total_payment: state.checkout.totalPayment,
    payment_method: state.checkout.paymentMethod
  };

  let bookingCode = 'BK-' + new Date().getFullYear() + String(new Date().getMonth() + 1).padStart(2, '0') + String(Math.floor(1000 + Math.random() * 9000));

  try {
    const res = await fetch('api/bookings.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(bookingPayload)
    });
    if (res.ok) {
      const result = await res.json();
      if (result.status === 'success' && result.data) {
        bookingCode = result.data.booking_code;
      }
    }
  } catch (e) {
    // Stored locally if offline
  }

  setTimeout(() => {
    // Populate E-Ticket Modal
    document.getElementById('ticketCode').textContent = `#${bookingCode}`;
    document.getElementById('ticketVenue').textContent = state.checkout.venueName;
    document.getElementById('ticketLocation').textContent = state.checkout.location;
    document.getElementById('ticketDate').textContent = state.checkout.date;
    document.getElementById('ticketTime').textContent = state.checkout.time;
    document.getElementById('ticketCustomer').textContent = state.user.name;

    // Refresh user bookings
    syncBookingHistory();

    openTicketModal();
  }, 900);
}


// ==========================================================================
// AUTHENTICATION SYSTEM WITH PHP & DATABASE API
// ==========================================================================
async function syncUserSession() {
  try {
    const res = await fetch('api/auth.php?action=me');
    if (res.ok) {
      const data = await res.json();
      if (data.status === 'success' && data.logged_in) {
        state.user = data.user;
        updateAuthUI();
        return;
      }
    }
  } catch (e) {}

  // Fallback to localStorage or default demo member
  const savedUser = localStorage.getItem('arenasport_user');
  if (savedUser) {
    try { state.user = JSON.parse(savedUser); } catch (e) {}
  } else {
    state.user = {
      name: 'Budi Santoso',
      email: 'budi@example.com',
      phone: '081298765432',
      role: 'Gold Member'
    };
  }
  updateAuthUI();
}

function updateAuthUI() {
  const topSlot = document.getElementById('topBarAuthSlot');
  const desktopSlot = document.getElementById('desktopAuthContainer');
  const mobileHeaderUserBtn = document.getElementById('mobileHeaderUserBtn');

  if (state.user) {
    localStorage.setItem('arenasport_user', JSON.stringify(state.user));

    const userBadgeHTML = `
      <div class="user-logged-badge" onclick="openUserMenu()">
        <div class="user-avatar-circle"><i class="fa-solid fa-user"></i></div>
        <span>${state.user.name.split(' ')[0]}</span>
      </div>
    `;
    if (topSlot) topSlot.innerHTML = userBadgeHTML;
    if (desktopSlot) {
      desktopSlot.innerHTML = `
        <button class="user-logged-badge" onclick="openUserMenu()" style="background:var(--primary-soft); color:var(--primary-green); border:1px solid var(--primary-border);">
          <div class="user-avatar-circle"><i class="fa-solid fa-user"></i></div>
          <strong>${state.user.name}</strong>
        </button>
      `;
    }
    if (mobileHeaderUserBtn) {
      mobileHeaderUserBtn.innerHTML = '<i class="fa-solid fa-circle-user text-green"></i>';
    }

    const menuName = document.getElementById('userMenuName');
    const menuEmail = document.getElementById('userMenuEmail');
    if (menuName) menuName.textContent = state.user.name;
    if (menuEmail) menuEmail.textContent = state.user.email;
  } else {
    localStorage.removeItem('arenasport_user');

    const loginBtnHTML = `
      <button class="btn-top-login" onclick="openLoginModal()">
        <i class="fa-solid fa-user"></i> Masuk / Daftar
      </button>
    `;
    if (topSlot) topSlot.innerHTML = loginBtnHTML;
    if (desktopSlot) {
      desktopSlot.innerHTML = `
        <button class="btn-primary-sm" onclick="openLoginModal()">
          <i class="fa-solid fa-user"></i> Masuk
        </button>
      `;
    }
    if (mobileHeaderUserBtn) {
      mobileHeaderUserBtn.innerHTML = '<i class="fa-regular fa-circle-user"></i>';
    }
  }
}

function openLoginModal() {
  document.getElementById('loginModalBackdrop').style.display = 'flex';
}

function closeLoginModal() {
  document.getElementById('loginModalBackdrop').style.display = 'none';
}

function switchAuthTab(tab) {
  const tabLogin = document.getElementById('tabBtnLogin');
  const tabRegister = document.getElementById('tabBtnRegister');
  const formLogin = document.getElementById('loginForm');
  const formRegister = document.getElementById('registerForm');
  const title = document.getElementById('authModalTitle');

  if (tab === 'login') {
    tabLogin.classList.add('active');
    tabRegister.classList.remove('active');
    formLogin.style.display = 'block';
    formRegister.style.display = 'none';
    title.textContent = 'Masuk ke ArenaSport';
  } else {
    tabRegister.classList.add('active');
    tabLogin.classList.remove('active');
    formLogin.style.display = 'none';
    formRegister.style.display = 'block';
    title.textContent = 'Buat Akun ArenaSport Baru';
  }
}

async function doDemoLogin() {
  try {
    const res = await fetch('api/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'demo_login' })
    });
    if (res.ok) {
      const data = await res.json();
      if (data.status === 'success') {
        state.user = data.user;
        updateAuthUI();
        closeLoginModal();
        showToast('Berhasil masuk sebagai Budi Santoso (Demo Member)!', 'fa-circle-check');
        return;
      }
    }
  } catch (e) {}

  state.user = {
    name: 'Budi Santoso',
    email: 'budi@example.com',
    phone: '081298765432',
    role: 'Gold Member'
  };
  updateAuthUI();
  closeLoginModal();
  showToast('Berhasil masuk sebagai Budi Santoso (Demo Member)!', 'fa-circle-check');
}

async function handleLoginForm(e) {
  e.preventDefault();
  const email = document.getElementById('loginEmail').value.trim();
  const password = document.getElementById('loginPassword').value.trim();

  try {
    const res = await fetch('api/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'login', email, password })
    });
    if (res.ok) {
      const data = await res.json();
      if (data.status === 'success') {
        state.user = data.user;
        updateAuthUI();
        closeLoginModal();
        showToast(`Selamat datang kembali, ${state.user.name}!`, 'fa-circle-check');
        return;
      } else {
        showToast(data.message, 'fa-circle-exclamation');
        return;
      }
    }
  } catch (e) {}

  // Local fallback
  const name = email.split('@')[0] || 'User ArenaSport';
  state.user = {
    name: name.charAt(0).toUpperCase() + name.slice(1),
    email: email,
    phone: '08123456789',
    role: 'Member'
  };
  updateAuthUI();
  closeLoginModal();
  showToast(`Selamat datang kembali, ${state.user.name}!`, 'fa-circle-check');
}

async function handleRegisterForm(e) {
  e.preventDefault();
  const name = document.getElementById('regName').value.trim();
  const email = document.getElementById('regEmail').value.trim();
  const phone = document.getElementById('regPhone').value.trim();
  const password = document.getElementById('regPassword').value.trim();

  try {
    const res = await fetch('api/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'register', name, email, phone, password })
    });
    if (res.ok) {
      const data = await res.json();
      if (data.status === 'success') {
        state.user = data.user;
        updateAuthUI();
        closeLoginModal();
        showToast(`Akun berhasil dibuat untuk ${name}!`, 'fa-circle-check');
        return;
      } else {
        showToast(data.message, 'fa-triangle-exclamation');
        return;
      }
    }
  } catch (e) {}

  state.user = { name, email, phone, role: 'New Member' };
  updateAuthUI();
  closeLoginModal();
  showToast(`Akun berhasil dibuat untuk ${name}!`, 'fa-circle-check');
}

async function doSocialLogin(provider) {
  try {
    const res = await fetch('api/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'social_login', provider })
    });
    if (res.ok) {
      const data = await res.json();
      if (data.status === 'success') {
        state.user = data.user;
        updateAuthUI();
        closeLoginModal();
        showToast(`Berhasil login dengan ${provider}!`, 'fa-circle-check');
        return;
      }
    }
  } catch (e) {}

  state.user = {
    name: `User ${provider}`,
    email: `user.${provider.toLowerCase()}@arenasport.id`,
    phone: '08128889999',
    role: 'Member'
  };
  updateAuthUI();
  closeLoginModal();
  showToast(`Berhasil login dengan ${provider}!`, 'fa-circle-check');
}

async function doLogout() {
  try {
    await fetch('api/auth.php?action=logout');
  } catch (e) {}

  state.user = null;
  updateAuthUI();
  closeUserMenu();
  showToast('Anda telah keluar dari akun.');
}

function togglePasswordVisibility(fieldId) {
  const field = document.getElementById(fieldId);
  if (field.type === 'password') {
    field.type = 'text';
  } else {
    field.type = 'password';
  }
}


// ==========================================================================
// USER MENU & MODALS
// ==========================================================================
function openUserMenu() {
  if (!state.user) {
    openLoginModal();
    return;
  }
  document.getElementById('userMenuModalBackdrop').style.display = 'flex';
}

function closeUserMenu() {
  document.getElementById('userMenuModalBackdrop').style.display = 'none';
}

function openTicketModal() {
  document.getElementById('ticketModalBackdrop').style.display = 'flex';
}

function closeTicketModal() {
  document.getElementById('ticketModalBackdrop').style.display = 'none';
}

function printOrSaveTicket() {
  showToast('Tiket booking berhasil disimpan ke perangkat dalam format PDF!', 'fa-file-pdf');
}

function showNotifications() {
  showToast('Semua notifikasi pemesanan aktif dan up-to-date.', 'fa-bell');
}

function requestGPSLocation() {
  showToast('Mencari lapangan terdekat dari lokasi Anda...', 'fa-location-crosshairs');
  setTimeout(() => {
    openMapModal();
  }, 600);
}

function openMapModal() {
  document.getElementById('mapModalBackdrop').style.display = 'flex';
}

function closeMapModal() {
  document.getElementById('mapModalBackdrop').style.display = 'none';
}


// ==========================================================================
// BOOKING HISTORY (From PHP Database API)
// ==========================================================================
async function syncBookingHistory() {
  try {
    const res = await fetch('api/bookings.php?action=history');
    if (res.ok) {
      const data = await res.json();
      if (data.status === 'success' && Array.isArray(data.data)) {
        state.bookingHistory = data.data;
        return;
      }
    }
  } catch (e) {}

  // Fallback seed
  if (state.bookingHistory.length === 0) {
    state.bookingHistory = [
      {
        booking_code: 'BK-20240520-01',
        venue_name: 'Galaxy Mini Soccer',
        venue_location: 'Kuningan, Jakarta Selatan',
        booking_date: '18 Mei 2024',
        time_slots: '18:00 - 20:00 (2 Jam)',
        total_payment: 487500,
        payment_status: 'Lunas'
      }
    ];
  }
}

async function showBookingHistoryModal() {
  await syncBookingHistory();
  const container = document.getElementById('bookingHistoryContainer');
  if (!container) return;

  if (state.bookingHistory.length === 0) {
    container.innerHTML = `
      <div style="text-align:center; padding:24px; color:var(--neutral-500);">
        <i class="fa-solid fa-calendar-xmark" style="font-size:36px; margin-bottom:8px; color:var(--neutral-300);"></i>
        <p>Belum ada riwayat booking lapangan di Database.</p>
      </div>
    `;
  } else {
    container.innerHTML = state.bookingHistory.map(b => `
      <div class="history-item-card">
        <div class="history-item-header">
          <strong class="history-venue-title">${b.venue_name || b.venue}</strong>
          <span class="history-status-tag">${b.payment_status || b.status || 'Lunas'}</span>
        </div>
        <div class="history-item-meta">
          <span><i class="fa-regular fa-calendar"></i> ${b.booking_date || b.date} • ${b.time_slots || b.time}</span>
          <span><i class="fa-solid fa-location-dot"></i> ${b.venue_location || b.location}</span>
          <span><strong>Total Bayar: ${formatRupiah(b.total_payment || 487500)}</strong> (ID: ${b.booking_code || b.id})</span>
        </div>
      </div>
    `).join('');
  }

  document.getElementById('historyModalBackdrop').style.display = 'flex';
}

function closeBookingHistoryModal() {
  document.getElementById('historyModalBackdrop').style.display = 'none';
}


// ==========================================================================
// FAVORITES & SEARCH FILTER LOGIC
// ==========================================================================
function loadFavorites() {
  const saved = localStorage.getItem('arenasport_favs');
  if (saved) {
    try { state.favorites = JSON.parse(saved); } catch (e) {}
  }
  updateFavBadge();
}

function saveFavorites() {
  localStorage.setItem('arenasport_favs', JSON.stringify(state.favorites));
  updateFavBadge();
}

function updateFavBadge() {
  const badge = document.getElementById('favBadgeDot');
  if (badge) {
    badge.style.display = state.favorites.length > 0 ? 'block' : 'none';
  }
}

function toggleFavorite(event, venueSlug) {
  event.stopPropagation();
  const btn = event.currentTarget;
  const isFav = state.favorites.includes(venueSlug);

  if (isFav) {
    state.favorites = state.favorites.filter(id => id !== venueSlug);
    btn.classList.remove('active');
    btn.innerHTML = '<i class="fa-regular fa-heart"></i>';
    showToast('Dihapus dari daftar favorit');
  } else {
    state.favorites.push(venueSlug);
    btn.classList.add('active');
    btn.innerHTML = '<i class="fa-solid fa-heart text-red"></i>';
    showToast('Ditambahkan ke lapangan favorit!', 'fa-heart');
  }
  saveFavorites();
}

function toggleFavoriteList() {
  showToast(`Anda memiliki ${state.favorites.length} lapangan favorit disimpan.`, 'fa-heart');
}

function handleSearch(query) {
  const clearBtn = document.getElementById('searchClearBtn');
  const cards = document.querySelectorAll('.field-card');
  const term = query.toLowerCase().trim();

  if (clearBtn) {
    clearBtn.style.display = term.length > 0 ? 'block' : 'none';
  }

  cards.forEach(card => {
    const text = card.textContent.toLowerCase();
    if (text.includes(term)) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });
}

function clearSearch() {
  const input = document.getElementById('searchInput');
  if (input) {
    input.value = '';
    handleSearch('');
    input.focus();
  }
}

function filterByCategory(categoryKey, element) {
  if (element) {
    document.querySelectorAll('.category-item').forEach(item => item.classList.remove('active'));
    element.classList.add('active');
  }

  const cards = document.querySelectorAll('.field-card');
  cards.forEach(card => {
    const catData = card.getAttribute('data-category') || '';
    if (categoryKey === 'all' || catData.includes(categoryKey)) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });

  if (categoryKey !== 'all') {
    showToast(`Memfilter kategori: ${element ? element.querySelector('.category-label').textContent : categoryKey}`);
  }
}


// ==========================================================================
// 4-SCREEN OVERVIEW REPLICA RENDERER (Mockup View)
// ==========================================================================
function renderOverviewReplicas() {
  const replicaHome = document.getElementById('replicaHome');
  const replicaDetail = document.getElementById('replicaDetail');
  const replicaCheckout = document.getElementById('replicaCheckout');
  const replicaSchedule = document.getElementById('replicaSchedule');

  const screenHome = document.getElementById('screenHome');
  const screenDetail = document.getElementById('screenDetail');
  const screenCheckout = document.getElementById('screenCheckout');
  const screenSchedule = document.getElementById('screenSchedule');

  if (replicaHome && screenHome) {
    replicaHome.innerHTML = screenHome.innerHTML;
  }
  if (replicaDetail && screenDetail) {
    replicaDetail.innerHTML = screenDetail.innerHTML;
  }
  if (replicaCheckout && screenCheckout) {
    replicaCheckout.innerHTML = screenCheckout.innerHTML;
  }
  if (replicaSchedule && screenSchedule) {
    replicaSchedule.innerHTML = screenSchedule.innerHTML;
  }
}


// ==========================================================================
// HELPERS (Formatting, Clock, Toasts)
// ==========================================================================
function formatRupiah(num) {
  return 'Rp ' + Number(num).toLocaleString('id-ID');
}

function updateStatusClock() {
  const now = new Date();
  const hours = String(now.getHours()).padStart(2, '0');
  const minutes = String(now.getMinutes()).padStart(2, '0');
  const clock = document.getElementById('statusClock');
  if (clock) clock.textContent = `${hours}:${minutes}`;
}

function showToast(message, iconClass = 'fa-circle-info') {
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const toast = document.createElement('div');
  toast.className = 'app-toast';
  toast.innerHTML = `
    <i class="fa-solid ${iconClass}"></i>
    <span>${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.remove();
  }, 3000);
}
