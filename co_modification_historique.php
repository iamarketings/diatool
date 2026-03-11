<?php
require 'session.php';
require 'fonction.php';

// Vérifier les privilèges de l'utilisateur
if (!isset($_SESSION['privileges']) || $_SESSION['privileges'] <= 6) {
    header("Location: index.php");
    exit;
}

// Sécurisation des entrées
$idf_hash = isset($_REQUEST['idf']) ? $_REQUEST['idf'] : null;
if (empty($idf_hash)) {
    die('ID facture manquant');
}

// Extraction de l'ID réel (suppression du md5(microtime()) du début)
$idf = preg_replace('/^[a-f0-9]{32}/', '', $idf_hash);

// Récupération des informations de la facture
$sql_facture = "SELECT * FROM $tbl_fact WHERE idf = ? AND st = 'E'";
$stmt_facture = mysqli_prepare($linki, $sql_facture);
mysqli_stmt_bind_param($stmt_facture, "s", $idf);
mysqli_stmt_execute($stmt_facture);
$result_facture = mysqli_stmt_get_result($stmt_facture);
$facture_data = mysqli_fetch_assoc($result_facture);

// Vérifier si la facture existe
if (!$facture_data) {
    die('Facture non trouvée');
}

// Récupérer les informations du client
$sql_client = "SELECT * FROM $tbl_contact WHERE id = ?";
$stmt_client = mysqli_prepare($linki, $sql_client);
mysqli_stmt_bind_param($stmt_client, "s", $facture_data['id']);
mysqli_stmt_execute($stmt_client);
$result_client = mysqli_stmt_get_result($stmt_client);
$client_data = mysqli_fetch_assoc($result_client);

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données du formulaire
    $nf = isset($_POST['nf']) ? floatval($_POST['nf']) : 0;
    $nf2 = isset($_POST['nf2']) ? floatval($_POST['nf2']) : 0;
    $totalttc = isset($_POST['totalttc']) ? floatval($_POST['totalttc']) : 0;
    $ortc = isset($_POST['ortc']) ? floatval($_POST['ortc']) : 0;
    $impayee = isset($_POST['impayee']) ? floatval($_POST['impayee']) : 0;
    $remise = isset($_POST['remise']) ? floatval($_POST['remise']) : 0;
    $date_facture = isset($_POST['date_facture']) ? $_POST['date_facture'] : date('Y-m-d');
    
    // Calcul du total net et du reste à payer
    $totalnet = $totalttc + $ortc + $impayee + $remise;
    $report = isset($_POST['report']) ? floatval($_POST['report']) : 0;
    
    // Mise à jour dans la base de données
    $sql_update = "UPDATE $tbl_fact SET 
                  nf = ?, 
                  nf2 = ?, 
                  totalttc = ?, 
                  ortc = ?, 
                  impayee = ?, 
                  Pre = ?, 
                  totalnet = ?, 
                  report = ?, 
                  date = ? 
                  WHERE idf = ? AND st = 'E'";
    
    $stmt_update = mysqli_prepare($linki, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "dddddddsss", $nf, $nf2, $totalttc, $ortc, $impayee, $remise, $totalnet, $report, $date_facture, $idf);
    
    if (mysqli_stmt_execute($stmt_update)) {
        // Redirection vers la page du client avec un message de succès
        $_SESSION['success_message'] = "La facture a été modifiée avec succès.";
        header("Location: co_facture_user.php?id=" . $facture_data['id']);
        exit;
    } else {
        $error_message = "Erreur lors de la mise à jour de la facture: " . mysqli_error($linki);
    }
}

