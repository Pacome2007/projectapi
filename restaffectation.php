<?php
// ============================================================
//  REST API 2 — Affectations & Postes
//  Base URL : http://localhost/projetapi/api/restaffectation.php
// ============================================================
//
//  ENDPOINTS :
//   GET    /restaffectation?resource=affectations                 → toutes les affectations
//   GET    /restaffectation?resource=affectations&id=1            → une affectation
//   GET    /restaffectation?resource=affectations&matricule=XXX   → affectations d'un fonctionnaire
//   POST   /restaffectation?resource=affectations                 → créer une affectation
//   PUT    /restaffectation?resource=affectations&id=1            → modifier
//   DELETE /restaffectation?resource=affectations&id=1            → supprimer
//
//   GET    /restaffectation?resource=postes                       → tous les postes
//   GET    /restaffectation?resource=postes&disponible=1          → postes disponibles
//   POST   /restaffectation?resource=postes                       → créer un poste
//
//   GET    /restaffectation?resource=ministeres                   → liste des ministères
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
        'mysql:host=localhost;dbname=db_affectations;charset=utf8mb4',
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
    case 'affectations': handleAffectations($method); break;
    case 'postes':       handlePostes($method);       break;
    case 'ministeres':   handleMinisteres($method);   break;
    default:
        respond(200, [
            'service'   => 'REST API 2 — Affectations & Postes',
            'version'   => '1.0',
            'endpoints' => [
                'GET  /restaffectation?resource=affectations',
                'GET  /restaffectation?resource=affectations&id=1',
                'GET  /restaffectation?resource=affectations&matricule=FCT-2015-00101',
                'POST /restaffectation?resource=affectations  (body JSON)',
                'PUT  /restaffectation?resource=affectations&id=1  (body JSON)',
                'DELETE /restaffectation?resource=affectations&id=1',
                'GET  /restaffectation?resource=postes',
                'GET  /restaffectation?resource=postes&disponible=1',
                'POST /restaffectation?resource=postes  (body JSON)',
                'GET  /restaffectation?resource=ministeres',
            ]
        ]);
}

