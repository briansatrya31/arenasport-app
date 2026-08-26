<?php
/**
 * ==========================================================================
 * ARENASPORT - VENUES & FIELDS API (PHP & DATABASE)
 * List Venues, Category Filter, Search Filter, & Venue Details
 * ==========================================================================
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../db.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';

try {
    switch ($action) {
        // --- 1. List Venues (with optional category & search) ---
        case 'list':
            $category = trim($_GET['category'] ?? 'all');
            $query = trim($_GET['q'] ?? '');

            $sql = "SELECT * FROM venues WHERE 1=1";
            $params = [];

            if (!empty($category) && $category !== 'all') {
                $sql .= " AND category LIKE :category";
                $params[':category'] = "%{$category}%";
            }

            if (!empty($query)) {
                $sql .= " AND (name LIKE :query OR location LIKE :query OR address LIKE :query)";
                $params[':query'] = "%{$query}%";
            }

            $sql .= " ORDER BY id ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $venues = $stmt->fetchAll();

            echo json_encode(['status' => 'success', 'data' => $venues]);
            break;

        // --- 2. Get Venue Detail by Slug or ID ---
        case 'detail':
            $slug = trim($_GET['slug'] ?? 'stadion-hijau-pratama');
            $stmt = $pdo->prepare("SELECT * FROM venues WHERE slug = :slug OR id = :id LIMIT 1");
            $stmt->execute([':slug' => $slug, ':id' => is_numeric($slug) ? $slug : 0]);
            $venue = $stmt->fetch();

            if (!$venue) {
                echo json_encode(['status' => 'error', 'message' => 'Lapangan tidak ditemukan']);
                exit;
            }

            // Get facilities
            $facStmt = $pdo->prepare("SELECT name, icon FROM facilities WHERE venue_id = :venue_id");
            $facStmt->execute([':venue_id' => $venue['id']]);
            $facilities = $facStmt->fetchAll();

            $venue['facilities'] = $facilities;

            echo json_encode(['status' => 'success', 'data' => $venue]);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Action tidak valid.']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
