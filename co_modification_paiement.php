<?php
require 'session.php';
require 'fonction.php';

// Vérifier les privilèges de l'utilisateur
if (!isset($_SESSION['privileges']) || $_SESSION['privileges'] <= 6) {
    header("Location: index.php");
    exit;
}

// Sécurisation des entrées
$idp_hash = isset($_REQUEST['idp']) ? $_REQUEST['idp'] : null;
if (empty($idp_hash)) {
    die('ID paiement manquant');
}

// Extraction de l'ID réel (suppression du md5(microtime()) du début)
$idp = preg_replace('/^[a-f0-9]{32}/', '', $idp_hash);

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et vérification des données du formulaire
    $montant = isset($_POST['montant']) ? floatval($_POST['montant']) : 0;
    $paiement = isset($_POST['paiement']) ? floatval($_POST['paiement']) : 0;
    $date_paiement = isset($_POST['date_paiement']) ? $_POST['date_paiement'] : date('Y-m-d');
    
    // Calcul du reste à payer
    $difference = $montant - $paiement;
    $report = $difference > 0 ? $difference : 0;
    $avoir = $difference < 0 ? abs($difference) : 0;
    
    // Mise à jour dans la base de données
    $sql_update = "UPDATE $tbl_paiement SET 
                  montant = ?, 
                  paiement = ?, 
                  report = ?, 
                  date = ? 
                  WHERE idp = ? AND st = 'E'";
    
    $stmt_update = mysqli_prepare($linki, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "dddss", $montant, $paiement, $report, $date_paiement, $idp);
    
    if (mysqli_stmt_execute($stmt_update)) {
        // Redirection vers la page du client avec un message de succès
        $sql_get_client = "SELECT id FROM $tbl_paiement WHERE idp = ?";
        $stmt_client = mysqli_prepare($linki, $sql_get_client);
        mysqli_stmt_bind_param($stmt_client, "s", $idp);
        mysqli_stmt_execute($stmt_client);
        $result_client = mysqli_stmt_get_result($stmt_client);
        $client_data = mysqli_fetch_assoc($result_client);
        
        if ($client_data) {
            $_SESSION['success_message'] = "Le paiement a été modifié avec succès.";
            header("Location: co_facture_user.php?id=" . $client_data['id']);
            exit;
        } else {
            echo "Paiement mis à jour mais impossible de rediriger vers la fiche client.";
        }
    } else {
        echo "Erreur lors de la mise à jour du paiement: " . mysqli_error($linki);
    }
}

// Récupération des informations du paiement
$sql_paiement = "SELECT * FROM $tbl_paiement WHERE idp = ? AND st = 'E'";
$stmt_paiement = mysqli_prepare($linki, $sql_paiement);
mysqli_stmt_bind_param($stmt_paiement, "s", $idp);
mysqli_stmt_execute($stmt_paiement);
$result_paiement = mysqli_stmt_get_result($stmt_paiement);
$paiement_data = mysqli_fetch_assoc($result_paiement);

// Vérifier si le paiement existe
if (!$paiement_data) {
    die('Paiement non trouvé');
}

// Récupérer les informations du client
$sql_client = "SELECT * FROM $tbl_contact WHERE id = ?";
$stmt_client = mysqli_prepare($linki, $sql_client);
mysqli_stmt_bind_param($stmt_client, "s", $paiement_data['id']);
mysqli_stmt_execute($stmt_client);
$result_client = mysqli_stmt_get_result($stmt_client);
$client_data = mysqli_fetch_assoc($result_client);

