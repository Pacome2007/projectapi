<?php
// ============================================================
//  SOAP SERVICE — Registre des Fonctionnaires
//  URL : http://localhost/projetapi/api/soap.php?wsdl
//  Tester avec SoapUI ou Postman (raw XML)
// ============================================================

ini_set('display_errors', 1);
error_reporting(E_ALL);

// -- Connexion base de données --------------------------------
$pdo = new PDO(
    'mysql:host=localhost;dbname=db_fonctionnaires;charset=utf8mb4',
    'root', '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

// -- Fonctions exposées par le service SOAP ------------------

/**
 * Retourne tous les fonctionnaires actifs
 */
function getFonctionnaires(): string {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM fonctionnaires WHERE statut = 'actif'");
    return json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
}

/**
 * Retourne un fonctionnaire par matricule
 */
function getFonctionnaireByMatricule(string $matricule): string {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM fonctionnaires WHERE matricule = ?");
    $stmt->execute([$matricule]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$result) {
        return json_encode(['error' => 'Fonctionnaire introuvable', 'matricule' => $matricule]);
    }
    return json_encode($result, JSON_UNESCAPED_UNICODE);
}

/**
 * Crée un nouveau fonctionnaire
 */
function createFonctionnaire(
    string $matricule, string $nom, string $prenom,
    string $date_naissance, string $grade,
    string $categorie, string $date_recrutement
): string {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            INSERT INTO fonctionnaires
              (matricule, nom, prenom, date_naissance, grade, categorie, date_recrutement)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$matricule, $nom, $prenom, $date_naissance, $grade, $categorie, $date_recrutement]);
        return json_encode([
            'success'   => true,
            'message'   => 'Fonctionnaire créé avec succès',
            'id'        => (int)$pdo->lastInsertId(),
            'matricule' => $matricule
        ], JSON_UNESCAPED_UNICODE);
    } catch (PDOException $e) {
        return json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

/**
 * Met à jour le grade d'un fonctionnaire
 */
function updateGrade(string $matricule, string $nouveau_grade): string {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE fonctionnaires SET grade = ? WHERE matricule = ?");
    $stmt->execute([$nouveau_grade, $matricule]);
    if ($stmt->rowCount() === 0) {
        return json_encode(['success' => false, 'error' => 'Fonctionnaire introuvable']);
    }
    return json_encode(['success' => true, 'message' => 'Grade mis à jour', 'matricule' => $matricule, 'grade' => $nouveau_grade], JSON_UNESCAPED_UNICODE);
}

function desactiverFonctionnaire(string $matricule): string {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE fonctionnaires SET statut = 'retraite' WHERE matricule = ?");
    $stmt->execute([$matricule]);
    return json_encode(['success' => true, 'message' => 'Fonctionnaire désactivé', 'matricule' => $matricule], JSON_UNESCAPED_UNICODE);
}

// -- Démarrage du serveur SOAP --------------------------------
// Chemin vers le fichier WSDL statique (dans le même dossier)
$wsdlFile = __DIR__ . '/fonctionnaire.wsdl';

if (isset($_GET['wsdl'])) {
    // Servir le fichier WSDL statique directement
    header('Content-Type: text/xml; charset=utf-8');
    readfile($wsdlFile);
    exit;
}

$server = new SoapServer($wsdlFile);
$server->addFunction('getFonctionnaires');
$server->addFunction('getFonctionnaireByMatricule');
$server->addFunction('createFonctionnaire');
$server->addFunction('updateGrade');
$server->addFunction('desactiverFonctionnaire');
$server->handle();

