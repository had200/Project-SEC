<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$conn = mysqli_connect('127.0.0.1', 'root', '', 'products_lab');
if (!$conn) { exit(json_encode(['error' => 'Base de données indisponible'])); }

$action = isset($_POST['action']) ? $_POST['action'] : 'search';

// ==========================================
// VÉRIFICATION DU TOKEN (Pour TOUTES les actions)
// ==========================================
$token = $_POST['token'] ?? '';
$tokenHash = hash('sha256', $token);
$now = time();

$stmt = mysqli_prepare($conn, "SELECT u.role FROM login_sessions s JOIN users u ON u.id = s.user_id WHERE s.token_hash = ? AND s.expires_at > ?");
mysqli_stmt_bind_param($stmt, 'si', $tokenHash, $now);
mysqli_stmt_execute($stmt);
$session = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Si le Token n'existe pas ou a expiré (Erreur 401)
if (!$session) {
    http_response_code(401);
    exit(json_encode(['error' => 'Veuillez vous connecter ou session expirée.']));
}

// Si c'est une recherche, on continue (tout utilisateur connecté peut chercher)
if ($action == 'search') {
    $name = $_POST['name'] ?? '';
    $sql = "SELECT /*+ MAX_EXECUTION_TIME(4000) */ id, name, price 
            FROM products 
            WHERE name = '$name' 
            LIMIT 40";
            
    $result = mysqli_query($conn, $sql);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    echo json_encode($rows);

} elseif ($action == 'update') {
    // Pour l'update, on vérifie EN PLUS si c'est un manager
    if ($session['role'] !== 'manager') {
        http_response_code(403);
        exit(json_encode(['error' => 'Accès réservé au Manager.']));
    }

    // Si tout est bon, on fait l'UPDATE
    $id = $_POST['id'] ?? '';
    $price = $_POST['price'] ?? '';
    $sql = "UPDATE products SET price = $price WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => 'Prix mis à jour avec succès']);
    } else {
        echo json_encode(['error' => 'Erreur SQL']);
    }
}
mysqli_close($conn);
?>