// Calculs pour l'affichage
$montant = floatval($paiement_data['montant']);
$montant_paye = floatval($paiement_data['paiement']);
$report_actuel = floatval($paiement_data['report']);
$avoir = $montant_paye > $montant ? $montant_paye - $montant : 0;
$reste = $montant_paye < $montant ? $montant - $montant_paye : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modification du Paiement</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome pour les icônes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .card {
            margin-bottom: 2rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .client-info {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        .text-avoir {
            color: #198754;
            font-weight: bold;
        }
        .text-reste {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">
<?php require 'bienvenue.php'; ?>

<div class="container py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Modification du Paiement n° <?php echo htmlspecialchars($paiement_data['idp']); ?></h5>
        </div>
        <div class="card-body">
            <!-- Information client -->
            <div class="client-info">
                <h6>Information du client</h6>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>ID Client:</strong> <?php echo htmlspecialchars($client_data['id']); ?></p>
                        <p><strong>Nom:</strong> <?php echo htmlspecialchars($client_data['nomprenom']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>N° Facture:</strong> <?php echo htmlspecialchars($paiement_data['nfacture']); ?></p>
                        <p><strong>Date d'origine:</strong> <?php echo htmlspecialchars($paiement_data['date']); ?></p>
                    </div>
                </div>
            </div>

            <!-- Formulaire de modification -->
            <form method="POST" action="">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="montant" class="form-label">Montant total (Total net)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" class="form-control" id="montant" name="montant" value="<?php echo $montant; ?>" required>
                            <span class="input-group-text">DH</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="paiement" class="form-label">Montant payé</label>
                        <div class="input-group">
                            <input type="number" step="0.01" class="form-control" id="paiement" name="paiement" value="<?php echo $montant_paye; ?>" required>
                            <span class="input-group-text">DH</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="date_paiement" class="form-label">Date de paiement</label>
                        <input type="date" class="form-control" id="date_paiement" name="date_paiement" value="<?php echo htmlspecialchars($paiement_data['date']); ?>" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Avoir actuel</label>
                        <div class="input-group">
                            <input type="text" class="form-control <?php echo $avoir > 0 ? 'text-avoir' : ''; ?>" value="<?php echo number_format($avoir, 2, '.', ','); ?>" readonly>
                            <span class="input-group-text">DH</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Reste à payer actuel</label>
                        <div class="input-group">
                            <input type="text" class="form-control <?php echo $reste > 0 ? 'text-reste' : ''; ?>" value="<?php echo number_format($reste, 2, '.', ','); ?>" readonly>
                            <span class="input-group-text">DH</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Report actuel</label>
                        <div class="input-group">
                            <input type="text" class="form-control" value="<?php echo number_format($report_actuel, 2, '.', ','); ?>" readonly>
                            <span class="input-group-text">DH</span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Les valeurs d'avoir, reste à payer et report seront recalculées automatiquement lors de l'enregistrement.
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="co_facture_user.php?id=<?php echo htmlspecialchars($paiement_data['id']); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script>
    // Script pour calculer en temps réel l'avoir et le reste à payer
    document.addEventListener('DOMContentLoaded', function() {
        const montantInput = document.getElementById('montant');
        const paiementInput = document.getElementById('paiement');
        
        function updateCalculs() {
            const montant = parseFloat(montantInput.value) || 0;
            const paiement = parseFloat(paiementInput.value) || 0;
            const difference = paiement - montant;
            
            // Mettre à jour l'avoir (si trop payé)
            const avoirField = document.querySelector('.col-md-4:nth-child(1) input[readonly]');
            const avoirValue = difference > 0 ? difference : 0;
            avoirField.value = avoirValue.toFixed(2);
            avoirField.classList.toggle('text-avoir', avoirValue > 0);
            
            // Mettre à jour le reste à payer (si pas assez payé)
            const resteField = document.querySelector('.col-md-4:nth-child(2) input[readonly]');
            const resteValue = difference < 0 ? Math.abs(difference) : 0;
            resteField.value = resteValue.toFixed(2);
            resteField.classList.toggle('text-reste', resteValue > 0);
            
            // Mettre à jour le report
            const reportField = document.querySelector('.col-md-4:nth-child(3) input[readonly]');
            const reportValue = difference < 0 ? Math.abs(difference) : 0;
            reportField.value = reportValue.toFixed(2);
        }
        
        montantInput.addEventListener('input', updateCalculs);
        paiementInput.addEventListener('input', updateCalculs);
    });
</script>
</body>
<footer><?php include_once('pied.php'); ?></footer>
</html>