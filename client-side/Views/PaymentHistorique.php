<?php
// Connexion à la base de données
require_once '../database/db.php';

// Activer les exceptions PDO pour la gestion des erreurs
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Augmentation de la limite mémoire
ini_set('memory_limit', '256M');

// Récupération de l'ID de l'utilisateur connecté depuis la session
// $user_id = $_SESSION['user_id'];  // (ACTIVER SI LE LOGIN EST PRET)
$user_id = 762;

try {
    // Récupération des factures de l'utilisateur connecté avec limitation
    $query = "SELECT * FROM billing WHERE id = :user_id LIMIT 500";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $factures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Initialisation des totaux
    $total_paye = 0;
    $total_non_paye = 0;
    $en_attente = 0;

    // Groupement des factures par statut
    $factures_par_statut = [
        'non_paye' => [],
        'paye' => [],
        'attente' => []
    ];

    foreach ($factures as $facture) {
        if ($facture['st'] === 'E') {
            $total_paye += $facture['totalttc'];
            $factures_par_statut['paye'][] = $facture;
        } elseif ($facture['st'] === 'D') {
            $en_attente++;
            $factures_par_statut['attente'][] = $facture;
        } elseif ($facture['etat'] === 'impayée') {
            $total_non_paye += $facture['totalttc'];
            $factures_par_statut['non_paye'][] = $facture;
        }
    }
} catch (PDOException $e) {
    // Gestion des erreurs de base de données
    die("Une erreur s'est produite lors de la récupération des factures : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client - Factures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-auto sidebar p-0">
                <div class="logo-container p-3">
                    <h4>LOGO</h4>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item active">
                        <a class="nav-link" href="FactureList.php">
                            <i class="bi bi-file-text"></i> Factures
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="PaymentHistorique.php">
                            <i class="bi bi-credit-card"></i> Paiements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Reclamations.php">
                            <i class="bi bi-exclamation-circle"></i> Réclamations
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Main Content -->
            <div class="col main-content">
                <div class="header">
                    <h2>Espace client</h2>
                </div>
                <?php include 'dashboard.php'; ?>

                <!-- Factures List -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="list-header bg-danger text-white p-2 rounded-top">
                            <span>Paiement non payé</span>
                        </div>
                        <div class="list-container unpaid-list">
                            <?php foreach ($factures_par_statut['non_paye'] as $facture): ?>
                            <div class="invoice-item" data-bs-toggle="modal" data-bs-target="#invoiceModal-<?php echo htmlspecialchars($facture['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-danger">Non payé</span>
                                    <span><?php echo number_format($facture['totalttc'], 0, ',', ' '); ?> KMF</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <div class="icon-container me-2 bg-warning">
                                        <i class="bi bi-lightning-charge-fill text-white"></i>
                                    </div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($facture['nfacture'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <p class="mb-0 small"><?php echo date('d/m/Y', strtotime($facture['date'])); ?></p>
                                        <p class="mb-0 small text-muted"><?php echo htmlspecialchars($facture['bquartier'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                </div>
                                <button class="btn btn-success btn-sm mt-2">Payer</button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="list-header bg-success text-white p-2 rounded-top">
                            <span>Paiement payé</span>
                        </div>
                        <div class="list-container paid-list">
                            <?php foreach ($factures_par_statut['paye'] as $facture): ?>
                            <div class="invoice-item" data-bs-toggle="modal" data-bs-target="#invoiceModal-<?php echo htmlspecialchars($facture['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-success">Payé</span>
                                    <span><?php echo number_format($facture['totalttc'], 0, ',', ' '); ?> KMF</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <div class="icon-container me-2 bg-warning">
                                        <i class="bi bi-lightning-charge-fill text-white"></i>
                                    </div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($facture['nfacture'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <p class="mb-0 small"><?php echo date('d/m/Y', strtotime($facture['date'])); ?></p>
                                        <p class="mb-0 small text-muted"><?php echo htmlspecialchars($facture['bquartier'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="list-header bg-warning text-white p-2 rounded-top">
                            <span>Paiement en attente</span>
                        </div>
                        <div class="list-container pending-list">
                            <?php foreach ($factures_par_statut['attente'] as $facture): ?>
                            <div class="invoice-item" data-bs-toggle="modal" data-bs-target="#invoiceModal-<?php echo htmlspecialchars($facture['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-warning">En attente</span>
                                    <span><?php echo number_format($facture['totalttc'], 0, ',', ' '); ?> KMF</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <div class="icon-container me-2 bg-warning">
                                        <i class="bi bi-lightning-charge-fill text-white"></i>
                                    </div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($facture['nfacture'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <p class="mb-0 small"><?php echo date('d/m/Y', strtotime($facture['date'])); ?></p>
                                        <p class="mb-0 small text-muted">Adresse facture</p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php foreach ($factures as $facture): ?>
    <div class="modal fade" id="invoiceModal-<?php echo htmlspecialchars($facture['id'], ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1" aria-labelledby="invoiceModalLabel-<?php echo htmlspecialchars($facture['id'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="invoiceModalLabel-<?php echo htmlspecialchars($facture['id'], ENT_QUOTES, 'UTF-8'); ?>">Détails de la facture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="invoice-details">
                        <div class="mb-3">
                            <strong>Référence:</strong> <?php echo htmlspecialchars($facture['nfacture'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div class="mb-3">
                            <strong>Date:</strong> <?php echo date('d/m/Y', strtotime($facture['date'])); ?>
                        </div>
                        <div class="mb-3">
                            <strong>Adresse:</strong> Adresse facture
                        </div>
                        <div class="mb-3">
                            <strong>Montant:</strong> <?php echo number_format($facture['totalttc'], 0, ',', ' '); ?> KMF
                        </div>
                        <div class="mb-3">
                            <strong>Statut:</strong> 
                            <span class="badge <?php echo ($facture['etat'] === 'payée') ? 'bg-success' : (($facture['etat'] === 'en attente') ? 'bg-warning' : 'bg-danger'); ?>">
                                <?php echo ucfirst(htmlspecialchars($facture['etat'], ENT_QUOTES, 'UTF-8')); ?>
                            </span>
                        </div>
                        <div class="mb-3">
                            <strong>Description:</strong> 
                            <p>Facture d'électricité pour le mois de <?php echo date('F Y', strtotime($facture['date'])); ?></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <?php if ($facture['etat'] !== 'payée'): ?>
                    <button type="button" class="btn btn-success">Payer</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>