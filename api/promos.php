<?php
/**
 * ==========================================================================
 * ARENASPORT - PROMO CODES API (PHP & DATABASE)
 * Validate and Apply Promo Codes
 * ==========================================================================
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../db.php';

$pdo = getDBConnection();
$code = trim($_GET['code'] ?? $_POST['code'] ?? '');

if (empty($code)) {
    echo json_encode(['status' => 'error', 'message' => 'Kode promo tidak boleh kosong.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM promo_codes WHERE UPPER(code) = UPPER(:code) AND is_active = 1 LIMIT 1");
    $stmt->execute([':code' => $code]);
    $promo = $stmt->fetch();

    if ($promo) {
        echo json_encode([
            'status' => 'success',
            'message' => "Kode promo '{$promo['code']}' berhasil digunakan!",
            'data' => [
                'code' => $promo['code'],
                'discount_amount' => intval($promo['discount_amount']),
                'discount_percent' => intval($promo['discount_percent']),
                'min_spend' => intval($promo['min_spend'])
            ]
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => "Kode promo '{$code}' tidak valid atau sudah kedaluwarsa."
        ]);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
