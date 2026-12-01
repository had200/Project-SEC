<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$conn = mysqli_connect('127.0.0.1', 'root', '', 'products_lab');
if (!$conn) { exit(json_encode(['error' => 'DB Error'])); }

$name = $_POST['name'] ?? '';
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (strlen($name) < 1 || strpos($email, '@') === false || strlen($password) < 4) {
    http_response_code(400);
    exit(json_encode(['error' => 'Check account details']));
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'customer')");
mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);

if (mysqli_stmt_execute($stmt)) {
    http_response_code(201);
    echo json_encode(['message' => 'Compte créé avec succès']);
} else {
    http_response_code(409);
    echo json_encode(['error' => 'Email déjà utilisé']);
}
mysqli_close($conn);
?>