<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$conn = mysqli_connect('127.0.0.1', 'root', '', 'products_lab');
$token = $_POST['token'] ?? '';
$tokenHash = hash('sha256', $token);

$stmt = mysqli_prepare($conn, 'DELETE FROM login_sessions WHERE token_hash = ?');
mysqli_stmt_bind_param($stmt, 's', $tokenHash);
mysqli_stmt_execute($stmt);

echo json_encode(['message' => 'Déconnecté']);
mysqli_close($conn);
?>