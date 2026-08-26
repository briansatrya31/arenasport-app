<?php
/**
 * ==========================================================================
 * ARENASPORT - AUTHENTICATION API (PHP & DATABASE)
 * Login, Register, Logout, Current User State, & Demo User Login
 * ==========================================================================
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../db.php';

$pdo = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];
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
        // --- 1. Get Current User Info ---
        case 'me':
            if (!empty($_SESSION['user_id'])) {
                $stmt = $pdo->prepare("SELECT id, name, email, phone, role, created_at FROM users WHERE id = :id");
                $stmt->execute([':id' => $_SESSION['user_id']]);
                $user = $stmt->fetch();
                if ($user) {
                    echo json_encode(['status' => 'success', 'logged_in' => true, 'user' => $user]);
                    exit;
                }
            }
            echo json_encode(['status' => 'success', 'logged_in' => false, 'user' => null]);
            break;

        // --- 2. User Login ---
        case 'login':
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($email) || empty($password)) {
                echo json_encode(['status' => 'error', 'message' => 'Email dan kata sandi wajib diisi!']);
                exit;
            }

            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                unset($user['password_hash']);
                echo json_encode(['status' => 'success', 'message' => 'Login berhasil!', 'user' => $user]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Email atau kata sandi tidak cocok!']);
            }
            break;

        // --- 3. User Register ---
        case 'register':
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($name) || empty($email) || empty($password)) {
                echo json_encode(['status' => 'error', 'message' => 'Nama, email, dan kata sandi wajib diisi!']);
                exit;
            }

            // Check if email already registered
            $check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
            $check->execute([':email' => $email]);
            if ($check->fetch()) {
                echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar. Silakan gunakan email lain atau login!']);
                exit;
            }

            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("
                INSERT INTO users (name, email, phone, password_hash, role) 
                VALUES (:name, :email, :phone, :password, 'Member')
            ");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':password' => $passwordHash
            ]);

            $newId = $pdo->lastInsertId();
            $_SESSION['user_id'] = $newId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;

            $newUser = [
                'id' => $newId,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'role' => 'Member'
            ];

            echo json_encode(['status' => 'success', 'message' => 'Registrasi akun berhasil!', 'user' => $newUser]);
            break;

        // --- 4. 1-Click Demo Login ---
        case 'demo_login':
            $stmt = $pdo->prepare("SELECT id, name, email, phone, role FROM users WHERE email = 'budi@example.com' LIMIT 1");
            $stmt->execute();
            $demoUser = $stmt->fetch();

            if (!$demoUser) {
                // Create if doesn't exist
                $pwd = password_hash('password123', PASSWORD_BCRYPT);
                $insert = $pdo->prepare("
                    INSERT INTO users (name, email, phone, password_hash, role) 
                    VALUES ('Budi Santoso', 'budi@example.com', '081298765432', :pwd, 'Gold Member')
                ");
                $insert->execute([':pwd' => $pwd]);
                $demoUser = [
                    'id' => $pdo->lastInsertId(),
                    'name' => 'Budi Santoso',
                    'email' => 'budi@example.com',
                    'phone' => '081298765432',
                    'role' => 'Gold Member'
                ];
            }

            $_SESSION['user_id'] = $demoUser['id'];
            $_SESSION['user_name'] = $demoUser['name'];
            $_SESSION['user_email'] = $demoUser['email'];

            echo json_encode(['status' => 'success', 'message' => 'Masuk sebagai Demo Member (Budi Santoso)', 'user' => $demoUser]);
            break;

        // --- 5. Social Login Simulation ---
        case 'social_login':
            $provider = trim($_POST['provider'] ?? 'Google');
            $socialEmail = 'user.' . strtolower($provider) . '@arenasport.id';
            $socialName = 'User ' . $provider;

            $stmt = $pdo->prepare("SELECT id, name, email, phone, role FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $socialEmail]);
            $user = $stmt->fetch();

            if (!$user) {
                $pwd = password_hash('socialauth123', PASSWORD_BCRYPT);
                $ins = $pdo->prepare("
                    INSERT INTO users (name, email, phone, password_hash, role)
                    VALUES (:name, :email, '08128889999', :pwd, 'Member')
                ");
                $ins->execute([':name' => $socialName, ':email' => $socialEmail, ':pwd' => $pwd]);
                $user = [
                    'id' => $pdo->lastInsertId(),
                    'name' => $socialName,
                    'email' => $socialEmail,
                    'phone' => '08128889999',
                    'role' => 'Member'
                ];
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            echo json_encode(['status' => 'success', 'message' => "Berhasil login dengan {$provider}!", 'user' => $user]);
            break;

        // --- 6. Logout ---
        case 'logout':
            $_SESSION = [];
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            session_destroy();
            echo json_encode(['status' => 'success', 'message' => 'Anda telah berhasil keluar dari akun.']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Action tidak dikenali.']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
