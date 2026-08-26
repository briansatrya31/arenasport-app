/**
 * ==========================================================================
 * ARENASPORT - DESKTOP WEB APPLICATION LOGIC (PHP & DATABASE API)
 * Standard Desktop Layout with Seamless SPA Interactions & Database Sync
 * ==========================================================================
 */

// --- Global App State ---
const state = {
  currentScreen: 'home',
  navigationHistory: ['home'],
  
  // Auth state (Synced with PHP $_SESSION or localStorage)
  user: null,
  
  // Selected Venue for Detail / Booking
  selectedVenue: {
    id: 3,
    slug: 'stadion-hijau-pratama',
    name: 'Stadion Hijau Pratama',
    category: 'rumput-asli mini-soccer',
    location: 'Jakarta Pusat, DKI Jakarta',
    address: 'Jl. Atletik No. 45, Jakarta Pusat, DKI Jakarta',
    court: 'Lapangan Utama (Standar FIFA)',
    basePrice: 250000,
    img: 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=1200&q=80',
    rating: 4.8,
    reviews: '120+'
  },

  // Active Schedule Selection (Screen 4)
  schedule: {
    selectedDate: '20 Mei 2024',
    selectedDay: 'Senin',
    selectedDateNum: '20',
    selectedSlots: [],
    totalPrice: 0
  },

  // Checkout State (Screen 3)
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
    paymentMethod: 'E-Wallet (Gopay / OVO / Dana)'
  },

  // Saved Favorites
  favorites: ['galaxy-mini-soccer', 'stadion-hijau-pratama'],

  // Booking History
  bookingHistory: []
};

// Fallback Venue Database (used if API is offline / direct file opening)
const fallbackVenues = {
  'galaxy-mini-soccer': {
    slug: 'galaxy-mini-soccer',
    name: 'Galaxy Mini Soccer',
    category: 'mini-soccer sintetis',
    location: 'Kuningan, Jakarta Selatan',
    address: 'Jl. HR Rasuna Said Blok B No. 14, Kuningan, Jakarta Selatan',
    court: 'Lapangan A (Vinyl)',
    basePrice: 250000,
    img: 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=1200&q=80',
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
    img: 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=1200&q=80',
    rating: 4.7,
    reviews: '95+'
  },
  'stadion-hijau-pratama': {
    slug: 'stadion-hijau-pratama',
    name: 'Stadion Hijau Pratama',
    category: 'rumput-asli mini-soccer',
    location: 'Jakarta Pusat, DKI Jakarta',
    address: 'Jl. Atletik No. 45, Jakarta Pusat, DKI Jakarta',
    court: 'Lapangan Utama (Standar FIFA)',
    basePrice: 250000,
    img: 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=1200&q=80',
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
    img: 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=800&q=80',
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

  // Set default initial screen
  navigateToScreen('home', false);
});


