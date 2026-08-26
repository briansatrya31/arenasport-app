<?php
/**
 * ==========================================================================
 * ARENASPORT - DATABASE CONNECTION & AUTO-MIGRATION (PDO)
 * Supports SQLite (Zero Config / Plug-and-Play) & MySQL (XAMPP / Laragon)
 * ==========================================================================
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_DRIVER', 'sqlite'); // 'sqlite' or 'mysql'

// MySQL configuration (used if DB_DRIVER is set to 'mysql')
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'arenasport_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// SQLite file path
define('SQLITE_FILE', __DIR__ . '/database.sqlite');

/**
 * Get PDO Database Connection
 * @return PDO
 */
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        if (DB_DRIVER === 'mysql') {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } else {
            // SQLite (Default, no setup needed)
            $dsn = "sqlite:" . SQLITE_FILE;
            $pdo = new PDO($dsn, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        }

        // Initialize schema and seed data if not yet created
        initDatabase($pdo);

        return $pdo;
    } catch (PDOException $e) {
        // If MySQL fails, fallback gracefully to SQLite
        if (DB_DRIVER === 'mysql') {
            try {
                $dsn = "sqlite:" . SQLITE_FILE;
                $pdo = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
                initDatabase($pdo);
                return $pdo;
            } catch (Exception $ex) {
                die("Database connection error: " . $ex->getMessage());
            }
        }
        die("Database connection error: " . $e->getMessage());
    }
}

/**
 * Auto-create tables and seed demo data if tables do not exist
 * @param PDO $pdo
 */
function initDatabase($pdo) {
    // 1. Users Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) UNIQUE NOT NULL,
            phone VARCHAR(30),
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(50) DEFAULT 'Member',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // 2. Venues Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS venues (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug VARCHAR(100) UNIQUE NOT NULL,
            name VARCHAR(150) NOT NULL,
            category VARCHAR(100) NOT NULL,
            location VARCHAR(150) NOT NULL,
            address TEXT NOT NULL,
            court_type VARCHAR(100) NOT NULL,
            base_price INTEGER NOT NULL,
            rating DECIMAL(3,1) DEFAULT 4.8,
            reviews_count VARCHAR(20) DEFAULT '100+',
            image_url TEXT NOT NULL,
            description TEXT NOT NULL
        );
    ");

    // 3. Facilities Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS facilities (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            venue_id INTEGER NOT NULL,
            name VARCHAR(100) NOT NULL,
            icon VARCHAR(50) NOT NULL,
            FOREIGN KEY (venue_id) REFERENCES venues(id) ON DELETE CASCADE
        );
    ");

    // 4. Bookings Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS bookings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            booking_code VARCHAR(50) UNIQUE NOT NULL,
            user_id INTEGER,
            customer_name VARCHAR(100) NOT NULL,
            customer_email VARCHAR(150),
            customer_phone VARCHAR(30),
            venue_name VARCHAR(150) NOT NULL,
            venue_location VARCHAR(150) NOT NULL,
            court_name VARCHAR(100) NOT NULL,
            booking_date VARCHAR(100) NOT NULL,
            time_slots TEXT NOT NULL,
            total_hours INTEGER DEFAULT 1,
            rental_fee INTEGER NOT NULL,
            service_fee INTEGER DEFAULT 2500,
            promo_code VARCHAR(50),
            discount_amount INTEGER DEFAULT 0,
            total_payment INTEGER NOT NULL,
            payment_method VARCHAR(50) NOT NULL,
            payment_status VARCHAR(50) DEFAULT 'Lunas',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // 5. Promo Codes Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS promo_codes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            code VARCHAR(50) UNIQUE NOT NULL,
            discount_amount INTEGER NOT NULL,
            discount_percent INTEGER DEFAULT 0,
            min_spend INTEGER DEFAULT 0,
            is_active INTEGER DEFAULT 1
        );
    ");

    // Seed Demo Data if empty
    seedInitialData($pdo);
}

/**
 * Seed initial venues, promo codes and demo user if empty
 * @param PDO $pdo
 */
