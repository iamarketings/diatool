<?php
require 'session.php';
require 'fonction.php';

// Vérification de la présence de l'ID client
if (!isset($_POST['client_id']) || empty($_POST['client_id'])) {
    header("Location: index.php");
    exit;
}

$client_id = $_POST['client_id'];

// Fonctions de vérification et mise à jour
function verifierEtCorrigerCalculs($total_net, $montant_paye, $report_actuel) {
    $calculs = array(
        'report_calcule' => 0,
        'avoir_calcule' => 0,
        'reste_calcule' => 0,
        'needs_update' => false
    );
    
    // Calcul théorique
    $difference = floatval($montant_paye) - floatval($total_net);
    
    if ($difference > 0) {
        // Si le montant payé est supérieur au total net (trop-perçu)
        $calculs['avoir_calcule'] = $difference;
        $calculs['reste_calcule'] = 0;
        $calculs['report_calcule'] = -$difference; // Report négatif pour l'avoir
    } else {
        // Si le montant payé est inférieur au total net (reste à payer)
        $calculs['avoir_calcule'] = 0;
        $calculs['reste_calcule'] = abs($difference);
        $calculs['report_calcule'] = abs($difference);
    }

    // Vérifier si une mise à jour est nécessaire
    if (abs($calculs['report_calcule'] - $report_actuel) > 0.01) {
        $calculs['needs_update'] = true;
    }
    
    return $calculs;
}

function updatePaiement($idp, $report_calcule, $linki, $tbl_paiement) {
    $sql = "UPDATE $tbl_paiement SET report = ? WHERE idp = ?";
    $stmt = mysqli_prepare($linki, $sql);
    mysqli_stmt_bind_param($stmt, "di", $report_calcule, $idp);
    return mysqli_stmt_execute($stmt);
}

function logCorrection($idp, $old_value, $new_value, $linki) {
    $sql = "INSERT INTO corrections_log (idp, old_value, new_value, correction_date, user_id) VALUES (?, ?, ?, NOW(), ?)";
    $stmt = mysqli_prepare($linki, $sql);
    mysqli_stmt_bind_param($stmt, "iddi", $idp, $old_value, $new_value, $_SESSION['user_id']);
    return mysqli_stmt_execute($stmt);
}

// Récupération et traitement des paiements
$query = "SELECT idp, montant, paiement, report FROM $tbl_paiement WHERE id = ? AND st = 'E'";
$stmt = mysqli_prepare($linki, $query);
mysqli_stmt_bind_param($stmt, "s", $client_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$corrections = array();
$erreurs = array();

// Traitement de chaque paiement
while ($row = mysqli_fetch_array($result)) {
    $calc = verifierEtCorrigerCalculs($row['montant'], $row['paiement'], $row['report']);
    
    if ($calc['needs_update']) {
        if (updatePaiement($row['idp'], $calc['report_calcule'], $linki, $tbl_paiement)) {
            logCorrection($row['idp'], $row['report'], $calc['report_calcule'], $linki);
            $corrections[] = "Correction effectuée pour le reçu n°" . $row['idp'];
        } else {
            $erreurs[] = "Erreur lors de la mise à jour du reçu n°" . $row['idp'];
        }
    }
}

// Stockage des messages dans la session pour affichage après redirection
$_SESSION['corrections_messages'] = $corrections;
$_SESSION['erreurs_messages'] = $erreurs;

// Redirection vers la page du client avec les résultats
header("Location: co_facture_user.php?id=" . $client_id);
exit;
?>