// ==========================================================================
// SCREEN NAVIGATION ROUTER
// ==========================================================================
function navigateToScreen(screenId, pushHistory = true) {
  if (pushHistory && state.currentScreen !== screenId) {
    state.navigationHistory.push(screenId);
  }
  state.currentScreen = screenId;

  // Deactivate all screens
  document.querySelectorAll('.screen-view').forEach(view => {
    view.classList.remove('active');
  });

  // Activate targeted screen view
  const targetElementId = 'screen' + capitalizeFirstLetter(screenId);
  const targetElement = document.getElementById(targetElementId);
  if (targetElement) {
    targetElement.classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // Update Navbar Active States
  document.querySelectorAll('.desktop-nav-menu .nav-item').forEach(item => item.classList.remove('active'));
  const menuHome = document.getElementById('menu-home');
  if (screenId === 'home' && menuHome) {
    menuHome.classList.add('active');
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

function capitalizeFirstLetter(string) {
  return string.charAt(0).toUpperCase() + string.slice(1);
}


// ==========================================================================
// VENUE NAVIGATION & API ACTIONS
// ==========================================================================
async function goToDetail(slug) {
  let venue = fallbackVenues[slug] || fallbackVenues['stadion-hijau-pratama'];

  // Fetch venue detail from PHP API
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
  } catch (e) {}

  state.selectedVenue = venue;

  // Update Detail UI elements
  document.getElementById('detailVenueName').textContent = venue.name;
  document.getElementById('breadcrumbVenueName').textContent = venue.name;
  document.getElementById('detailMainImg').src = venue.img;
  document.getElementById('detailAddressText').textContent = venue.address;
  document.getElementById('detailBottomPrice').textContent = formatRupiah(venue.basePrice);

  const detailFav = document.getElementById('detailFavBtn');
  if (detailFav) {
    if (state.favorites.includes(venue.slug)) {
      detailFav.classList.add('active');
      detailFav.innerHTML = '<i class="fa-solid fa-heart text-red"></i> Tersimpan';
    } else {
      detailFav.classList.remove('active');
      detailFav.innerHTML = '<i class="fa-regular fa-heart"></i> Simpan';
    }
  }

  navigateToScreen('detail');
}

function goToSchedule(slug) {
  const venue = fallbackVenues[slug] || fallbackVenues['arena-futsal-pro-1'];
  state.selectedVenue = venue;

  document.getElementById('scheduleVenueName').textContent = venue.name;
  const breadcrumb = document.getElementById('scheduleBreadcrumbName');
  if (breadcrumb) breadcrumb.textContent = venue.name;

  document.getElementById('scheduleVenueLoc').innerHTML = `<i class="fa-solid fa-location-dot"></i> ${venue.location}`;
  document.getElementById('scheduleVenueRate').textContent = formatRupiah(venue.basePrice);
  document.getElementById('scheduleVenueImg').src = venue.img;

  // Reset selected slots for new session
  state.schedule.selectedSlots = [];
  state.schedule.totalPrice = 0;
  updateScheduleSummary();

  document.querySelectorAll('.time-slot-card-desktop').forEach(card => card.classList.remove('selected'));
  navigateToScreen('schedule');
}


// ==========================================================================
// DETAIL PAGE INTERACTIONS
// ==========================================================================
function selectDetailDate(btn, dateText) {
  document.querySelectorAll('.schedule-pills-wrap .date-pill').forEach(pill => pill.classList.remove('active'));
  btn.classList.add('active');
  showToast(`Tanggal bermain dipilih: ${dateText}`);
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
  document.querySelectorAll('.date-card-desktop').forEach(card => card.classList.remove('active'));
  element.classList.add('active');

  state.schedule.selectedDate = fullDate;
  state.schedule.selectedDay = dayName;
  state.schedule.selectedDateNum = dateNum;

  const dateSummary = document.getElementById('summarySelectedDateText');
  if (dateSummary) dateSummary.textContent = `${dayName}, ${fullDate}`;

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
  document.getElementById('scheduleSessionCount').textContent = `${count} sesi dipilih (${count} Jam)`;

  const proceedBtn = document.getElementById('btnScheduleProceed');
  if (proceedBtn) {
    proceedBtn.disabled = count === 0;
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
  document.querySelectorAll('.payment-card-desktop').forEach(c => c.classList.remove('active'));
  cardElement.classList.add('active');

  const names = {
    'ewallet': 'E-Wallet (Gopay / OVO / Dana)',
    'va': 'Transfer Bank (Virtual Account)',
    'qris': 'QRIS Quick Pay'
  };
  state.checkout.paymentMethod = names[methodKey] || 'E-Wallet (Gopay / OVO / Dana)';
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
  } catch (e) {}

  setTimeout(() => {
    document.getElementById('ticketCode').textContent = `#${bookingCode}`;
    document.getElementById('ticketVenue').textContent = state.checkout.venueName;
    document.getElementById('ticketLocation').textContent = state.checkout.location;
    document.getElementById('ticketDate').textContent = state.checkout.date;
    document.getElementById('ticketTime').textContent = state.checkout.time;
    document.getElementById('ticketCustomer').textContent = state.user.name;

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
  const desktopSlot = document.getElementById('desktopAuthSlot');

  if (state.user) {
    localStorage.setItem('arenasport_user', JSON.stringify(state.user));

    if (desktopSlot) {
      desktopSlot.innerHTML = `
        <button class="btn-user-profile" onclick="openUserMenu()">
          <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
          <div class="user-text-wrap">
            <span class="user-name-text">${state.user.name}</span>
            <span class="user-role-tag">${state.user.role || 'Member'}</span>
          </div>
          <i class="fa-solid fa-chevron-down caret-icon"></i>
        </button>
      `;
    }

    const menuName = document.getElementById('userMenuName');
    const menuEmail = document.getElementById('userMenuEmail');
    if (menuName) menuName.textContent = state.user.name;
    if (menuEmail) menuEmail.textContent = state.user.email;
  } else {
    localStorage.removeItem('arenasport_user');

    if (desktopSlot) {
      desktopSlot.innerHTML = `
        <button class="btn-primary-login" onclick="openLoginModal()">
          <i class="fa-solid fa-user"></i> Masuk / Daftar
        </button>
      `;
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
  const ticket = document.querySelector('.eticket-card');
  if (!ticket) {
    showToast('Tiket booking belum tersedia.', 'fa-triangle-exclamation');
    return;
  }

  const ticketData = [
    ['ArenaSport Pass', document.getElementById('ticketCode')?.textContent || ''],
    ['Lapangan', document.getElementById('ticketVenue')?.textContent || ''],
    ['Lokasi', document.getElementById('ticketLocation')?.textContent || ''],
    ['Tanggal', document.getElementById('ticketDate')?.textContent || ''],
    ['Waktu', document.getElementById('ticketTime')?.textContent || ''],
    ['Pemesan', document.getElementById('ticketCustomer')?.textContent || ''],
    ['Status', 'LUNAS']
  ];

  const pdfEscape = value => String(value)
    .replace(/[^\x20-\x7E]/g, '')
    .replace(/([\\()])/g, '\\$1');
  const content = [
    '0.08 0.38 0.27 rg',
    '40 750 515 42 re f',
    'BT /F1 20 Tf 1 1 1 rg 58 775 Td (ArenaSport Pass) Tj ET',
    `BT /F1 11 Tf 1 1 1 rg 430 775 Td (${pdfEscape(ticketData[0][1])}) Tj ET`,
    '0.06 0.09 0.17 rg',
    `BT /F1 18 Tf 58 710 Td (${pdfEscape(ticketData[1][1])}) Tj ET`,
    `BT /F1 11 Tf 0.28 0.34 0.42 rg 58 688 Td (${pdfEscape(ticketData[2][1])}) Tj ET`,
    '0.88 0.91 0.94 RG 58 665 m 537 665 l S',
    ...ticketData.slice(3).flatMap(([label, value], index) => {
      const x = index % 2 === 0 ? 58 : 305;
      const y = 625 - Math.floor(index / 2) * 62;
      return [
        `BT /F1 10 Tf 0.39 0.45 0.53 rg ${x} ${y} Td (${pdfEscape(label)}) Tj ET`,
        `BT /F1 13 Tf 0.06 0.09 0.17 rg ${x} ${y - 18} Td (${pdfEscape(value)}) Tj ET`
      ];
    }),
    '0.88 0.91 0.94 RG 58 375 m 537 375 l S',
    'BT /F1 10 Tf 0.39 0.45 0.53 rg 58 345 Td (Tunjukkan tiket ini kepada staf lapangan saat tiba.) Tj ET',
    'BT /F1 9 Tf 0.39 0.45 0.53 rg 58 50 Td (ArenaSport - Booking lapangan olahraga) Tj ET'
  ].join('\n');

  const objects = [
    '<< /Type /Catalog /Pages 2 0 R >>',
    '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
    '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>',
    `<< /Length ${content.length} >>\nstream\n${content}\nendstream`,
    '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>'
  ];
  let pdf = '%PDF-1.4\n';
  const offsets = [0];
  objects.forEach((object, index) => {
    offsets[index + 1] = pdf.length;
    pdf += `${index + 1} 0 obj\n${object}\nendobj\n`;
  });
  const xrefOffset = pdf.length;
  pdf += `xref\n0 ${objects.length + 1}\n0000000000 65535 f \n`;
  offsets.slice(1).forEach(offset => { pdf += `${String(offset).padStart(10, '0')} 00000 n \n`; });
  pdf += `trailer\n<< /Size ${objects.length + 1} /Root 1 0 R >>\nstartxref\n${xrefOffset}\n%%EOF`;

  const downloadUrl = URL.createObjectURL(new Blob([pdf], { type: 'application/pdf' }));
  const downloadLink = document.createElement('a');
  downloadLink.href = downloadUrl;
  downloadLink.download = `tiket-${(ticketData[0][1] || 'booking').replace(/[^a-z0-9-]/gi, '-').toLowerCase()}.pdf`;
  document.body.appendChild(downloadLink);
  downloadLink.click();
  downloadLink.remove();
  URL.revokeObjectURL(downloadUrl);
  showToast('Tiket berhasil didownload sebagai PDF.', 'fa-file-pdf');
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
    if (btn.classList.contains('fav-heart-btn')) {
      btn.innerHTML = '<i class="fa-regular fa-heart"></i>';
    } else {
      btn.innerHTML = '<i class="fa-regular fa-heart"></i> Simpan';
    }
    showToast('Dihapus dari daftar favorit');
  } else {
    state.favorites.push(venueSlug);
    btn.classList.add('active');
    if (btn.classList.contains('fav-heart-btn')) {
      btn.innerHTML = '<i class="fa-solid fa-heart text-red"></i>';
    } else {
      btn.innerHTML = '<i class="fa-solid fa-heart text-red"></i> Tersimpan';
    }
    showToast('Ditambahkan ke lapangan favorit!', 'fa-heart');
  }
  saveFavorites();
}

function toggleFavoriteList() {
  showToast(`Anda memiliki ${state.favorites.length} lapangan favorit disimpan.`, 'fa-heart');
}

function handleSearch(query) {
  const cards = document.querySelectorAll('.field-card-desktop');
  const term = query.toLowerCase().trim();

  cards.forEach(card => {
    const text = card.textContent.toLowerCase();
    if (text.includes(term)) {
      card.style.display = 'flex';
    } else {
      card.style.display = 'none';
    }
  });
}

function filterByCategory(categoryKey, element) {
  if (element) {
    document.querySelectorAll('.category-item').forEach(item => item.classList.remove('active'));
    element.classList.add('active');
  }

  const cards = document.querySelectorAll('.field-card-desktop');
  cards.forEach(card => {
    const catData = card.getAttribute('data-category') || '';
    if (categoryKey === 'all' || catData.includes(categoryKey)) {
      card.style.display = 'flex';
    } else {
      card.style.display = 'none';
    }
  });

  if (categoryKey !== 'all') {
    showToast(`Memfilter kategori: ${element ? element.querySelector('.category-label').textContent : categoryKey}`);
  }
}


// ==========================================================================
// HELPERS (Formatting, Toasts)
// ==========================================================================
function formatRupiah(num) {
  return 'Rp ' + Number(num).toLocaleString('id-ID');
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
