<?php
/**
 * ==========================================================================
 * ARENASPORT - BOOKINGS & PAYMENTS API (PHP & DATABASE)
 * Create Booking, Process Payment, View User Bookings, & E-Ticket Retrieval
 * ==========================================================================
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../db.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Support JSON payload
$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);
if ($jsonData && is_array($jsonData)) {
    $_POST = array_merge($_POST, $jsonData);
}
if (empty($action) && isset($_POST['action'])) {
    $action = $_POST['action'];
}

try {
    switch ($action) {
        // --- 1. Create New Booking ---
        case 'create':
            $userId = $_SESSION['user_id'] ?? null;
            $customerName = trim($_POST['customer_name'] ?? '');
            $customerEmail = trim($_POST['customer_email'] ?? '');
            $customerPhone = trim($_POST['customer_phone'] ?? '');

            if (empty($customerName) && !empty($userId)) {
                $userStmt = $pdo->prepare("SELECT name, email, phone FROM users WHERE id = :id");
                $userStmt->execute([':id' => $userId]);
                $u = $userStmt->fetch();
                if ($u) {
                    $customerName = $u['name'];
                    $customerEmail = $u['email'];
                    $customerPhone = $u['phone'];
                }
            }

            if (empty($customerName)) {
                $customerName = 'Budi Santoso';
            }

            $venueName = trim($_POST['venue_name'] ?? 'Arena Sport Kuningan');
            $venueLoc = trim($_POST['venue_location'] ?? 'Jakarta Selatan, DKI Jakarta');
            $courtName = trim($_POST['court_name'] ?? 'Lapangan A (Vinyl)');
            $bookingDate = trim($_POST['booking_date'] ?? 'Sabtu, 24 Mei 2024');
            $timeSlots = trim($_POST['time_slots'] ?? '19:00 - 21:00 (2 Jam)');
            $totalHours = intval($_POST['total_hours'] ?? 2);
            $rentalFee = intval($_POST['rental_fee'] ?? 300000);
            $serviceFee = intval($_POST['service_fee'] ?? 2500);
            $promoCode = trim($_POST['promo_code'] ?? 'MAINKAN');
            $discountAmount = intval($_POST['discount_amount'] ?? 15000);
            $totalPayment = intval($_POST['total_payment'] ?? 287500);
            $paymentMethod = trim($_POST['payment_method'] ?? 'E-Wallet (Gopay/OVO)');

            // Generate Booking Code
            $bookingCode = 'BK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $insertStmt = $pdo->prepare("
                INSERT INTO bookings (
                    booking_code, user_id, customer_name, customer_email, customer_phone,
                    venue_name, venue_location, court_name, booking_date, time_slots,
                    total_hours, rental_fee, service_fee, promo_code, discount_amount,
                    total_payment, payment_method, payment_status
                ) VALUES (
                    :booking_code, :user_id, :customer_name, :customer_email, :customer_phone,
                    :venue_name, :venue_location, :court_name, :booking_date, :time_slots,
                    :total_hours, :rental_fee, :service_fee, :promo_code, :discount_amount,
                    :total_payment, :payment_method, 'Lunas'
                )
            ");

            $insertStmt->execute([
                ':booking_code' => $bookingCode,
                ':user_id' => $userId,
                ':customer_name' => $customerName,
                ':customer_email' => $customerEmail,
                ':customer_phone' => $customerPhone,
                ':venue_name' => $venueName,
                ':venue_location' => $venueLoc,
                ':court_name' => $courtName,
                ':booking_date' => $bookingDate,
                ':time_slots' => $timeSlots,
                ':total_hours' => $totalHours,
                ':rental_fee' => $rentalFee,
                ':service_fee' => $serviceFee,
                ':promo_code' => $promoCode,
                ':discount_amount' => $discountAmount,
                ':total_payment' => $totalPayment,
                ':payment_method' => $paymentMethod
            ]);

            $bookingId = $pdo->lastInsertId();

            $bookingData = [
                'id' => $bookingId,
                'booking_code' => $bookingCode,
                'customer_name' => $customerName,
                'venue_name' => $venueName,
                'venue_location' => $venueLoc,
                'court_name' => $courtName,
                'booking_date' => $bookingDate,
                'time_slots' => $timeSlots,
                'total_payment' => $totalPayment,
                'payment_method' => $paymentMethod,
                'payment_status' => 'Lunas'
            ];

            echo json_encode(['status' => 'success', 'message' => 'Pembayaran berhasil dikonfirmasi!', 'data' => $bookingData]);
            break;

        // --- 2. Get User Booking History ---
        case 'history':
            $userId = $_SESSION['user_id'] ?? null;
            if ($userId) {
                $stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = :user_id ORDER BY id DESC");
                $stmt->execute([':user_id' => $userId]);
            } else {
                $stmt = $pdo->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 10");
            }
            $bookings = $stmt->fetchAll();

            echo json_encode(['status' => 'success', 'data' => $bookings]);
            break;

        // --- 3. Get Single Booking Ticket by Code ---
        case 'ticket':
            $code = trim($_GET['code'] ?? '');
            $stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_code = :code OR id = :id LIMIT 1");
            $stmt->execute([':code' => $code, ':id' => is_numeric($code) ? $code : 0]);
            $ticket = $stmt->fetch();

            if (!$ticket) {
                echo json_encode(['status' => 'error', 'message' => 'Tiket booking tidak ditemukan.']);
                exit;
            }

            echo json_encode(['status' => 'success', 'data' => $ticket]);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Action tidak valid.']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
