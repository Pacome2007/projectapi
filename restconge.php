<?php
// ============================================================
//  REST API 1 — Gestion des Congés & Salaires
//  Port : 8081
//  Base URL : http://localhost//projetapi/api/restconge.php
// ============================================================
//
//  ENDPOINTS :
//   GET    /restconge.php?resource=conges                  → liste tous les congés
//   GET    /restconge.php?resource=conges&matricule=XXX    → congés d'un fonctionnaire
//   GET    /restconge.php?resource=conges&id=5             → un congé spécifique
//   POST   /restconge.php?resource=conges                  → créer une demande
//   PUT    /restconge.php?resource=conges&id=5             → modifier le statut
//   DELETE /restconge.php?resource=conges&id=5             → supprimer
//
//   GET    /restconge.php?resource=salaires&matricule=XXX  → fiches de paie
//   GET    /restconge.php?resource=salaires&mois=2024-11   → paie du mois
//   POST   /restconge.php?resource=salaires                → ajouter une fiche
// ============================================================

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// -- Connexion -----------------------------------------------
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=db_conges;charset=utf8mb4',
        'root', '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    respond(500, ['error' => 'Connexion DB échouée : ' . $e->getMessage()]);
}

$method   = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? '';

// -- Routage -------------------------------------------------
switch ($resource) {
    case 'conges':   handleConges($method);  break;
    case 'salaires': handleSalaires($method); break;
    default:
        respond(200, [
            'service'   => 'REST API 1 — Congés & Salaires',
            'version'   => '1.0',
            'endpoints' => [
                'GET  /restconge.php?resource=conges',
                'GET  /restconge.php?resource=conges&matricule=FCT-2015-00101',
                'GET  /restconge.php?resource=conges&id=1',
                'POST /restconge.php?resource=conges  (body JSON)',
                'PUT  /restconge.php?resource=conges&id=1  (body JSON)',
                'DELETE /restconge.php?resource=conges&id=1',
                'GET  /restconge.php?resource=salaires&matricule=FCT-2015-00101',
                'POST /restconge.php?resource=salaires  (body JSON)',
            ]
        ]);
}

// ============================================================
//  CONGES
// ============================================================
function handleConges(string $method): void {
    global $pdo;

    switch ($method) {
        // ---- GET -------------------------------------------
        case 'GET':
            if (!empty($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT * FROM conges WHERE id = ?");
                $stmt->execute([(int)$_GET['id']]);
                $row = $stmt->fetch();
                if (!$row) respond(404, ['error' => 'Congé introuvable']);
                respond(200, ['status' => 'success', 'data' => $row]);
            }
            if (!empty($_GET['matricule'])) {
                $stmt = $pdo->prepare("SELECT * FROM conges WHERE matricule = ? ORDER BY date_debut DESC");
                $stmt->execute([$_GET['matricule']]);
                respond(200, ['status' => 'success', 'data' => $stmt->fetchAll(), 'count' => $stmt->rowCount()]);
            }
            $stmt = $pdo->query("SELECT * FROM conges ORDER BY created_at DESC");
            respond(200, ['status' => 'success', 'data' => $stmt->fetchAll(), 'count' => $stmt->rowCount()]);
            break;

        // ---- POST ------------------------------------------
        case 'POST':
            $body = json_decode(file_get_contents('php://input'), true);
            $required = ['matricule', 'type_conge', 'date_debut', 'date_fin'];
            foreach ($required as $field) {
                if (empty($body[$field])) respond(400, ['error' => "Champ requis manquant : $field"]);
            }
            $d1     = new DateTime($body['date_debut']);
            $d2     = new DateTime($body['date_fin']);
            $jours  = $d1->diff($d2)->days;
            $stmt = $pdo->prepare("
                INSERT INTO conges (matricule, type_conge, date_debut, date_fin, nb_jours, statut, motif)
                VALUES (?, ?, ?, ?, ?, 'en_attente', ?)
            ");
            $stmt->execute([
                $body['matricule'], $body['type_conge'],
                $body['date_debut'], $body['date_fin'],
                $jours, $body['motif'] ?? ''
            ]);
            respond(201, ['status' => 'success', 'message' => 'Demande de congé créée', 'id' => $pdo->lastInsertId(), 'nb_jours' => $jours]);
            break;

        // ---- PUT -------------------------------------------
        case 'PUT':
            if (empty($_GET['id'])) respond(400, ['error' => 'Paramètre id requis']);
            $body = json_decode(file_get_contents('php://input'), true);
            $allowed = ['statut', 'motif', 'date_debut', 'date_fin'];
            $sets = []; $vals = [];
            foreach ($allowed as $f) {
                if (isset($body[$f])) { $sets[] = "$f = ?"; $vals[] = $body[$f]; }
            }
            if (empty($sets)) respond(400, ['error' => 'Aucun champ valide à modifier']);
            $vals[] = (int)$_GET['id'];
            $pdo->prepare("UPDATE conges SET " . implode(', ', $sets) . " WHERE id = ?")->execute($vals);
            respond(200, ['status' => 'success', 'message' => 'Congé mis à jour', 'id' => (int)$_GET['id']]);
            break;

        // ---- DELETE ----------------------------------------
        case 'DELETE':
            if (empty($_GET['id'])) respond(400, ['error' => 'Paramètre id requis']);
            $pdo->prepare("DELETE FROM conges WHERE id = ?")->execute([(int)$_GET['id']]);
            respond(204, []);
            break;

        default:
            respond(405, ['error' => 'Méthode non autorisée']);
    }
}

// ============================================================
//  SALAIRES
// ============================================================
function handleSalaires(string $method): void {
    global $pdo;

    switch ($method) {
        case 'GET':
            if (!empty($_GET['matricule'])) {
                $stmt = $pdo->prepare("SELECT * FROM salaires WHERE matricule = ? ORDER BY mois DESC");
                $stmt->execute([$_GET['matricule']]);
                respond(200, ['status' => 'success', 'data' => $stmt->fetchAll()]);
            }
            if (!empty($_GET['mois'])) {
                $stmt = $pdo->prepare("SELECT * FROM salaires WHERE mois = ?");
                $stmt->execute([$_GET['mois']]);
                respond(200, ['status' => 'success', 'data' => $stmt->fetchAll()]);
            }
            $stmt = $pdo->query("SELECT * FROM salaires ORDER BY mois DESC, matricule");
            respond(200, ['status' => 'success', 'data' => $stmt->fetchAll()]);
            break;

        case 'POST':
            $body = json_decode(file_get_contents('php://input'), true);
            $required = ['matricule', 'mois', 'salaire_base'];
            foreach ($required as $f) {
                if (empty($body[$f])) respond(400, ['error' => "Champ requis : $f"]);
            }
            $net = ($body['salaire_base'] + ($body['indemnites'] ?? 0)) - ($body['retenues'] ?? 0);
            $stmt = $pdo->prepare("
                INSERT INTO salaires (matricule, mois, salaire_base, indemnites, retenues, salaire_net, date_paiement)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $body['matricule'], $body['mois'], $body['salaire_base'],
                $body['indemnites'] ?? 0, $body['retenues'] ?? 0, $net,
                $body['date_paiement'] ?? date('Y-m-d')
            ]);
            respond(201, ['status' => 'success', 'message' => 'Fiche de paie créée', 'id' => $pdo->lastInsertId(), 'salaire_net' => $net]);
            break;

        default:
            respond(405, ['error' => 'Méthode non autorisée']);
    }
}

// ============================================================
//  Helper
// ============================================================
function respond(int $code, array $data): never {
    http_response_code($code);
    if ($code !== 204) echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}
