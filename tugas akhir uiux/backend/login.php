<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login/login.html');
    exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$role = (string)($_POST['role'] ?? '');

if ($username === '' || $password === '' || !in_array($role, ['user','admin','pimpinan'], true)) {
    header('Location: ../login/login.html?error=' . urlencode('Username, password, dan hak akses wajib diisi.'));
    exit;
}

try {
    $stmt = db()->prepare(
        'SELECT id, username, password_hash, role, nama FROM users
         WHERE (username = :value OR email = :value2 OR nip = :value3) AND role = :role
         LIMIT 1'
    );
    $stmt->execute(['value' => $username, 'value2' => $username, 'value3' => $username, 'role' => $role]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        header('Location: ../login/login.html?error=' . urlencode('Kredensial atau hak akses tidak sesuai.'));
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['nama'] = $user['nama'];
    header('Location: admin/index.php');
    exit;
} catch (Throwable $e) {
    header('Location: ../login/login.html?error=' . urlencode('Database tidak dapat diakses. Jalankan schema.sql dan periksa konfigurasi database.'));
    exit;
}
