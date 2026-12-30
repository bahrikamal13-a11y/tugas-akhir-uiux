<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../form%20input/form.html');
    exit;
}

$nomor = trim((string)($_POST['nomor_surat'] ?? ''));
$pengirim = trim((string)($_POST['pengirim'] ?? ''));
$unit = trim((string)($_POST['unit_id'] ?? ''));
$perihal = trim((string)($_POST['perihal'] ?? ''));
$ringkas = trim((string)($_POST['isi_ringkas'] ?? ''));

if ($nomor === '' || $pengirim === '' || $unit === '' || $perihal === '') {
    header('Location: ../form%20input/form.html?status=error&message=' . urlencode('Nomor surat, pengirim, unit tujuan, dan perihal wajib diisi.'));
    exit;
}

$dokumen = null;
if (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['pdf','docx','jpg','jpeg'];
    $ext = strtolower(pathinfo((string)$_FILES['dokumen']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        header('Location: ../form%20input/form.html?status=error&message=' . urlencode('Dokumen harus PDF, DOCX, JPG, atau JPEG.'));
        exit;
    }
    if ((int)$_FILES['dokumen']['size'] > 10 * 1024 * 1024) {
        header('Location: ../form%20input/form.html?status=error&message=' . urlencode('Ukuran dokumen maksimal 10MB.'));
        exit;
    }
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $dokumen = bin2hex(random_bytes(8)) . '.' . $ext;
    move_uploaded_file($_FILES['dokumen']['tmp_name'], $uploadDir . '/' . $dokumen);
}

try {
    $stmt = db()->prepare(
        'INSERT INTO surat_masuk (nomor_surat,pengirim,unit_tujuan,perihal,isi_ringkas,dokumen,status)
         VALUES (:nomor,:pengirim,:unit,:perihal,:ringkas,:dokumen,:status)'
    );
    $stmt->execute([
        'nomor' => $nomor,
        'pengirim' => $pengirim,
        'unit' => $unit,
        'perihal' => $perihal,
        'ringkas' => $ringkas !== '' ? $ringkas : null,
        'dokumen' => $dokumen,
        'status' => 'Baru',
    ]);
    header('Location: ../form%20input/form.html?status=success&message=' . urlencode('Surat berhasil disimpan ke database.'));
    exit;
} catch (Throwable $e) {
    header('Location: ../form%20input/form.html?status=error&message=' . urlencode('Surat gagal disimpan. Periksa database dan schema.sql.'));
    exit;
}
