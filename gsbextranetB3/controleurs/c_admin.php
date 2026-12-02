<?php

if (!estAdmin()) {
    http_response_code(403);
    header('Location: index.php?uc=produits');
    exit();
}

$erreur = '';

if (isset($_GET['action']) && $_GET['action'] === 'maintenance') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !verifierJetonCsrf(isset($_POST['jetonCsrf']) ? $_POST['jetonCsrf'] : null)
    ) {
        http_response_code(400);
        $erreur = "Le formulaire a expiré. Rechargez la page puis réessayez.";
    } else {
        $actif = isset($_POST['maintenance']) && $_POST['maintenance'] === '1';
        $pdo->changerMaintenance($actif);
        $_SESSION['message'] = $actif
            ? "Le site est maintenant en maintenance."
            : "Le site est de nouveau accessible.";
        header('Location: index.php?uc=admin');
        exit();
    }
}

$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
unset($_SESSION['message']);
$dateDebut = '';
$dateFin = '';
$compteFiltre = '';
$actionFiltre = '';
$filtresValides = true;

if (isset($_GET['dateDebut']) && !is_string($_GET['dateDebut'])) {
    $filtresValides = false;
} else {
    $dateDebut = isset($_GET['dateDebut']) ? trim($_GET['dateDebut']) : '';
}
if (isset($_GET['dateFin']) && !is_string($_GET['dateFin'])) {
    $filtresValides = false;
} else {
    $dateFin = isset($_GET['dateFin']) ? trim($_GET['dateFin']) : '';
}
if (isset($_GET['compte']) && !is_string($_GET['compte'])) {
    $filtresValides = false;
} else {
    $compteFiltre = isset($_GET['compte']) ? trim($_GET['compte']) : '';
}
if (isset($_GET['operation']) && !is_string($_GET['operation'])) {
    $filtresValides = false;
} else {
    $actionFiltre = isset($_GET['operation']) ? trim($_GET['operation']) : '';
}

if (($dateDebut !== '' && !estDateIsoValide($dateDebut))
    || ($dateFin !== '' && !estDateIsoValide($dateFin))
    || ($dateDebut !== '' && $dateFin !== '' && $dateDebut > $dateFin)
    || strlen($compteFiltre) > 50
    || ($actionFiltre !== '' && !in_array($actionFiltre, array('creation', 'modification', 'suppression'), true))
) {
    $filtresValides = false;
}

if (!$filtresValides) {
    $erreur = "Un ou plusieurs filtres ne sont pas valides.";
}
$statistiques = $filtresValides
    ? $pdo->donneStatistiquesProduits($dateDebut === '' ? null : $dateDebut, $dateFin === '' ? null : $dateFin)
    : null;
$operations = $filtresValides
    ? $pdo->donneOperationsProduits(array(
        'compte' => $compteFiltre,
        'action' => $actionFiltre,
        'dateDebut' => $dateDebut,
        'dateFin' => $dateFin
    ))
    : array();
$maintenance = $pdo->estEnMaintenance();

include 'vues/v_admin.php';
