<?php
// Pastikan response berupa JSON
header('Content-Type: application/json');

// Ambil data POST
$data = $_POST;

// Misal ada input name dan email
$response = [
    'status'    => 'success',
    'message'   => 'Data diterima',
    'data'      => $data,
    'exp'       => explode('<br>', $data['data'])
];

// Return JSON
echo json_encode($response);