function seedInitialData($pdo) {
    // Check if users exist
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $userCount = $stmt->fetch()['count'];

    if ($userCount == 0) {
        $defaultPassword = password_hash('password123', PASSWORD_BCRYPT);
        $insertUser = $pdo->prepare("
            INSERT INTO users (name, email, phone, password_hash, role) 
            VALUES (:name, :email, :phone, :password, :role)
        ");
        $insertUser->execute([
            ':name' => 'Budi Santoso',
            ':email' => 'budi@example.com',
            ':phone' => '081298765432',
            ':password' => $defaultPassword,
            ':role' => 'Gold Member'
        ]);
    }

    // Check if venues exist
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM venues");
    $venueCount = $stmt->fetch()['count'];

    if ($venueCount == 0) {
        $venues = [
            [
                'slug' => 'galaxy-mini-soccer',
                'name' => 'Galaxy Mini Soccer',
                'category' => 'mini-soccer sintetis',
                'location' => 'Kuningan, Jakarta Selatan',
                'address' => 'Jl. HR Rasuna Said Blok B No. 14, Kuningan, Jakarta Selatan',
                'court_type' => 'Lapangan A (Vinyl & Sintetis)',
                'base_price' => 250000,
                'rating' => 4.9,
                'reviews_count' => '240+ Ulasan',
                'image_url' => 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=900&q=80',
                'description' => 'Galaxy Mini Soccer adalah arena mini soccer premium dengan rumput sintetis standar internasional. Dilengkapi dengan lampu penerangan LED malam berkualitas tinggi dan area penonton yang nyaman.'
            ],
            [
                'slug' => 'arena-hijau-utama',
                'name' => 'Arena Hijau Utama',
                'category' => 'indoor sintetis',
                'location' => 'Grogol, Jakarta Barat',
                'address' => 'Jl. Kyai Tapa No. 12, Grogol, Jakarta Barat',
                'court_type' => 'Lapangan B (Interlock)',
                'base_price' => 150000,
                'rating' => 4.7,
                'reviews_count' => '95+ Ulasan',
                'image_url' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=900&q=80',
                'description' => 'Arena Hijau Utama menyediakan sarana futsal dan mini soccer indoor beratap dengan sirkulasi udara yang sejuk dan lapangan interlock anti-slip standar kompetisi.'
            ],
            [
                'slug' => 'stadion-hijau-pratama',
                'name' => 'Stadion Hijau Pratama',
                'category' => 'rumput-asli mini-soccer',
                'location' => 'Jakarta Pusat, DKI Jakarta',
                'address' => 'Jl. Atletik No. 45, Jakarta Pusat',
                'court_type' => 'Lapangan Utama (Standar FIFA)',
                'base_price' => 250000,
                'rating' => 4.8,
                'reviews_count' => '120+ Ulasan',
                'image_url' => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=900&q=80',
                'description' => 'Stadion Hijau Pratama menawarkan pengalaman bermain sepak bola kelas dunia dengan rumput sintetis standar FIFA. Terletak di pusat kota dengan akses mudah, lapangan ini dirancang untuk pertandingan intensitas tinggi maupun latihan santai bersama teman. Keamanan dan kenyamanan Anda adalah prioritas kami.'
            ],
            [
                'slug' => 'arena-futsal-pro-1',
                'name' => 'Arena Futsal Pro-1',
                'category' => 'indoor sintetis',
                'location' => 'Jakarta Selatan, DKI Jakarta',
                'address' => 'Jl. Fatmawati Raya No. 88, Jakarta Selatan',
                'court_type' => 'Lapangan 1 (Taraflex)',
                'base_price' => 150000,
                'rating' => 4.8,
                'reviews_count' => '150+ Ulasan',
                'image_url' => 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=600&q=80',
                'description' => 'Arena Futsal Pro-1 hadir dengan lantai Taraflex berkualitas internasional, cocok untuk latihan rutin dan turnamen futsal profesional di area Jakarta Selatan.'
            ]
        ];

        $insertVenue = $pdo->prepare("
            INSERT INTO venues (slug, name, category, location, address, court_type, base_price, rating, reviews_count, image_url, description)
            VALUES (:slug, :name, :category, :location, :address, :court_type, :base_price, :rating, :reviews_count, :image_url, :description)
        ");

        $insertFacility = $pdo->prepare("
            INSERT INTO facilities (venue_id, name, icon) VALUES (:venue_id, :name, :icon)
        ");

        foreach ($venues as $v) {
            $insertVenue->execute([
                ':slug' => $v['slug'],
                ':name' => $v['name'],
                ':category' => $v['category'],
                ':location' => $v['location'],
                ':address' => $v['address'],
                ':court_type' => $v['court_type'],
                ':base_price' => $v['base_price'],
                ':rating' => $v['rating'],
                ':reviews_count' => $v['reviews_count'],
                ':image_url' => $v['image_url'],
                ':description' => $v['description']
            ]);
            $venueId = $pdo->lastInsertId();

            // Default facilities
            $facilities = [
                ['name' => 'Parkir Luas', 'icon' => 'fa-square-parking'],
                ['name' => 'Ruang Ganti', 'icon' => 'fa-shower'],
                ['name' => 'Lampu Malam', 'icon' => 'fa-lightbulb'],
                ['name' => 'Free WiFi', 'icon' => 'fa-wifi']
            ];
            foreach ($facilities as $fac) {
                $insertFacility->execute([
                    ':venue_id' => $venueId,
                    ':name' => $fac['name'],
                    ':icon' => $fac['icon']
                ]);
            }
        }
    }

    // Seed Promo Codes
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM promo_codes");
    if ($stmt->fetch()['count'] == 0) {
        $insertPromo = $pdo->prepare("
            INSERT INTO promo_codes (code, discount_amount, discount_percent, min_spend, is_active)
            VALUES (:code, :discount_amount, :discount_percent, :min_spend, :is_active)
        ");
        $insertPromo->execute([
            ':code' => 'MAINKAN',
            ':discount_amount' => 15000,
            ':discount_percent' => 30,
            ':min_spend' => 100000,
            ':is_active' => 1
        ]);
        $insertPromo->execute([
            ':code' => 'ARENASPORT',
            ':discount_amount' => 20000,
            ':discount_percent' => 10,
            ':min_spend' => 150000,
            ':is_active' => 1
        ]);
    }

    // Seed Sample Booking History
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM bookings");
    if ($stmt->fetch()['count'] == 0) {
        $insertBooking = $pdo->prepare("
            INSERT INTO bookings (booking_code, user_id, customer_name, customer_email, customer_phone, venue_name, venue_location, court_name, booking_date, time_slots, total_hours, rental_fee, service_fee, promo_code, discount_amount, total_payment, payment_method, payment_status)
            VALUES (:booking_code, :user_id, :customer_name, :customer_email, :customer_phone, :venue_name, :venue_location, :court_name, :booking_date, :time_slots, :total_hours, :rental_fee, :service_fee, :promo_code, :discount_amount, :total_payment, :payment_method, :payment_status)
        ");
        $insertBooking->execute([
            ':booking_code' => 'BK-20240520-01',
            ':user_id' => 1,
            ':customer_name' => 'Budi Santoso',
            ':customer_email' => 'budi@example.com',
            ':customer_phone' => '081298765432',
            ':venue_name' => 'Galaxy Mini Soccer',
            ':venue_location' => 'Kuningan, Jakarta Selatan',
            ':court_name' => 'Lapangan Galaxy 1',
            ':booking_date' => 'Sabtu, 18 Mei 2024',
            ':time_slots' => '18:00 - 20:00 (2 Jam)',
            ':total_hours' => 2,
            ':rental_fee' => 500000,
            ':service_fee' => 2500,
            ':promo_code' => 'MAINKAN',
            ':discount_amount' => 15000,
            ':total_payment' => 487500,
            ':payment_method' => 'E-Wallet (Gopay/OVO)',
            ':payment_status' => 'Lunas'
        ]);
    }
}
?>