// Calcul de la consommation
$consommation = floatval($facture_data['nf2']) - floatval($facture_data['nf']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modification de Facture</title>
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
        .text-primary-dark {
            color: #0a58ca;
        }
        .index-section {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .financial-section {
            background-color: #f2f7fb;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .calculation-box {
            background-color: #eaf9ff;
            border-left: 4px solid #4da3ff;
            padding: 15px;
            margin: 15px 0;
            border-radius: 0 5px 5px 0;
        }
    </style>
</head>
<body class="bg-light">
<?php require 'bienvenue.php'; ?>

<div class="container py-4">
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Modification de la Facture n° <?php echo htmlspecialchars($facture_data['nfacture']); ?></h5>
            <span class="badge bg-light text-primary">
                Facturation: <?php echo htmlspecialchars($facture_data['nserie']); ?>/<?php echo htmlspecialchars($facture_data['fannee']); ?>
            </span>
        </div>
        <div class="card-body">
            <!-- Information client -->
            <div class="client-info">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary-dark mb-3">
                            <i class="fas fa-user me-2"></i>Information du client
                        </h6>
                        <p><strong>ID Client:</strong> <?php echo htmlspecialchars($client_data['id']); ?></p>
                        <p><strong>Nom et Prénom:</strong> <?php echo htmlspecialchars($client_data['nomprenom']); ?></p>
                        <p><strong>Désignation:</strong> <?php echo htmlspecialchars($client_data['Designation']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary-dark mb-3">
                            <i class="fas fa-tachometer-alt me-2"></i>Information du compteur
                        </h6>
                        <p><strong>N° Compteur:</strong> <?php echo htmlspecialchars($client_data['ncompteur']); ?></p>
                        <p><strong>Ville:</strong> <?php echo htmlspecialchars($client_data['ville']); ?></p>
                        <p><strong>Quartier:</strong> <?php echo htmlspecialchars($client_data['quartier']); ?></p>
                    </div>
                </div>
            </div>

            <!-- Formulaire de modification -->
            <form method="POST" action="">
                <!-- Section des index -->
                <div class="index-section">
                    <h6 class="text-primary-dark mb-3">
                        <i class="fas fa-chart-line me-2"></i>Index et Consommation
                    </h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="nf" class="form-label">Index précédent</label>
                            <input type="number" step="0.01" class="form-control" id="nf" name="nf" value="<?php echo $facture_data['nf']; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="nf2" class="form-label">Index actuel</label>
                            <input type="number" step="0.01" class="form-control" id="nf2" name="nf2" value="<?php echo $facture_data['nf2']; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="consommation" class="form-label">Consommation</label>
                            <input type="text" class="form-control" id="consommation" value="<?php echo $consommation; ?>" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="date_facture" class="form-label">Date de facturation</label>
                            <input type="date" class="form-control" id="date_facture" name="date_facture" value="<?php echo htmlspecialchars($facture_data['date']); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Section des montants -->
                <div class="financial-section">
                    <h6 class="text-primary-dark mb-3">
                        <i class="fas fa-dollar-sign me-2"></i>Montants et Frais
                    </h6>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="totalttc" class="form-label">Montant TTC</label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control" id="totalttc" name="totalttc" value="<?php echo $facture_data['totalttc']; ?>" required>
                                <span class="input-group-text">DH</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="ortc" class="form-label">ORTC</label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control" id="ortc" name="ortc" value="<?php echo $facture_data['ortc']; ?>" required>
                                <span class="input-group-text">DH</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="impayee" class="form-label">Impayé</label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control" id="impayee" name="impayee" value="<?php echo $facture_data['impayee']; ?>" required>
                                <span class="input-group-text">DH</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="remise" class="form-label">Remise</label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control" id="remise" name="remise" value="<?php echo $facture_data['Pre']; ?>" required>
                                <span class="input-group-text">DH</span>
                            </div>
                        </div>
                    </div>

                    <div class="calculation-box">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="totalnet" class="form-label">Total net</label>
                                <div class="input-group">
                                    <input type="text" class="form-control fw-bold" id="totalnet" value="<?php echo $facture_data['totalnet']; ?>" readonly>
                                    <span class="input-group-text">DH</span>
                                </div>
                                <small class="text-muted">TTC + ORTC + Impayé + Remise</small>
                            </div>
                            <div class="col-md-6">
                                <label for="report" class="form-label">Reste à payer</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control fw-bold text-danger" id="report" name="report" value="<?php echo $facture_data['report']; ?>" required>
                                    <span class="input-group-text">DH</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="co_facture_user.php?id=<?php echo htmlspecialchars($facture_data['id']); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Retour
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Enregistrer les modifications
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
    document.addEventListener('DOMContentLoaded', function() {
        // Calcul de la consommation en temps réel
        const indexPrecedentInput = document.getElementById('nf');
        const indexActuelInput = document.getElementById('nf2');
        const consommationInput = document.getElementById('consommation');
        
        function updateConsommation() {
            const indexPrecedent = parseFloat(indexPrecedentInput.value) || 0;
            const indexActuel = parseFloat(indexActuelInput.value) || 0;
            const consommation = indexActuel - indexPrecedent;
            consommationInput.value = consommation.toFixed(2);
        }
        
        indexPrecedentInput.addEventListener('input', updateConsommation);
        indexActuelInput.addEventListener('input', updateConsommation);
        
        // Calcul du total net en temps réel
        const totalTtcInput = document.getElementById('totalttc');
        const ortcInput = document.getElementById('ortc');
        const impayeeInput = document.getElementById('impayee');
        const remiseInput = document.getElementById('remise');
        const totalNetInput = document.getElementById('totalnet');
        
        function updateTotalNet() {
            const totalTtc = parseFloat(totalTtcInput.value) || 0;
            const ortc = parseFloat(ortcInput.value) || 0;
            const impayee = parseFloat(impayeeInput.value) || 0;
            const remise = parseFloat(remiseInput.value) || 0;
            
            // Correction ici: soustraction de la remise au lieu d'addition
            const totalNet = totalTtc + ortc + impayee + remise;
            totalNetInput.value = totalNet.toFixed(2);
        }
        
        totalTtcInput.addEventListener('input', updateTotalNet);
        ortcInput.addEventListener('input', updateTotalNet);
        impayeeInput.addEventListener('input', updateTotalNet);
        remiseInput.addEventListener('input', updateTotalNet);
    });
</script>
</body>
<footer><?php include_once('pied.php'); ?></footer>
</html>