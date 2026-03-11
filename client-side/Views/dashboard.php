<?php
// Inclure la connexion à la base de données
require_once dirname(__FILE__) . '/../database/db.php';

// Récupérer le total des factures impayées
$queryUnpaid = "SELECT SUM(totalttc) as totalUnpaid FROM billing WHERE etat = 'impayée' AND id = 762 ";
$stmtUnpaid = $pdo->prepare($queryUnpaid);
$stmtUnpaid->execute();
$resultUnpaid = $stmtUnpaid->fetch(PDO::FETCH_ASSOC);
$totalUnpaid = isset($resultUnpaid['totalUnpaid']) ? $resultUnpaid['totalUnpaid'] : 0;

// Récupérer le total des paiements effectués
$queryPaid = "SELECT SUM(totalttc) as totalPaid FROM billing WHERE etat = 'payée' AND id=762";
$stmtPaid = $pdo->prepare($queryPaid);
$stmtPaid->execute();
$resultPaid = $stmtPaid->fetch(PDO::FETCH_ASSOC);
$totalPaid = isset($resultPaid['totalPaid']) ? $resultPaid['totalPaid'] : 0;

// Récupérer le nombre de factures en attente (impayées)
$queryPending = "SELECT COUNT(nfacture) as pendingInvoices FROM billing WHERE st = 'D'";
$stmtPending = $pdo->prepare($queryPending);
$stmtPending->execute();
$resultPending = $stmtPending->fetch(PDO::FETCH_ASSOC);
$pendingInvoices = isset($resultPending['pendingInvoices']) ? $resultPending['pendingInvoices'] : 0;

// Récupérer les 5 derniers paiements
$queryRecentPayments = "SELECT date, totalttc FROM billing WHERE st = 'E' ORDER BY date DESC LIMIT 5";
$stmtRecentPayments = $pdo->prepare($queryRecentPayments);
$stmtRecentPayments->execute();
$recentPayments = $stmtRecentPayments->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques</title>
    <!-- Lien Bootstrap & Icônes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container my-4">
        <div class="row mb-4">
            <!-- Carte : Total non payé -->
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <span class="card-subtitle">Total non payé</span>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title text-danger">
                                <?php echo number_format($totalUnpaid, 0, ',', ' '); ?> KMF
                            </h3>
                            <i class="bi bi-cash-coin text-danger fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte : Total payé -->
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <span class="card-subtitle">Total payé</span>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title text-success">
                                <?php echo number_format($totalPaid, 0, ',', ' '); ?> KMF
                            </h3>
                            <i class="bi bi-cash-coin text-success fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte : Factures en attente -->
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <span class="card-subtitle">Factures en attente</span>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                <?php echo $pendingInvoices; ?>
                            </h3>
                            <i class="bi bi-hourglass-split text-warning fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Lien JavaScript Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>