// ============================================================
//  AFFECTATIONS
// ============================================================
function handleAffectations(string $method): void {
    global $pdo;

    $joinSQL = "
        SELECT a.*, p.titre AS poste_titre, p.niveau AS poste_niveau,
               m.nom AS ministere_nom, m.code AS ministere_code
        FROM affectations a
        LEFT JOIN postes p ON a.poste_id = p.id
        LEFT JOIN ministeres m ON a.ministere_id = m.id
    ";

    switch ($method) {
        // ---- GET -------------------------------------------
        case 'GET':
            if (!empty($_GET['id'])) {
                $stmt = $pdo->prepare($joinSQL . " WHERE a.id = ?");
                $stmt->execute([(int)$_GET['id']]);
                $row = $stmt->fetch();
                if (!$row) respond(404, ['error' => 'Affectation introuvable', 'id' => $_GET['id']]);
                respond(200, ['status' => 'success', 'data' => $row]);
            }
            if (!empty($_GET['matricule'])) {
                $stmt = $pdo->prepare($joinSQL . " WHERE a.matricule = ? ORDER BY a.date_debut DESC");
                $stmt->execute([$_GET['matricule']]);
                $rows = $stmt->fetchAll();
                respond(200, ['status' => 'success', 'matricule' => $_GET['matricule'], 'count' => count($rows), 'data' => $rows]);
            }
            $statut = $_GET['statut'] ?? 'actif';
            $stmt = $pdo->prepare($joinSQL . " WHERE a.statut = ? ORDER BY a.date_debut DESC");
            $stmt->execute([$statut]);
            $rows = $stmt->fetchAll();
            respond(200, ['status' => 'success', 'count' => count($rows), 'data' => $rows]);
            break;

        // ---- POST ------------------------------------------
        case 'POST':
            $body = json_decode(file_get_contents('php://input'), true);
            $required = ['matricule', 'poste_id', 'ministere_id', 'date_debut', 'type_affectation'];
            foreach ($required as $f) {
                if (empty($body[$f])) respond(400, ['error' => "Champ requis manquant : $f"]);
            }
            // Archiver l'affectation précédente si mutation
            if ($body['type_affectation'] === 'mutation') {
                $pdo->prepare("UPDATE affectations SET statut = 'archive', date_fin = CURDATE() WHERE matricule = ? AND statut = 'actif'")
                    ->execute([$body['matricule']]);
            }
            // Marquer le poste comme occupé
            $pdo->prepare("UPDATE postes SET disponible = 0 WHERE id = ?")->execute([$body['poste_id']]);

            $stmt = $pdo->prepare("
                INSERT INTO affectations (matricule, poste_id, ministere_id, date_debut, type_affectation, statut)
                VALUES (?, ?, ?, ?, ?, 'actif')
            ");
            $stmt->execute([
                $body['matricule'], $body['poste_id'],
                $body['ministere_id'], $body['date_debut'],
                $body['type_affectation']
            ]);
            respond(201, [
                'status'  => 'success',
                'message' => 'Affectation créée avec succès',
                'id'      => $pdo->lastInsertId()
            ]);
            break;

        // ---- PUT -------------------------------------------
        case 'PUT':
            if (empty($_GET['id'])) respond(400, ['error' => 'Paramètre id requis']);
            $body = json_decode(file_get_contents('php://input'), true);
            $allowed = ['poste_id', 'ministere_id', 'date_debut', 'date_fin', 'statut', 'type_affectation'];
            $sets = []; $vals = [];
            foreach ($allowed as $f) {
                if (isset($body[$f])) { $sets[] = "$f = ?"; $vals[] = $body[$f]; }
            }
            if (empty($sets)) respond(400, ['error' => 'Aucun champ valide à modifier']);
            $vals[] = (int)$_GET['id'];
            $pdo->prepare("UPDATE affectations SET " . implode(', ', $sets) . " WHERE id = ?")->execute($vals);
            respond(200, ['status' => 'success', 'message' => 'Affectation mise à jour', 'id' => (int)$_GET['id']]);
            break;

        // ---- DELETE ----------------------------------------
        case 'DELETE':
            if (empty($_GET['id'])) respond(400, ['error' => 'Paramètre id requis']);
            // Libérer le poste
            $stmt = $pdo->prepare("SELECT poste_id FROM affectations WHERE id = ?");
            $stmt->execute([(int)$_GET['id']]);
            $aff = $stmt->fetch();
            if ($aff) {
                $pdo->prepare("UPDATE postes SET disponible = 1 WHERE id = ?")->execute([$aff['poste_id']]);
            }
            $pdo->prepare("DELETE FROM affectations WHERE id = ?")->execute([(int)$_GET['id']]);
            respond(204, []);
            break;

        default:
            respond(405, ['error' => 'Méthode non autorisée']);
    }
}

// ============================================================
//  POSTES
// ============================================================
function handlePostes(string $method): void {
    global $pdo;

    switch ($method) {
        case 'GET':
            $sql = "SELECT p.*, m.nom AS ministere_nom FROM postes p LEFT JOIN ministeres m ON p.ministere_id = m.id";
            if (isset($_GET['disponible'])) {
                $stmt = $pdo->prepare($sql . " WHERE p.disponible = ?");
                $stmt->execute([(int)$_GET['disponible']]);
            } elseif (!empty($_GET['id'])) {
                $stmt = $pdo->prepare($sql . " WHERE p.id = ?");
                $stmt->execute([(int)$_GET['id']]);
                $row = $stmt->fetch();
                if (!$row) respond(404, ['error' => 'Poste introuvable']);
                respond(200, ['status' => 'success', 'data' => $row]);
            } else {
                $stmt = $pdo->query($sql . " ORDER BY p.niveau, p.titre");
            }
            respond(200, ['status' => 'success', 'data' => $stmt->fetchAll()]);
            break;

        case 'POST':
            $body = json_decode(file_get_contents('php://input'), true);
            if (empty($body['titre']) || empty($body['ministere_id'])) {
                respond(400, ['error' => 'titre et ministere_id sont requis']);
            }
            $stmt = $pdo->prepare("INSERT INTO postes (titre, niveau, ministere_id, disponible) VALUES (?, ?, ?, 1)");
            $stmt->execute([$body['titre'], $body['niveau'] ?? 'bureau', $body['ministere_id']]);
            respond(201, ['status' => 'success', 'message' => 'Poste créé', 'id' => $pdo->lastInsertId()]);
            break;

        default:
            respond(405, ['error' => 'Méthode non autorisée']);
    }
}

// ============================================================
//  MINISTERES
// ============================================================
function handleMinisteres(string $method): void {
    global $pdo;
    if ($method !== 'GET') respond(405, ['error' => 'Méthode non autorisée']);
    $stmt = $pdo->query("SELECT * FROM ministeres ORDER BY nom");
    respond(200, ['status' => 'success', 'data' => $stmt->fetchAll()]);
}

// ============================================================
//  Helper
// ============================================================
function respond(int $code, array $data): never {
    http_response_code($code);
    if ($code !== 204) echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}
