<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = $_POST['uid'] ?? '';
    $img = $_POST['img'] ?? '';

    // Decode base64 (karena kamu sudah pakai encodeURIComponent di JS)
    $img = urldecode($img);

    // Hapus prefix data URL kalau ada (misalnya "data:image/png;base64,....")
    if (strpos($img, 'base64,') !== false) {
        $img = explode('base64,', $img)[1];
    }

    // Decode base64 ke binary
    $data = base64_decode($img);

    if ($data === false) {
        echo json_encode(['status' => 'error', 'message' => 'Base64 decode gagal']);
        exit;
    }

    // Tentukan folder simpan
    $folder = __DIR__ . '/uploads/';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Nama file unik (misal berdasarkan uid + timestamp)
    $filename = $folder . $uid . '_' . time() . '.png';

    // Simpan file
    if (file_put_contents($filename, $data)) {
        echo json_encode(['status' => 'success', 'file' => $filename]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan file']);
    }
}
