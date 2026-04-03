<?php
// ============================================================
//  PROXY SOAP — Pont entre le frontend (JSON) et le SOAP (XML)
//  Le frontend ne peut pas appeler SOAP directement en fetch().
//  Ce proxy reçoit du JSON, appelle le SoapClient, retourne du JSON.
//  URL : http://localhost/projetapi/api/proxy.php?action=xxx
// ============================================================

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// -- Helpers de normalisation --------------------------------
// SoapClient retourne des structures variables selon le nb de résultats :
//   0 résultat  → null
//   1 résultat  → stdClass (objet)
//   2+ résultats→ array de stdClass
// normalizeList() garantit toujours un tableau de tableaux associatifs.
function normalizeItem($item): array {
    if (is_array($item))              return $item;
    if ($item instanceof stdClass)    return (array) $item;
    return [];
}
function normalizeList($result): array {
    if (is_null($result) || $result === false) return [];
    if ($item = normalizeItem($result) and isset($item['matricule'])) {
        return [$item]; // objet unique converti en tableau d'un élément
    }
    if (is_array($result)) {
        return array_values(array_map('normalizeItem', $result));
    }
    return [];
}

// -- Connexion au client SOAP --------------------------------
$wsdl = 'http://localhost/projetapi/api/soap.php?wsdl';

try {
    $client = new SoapClient($wsdl, [
        'trace'      => true,
        'exceptions' => true,
        'cache_wsdl' => WSDL_CACHE_NONE,
    ]);
} catch (SoapFault $e) {
    echo json_encode(['error' => 'Connexion SOAP échouée : ' . $e->getMessage()]);
    exit;
}

$action = $_GET['action'] ?? '';
$body   = json_decode(file_get_contents('php://input'), true) ?? [];

// -- Routage selon l'action ----------------------------------
try {
    switch ($action) {

        // GET tous les fonctionnaires
        case 'getAll':
            $result = $client->getFonctionnaires();
            // server.php retourne maintenant une string JSON — on décode
            $raw  = is_string($result) ? $result : json_encode($result);
            $data = json_decode($raw, true) ?? [];
            if (!isset($data[0])) $data = $data ? [$data] : [];
            echo json_encode([
                'status' => 'success',
                'count'  => count($data),
                'data'   => $data
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            break;

        case 'getOne':
            $matricule = $_GET['matricule'] ?? ($body['matricule'] ?? '');
            if (!$matricule) { echo json_encode(['error' => 'Matricule requis']); exit; }
            $result = $client->getFonctionnaireByMatricule($matricule);
            $raw    = is_string($result) ? $result : json_encode($result);
            echo json_encode([
                'status' => 'success',
                'data'   => json_decode($raw, true)
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            break;

        case 'create':
            $required = ['matricule','nom','prenom','grade','categorie','date_naissance','date_recrutement'];
            foreach ($required as $f) {
                if (empty($body[$f])) { echo json_encode(['error' => "Champ requis : $f"]); exit; }
            }
            $result = $client->createFonctionnaire(
                $body['matricule'], $body['nom'], $body['prenom'],
                $body['date_naissance'], $body['grade'],
                $body['categorie'], $body['date_recrutement']
            );
            $raw = is_string($result) ? $result : json_encode($result);
            echo $raw;
            break;

        case 'updateGrade':
            $matricule     = $body['matricule']     ?? '';
            $nouveau_grade = $body['nouveau_grade'] ?? '';
            if (!$matricule || !$nouveau_grade) { echo json_encode(['error' => 'matricule et nouveau_grade requis']); exit; }
            $result = $client->updateGrade($matricule, $nouveau_grade);
            $raw = is_string($result) ? $result : json_encode($result);
            echo $raw;
            break;

        case 'desactiver':
            $matricule = $body['matricule'] ?? ($_GET['matricule'] ?? '');
            if (!$matricule) { echo json_encode(['error' => 'Matricule requis']); exit; }
            $result = $client->desactiverFonctionnaire($matricule);
            $raw = is_string($result) ? $result : json_encode($result);
            echo $raw;
            break;

        // Action inconnue — liste les actions disponibles
        default:
            echo json_encode([
                'service' => 'Proxy SOAP — Fonctionnaires',
                'wsdl'    => $wsdl,
                'actions' => [
                    'GET  proxy.php?action=getAll',
                    'GET  proxy.php?action=getOne&matricule=FCT-2015-00101',
                    'POST proxy.php?action=create  (body JSON)',
                    'POST proxy.php?action=updateGrade  (body JSON)',
                    'POST proxy.php?action=desactiver  (body JSON)',
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

} catch (SoapFault $e) {
    http_response_code(500);
    echo json_encode([
        'error'   => 'Erreur SOAP : ' . $e->getMessage(),
        'code'    => $e->faultcode ?? '',
        'detail'  => $e->detail ?? ''
    ], JSON_UNESCAPED_UNICODE);
}
