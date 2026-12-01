<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$conn = mysqli_connect('127.0.0.1', 'root', '', 'products_lab');
if (!$conn) { exit(json_encode(['error' => 'DB Error'])); }

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$stmt = mysqli_prepare($conn, 'SELECT id, name, password_hash, role FROM users WHERE email = ?');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    exit(json_encode(['error' => 'Email ou mot de passe incorrect']));
}

// Génération du Token
$token = bin2hex(random_bytes(32));
$tokenHash = hash('sha256', $token);
$expires = time() + 30; // 30 secondes pour l expiration du token

$stmt = mysqli_prepare($conn, 'INSERT INTO login_sessions (token_hash, user_id, expires_at) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sii', $tokenHash, $user['id'], $expires);
mysqli_stmt_execute($stmt);

echo json_encode(['token' => $token, 'name' => $user['name'], 'role' => $user['role']]);
mysqli_close($conn);
?>