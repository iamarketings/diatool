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

// Récupération de l'ID client pour redirection après suppression
$sql_get_client = "SELECT id FROM $tbl_paiement WHERE idp = ? AND st = 'E'";
$stmt_client = mysqli_prepare($linki, $sql_get_client);
mysqli_stmt_bind_param($stmt_client, "s", $idp);
mysqli_stmt_execute($stmt_client);
$result_client = mysqli_stmt_get_result($stmt_client);
$client_data = mysqli_fetch_assoc($result_client);

if (!$client_data) {
    die('Paiement non trouvé ou déjà supprimé');
}

$client_id = $client_data['id'];

// Si confirmation demandée et pas encore confirmée
if (!isset($_GET['confirm'])) {
    // Obtenir les informations du paiement pour l'affichage
    $sql_paiement = "SELECT * FROM $tbl_paiement WHERE idp = ? AND st = 'E'";
    $stmt_paiement = mysqli_prepare($linki, $sql_paiement);
    mysqli_stmt_bind_param($stmt_paiement, "s", $idp);
    mysqli_stmt_execute($stmt_paiement);
    $result_paiement = mysqli_stmt_get_result($stmt_paiement);
    $paiement_data = mysqli_fetch_assoc($result_paiement);
    
    // Récupérer les informations du client
    $sql_client = "SELECT * FROM $tbl_contact WHERE id = ?";
    $stmt_client = mysqli_prepare($linki, $sql_client);
    mysqli_stmt_bind_param($stmt_client, "s", $client_id);
    mysqli_stmt_execute($stmt_client);
    $result_client = mysqli_stmt_get_result($stmt_client);
    $client_info = mysqli_fetch_assoc($result_client);
    
    // Afficher la page de confirmation
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Confirmation de suppression du paiement</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome pour les icônes -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <style>
            .card {
                margin-bottom: 2rem;
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            }
            .warning-icon {
                font-size: 3rem;
                color: #ffc107;
                margin-bottom: 1rem;
            }
        </style>
    </head>
    <body class="bg-light">
    <?php require 'bienvenue.php'; ?>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Confirmation de suppression du paiement</h5>
                    </div>
                    <div class="card-body text-center">
                        <i class="fas fa-exclamation-triangle warning-icon"></i>
                        <h4 class="mb-4">Êtes-vous sûr de vouloir supprimer ce paiement ?</h4>
                        
                        <div class="alert alert-warning">
                            <p class="mb-0">Cette action ne peut pas être annulée. Le paiement sera marqué comme supprimé dans le système.</p>
                        </div>
                        
                        <div class="text-start mb-4">
                            <h6>Détails du paiement :</h6>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    N° Reçu
                                    <span class="badge bg-primary"><?php echo htmlspecialchars($paiement_data['idp']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    N° Facture
                                    <span><?php echo htmlspecialchars($paiement_data['nfacture']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Client
                                    <span><?php echo htmlspecialchars($client_info['nomprenom']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Date de paiement
                                    <span><?php echo htmlspecialchars($paiement_data['date']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Montant payé
                                    <span class="text-success fw-bold"><?php echo number_format($paiement_data['paiement'], 2, '.', ','); ?> DH</span>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="d-flex justify-content-center gap-3">
                            <a href="co_facture_user.php?id=<?php echo htmlspecialchars($client_id); ?>" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <a href="co_suppression_paiement.php?idp=<?php echo htmlspecialchars($idp_hash); ?>&confirm=yes" class="btn btn-danger btn-lg">
                                <i class="fas fa-trash"></i> Confirmer la suppression
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    </body>
    <footer><?php include_once('pied.php'); ?></footer>
    </html>
    <?php
    exit;
}

// Si la suppression est confirmée
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    // Méthode de suppression logique (changer le statut plutôt que supprimer physiquement)
    $sql_delete = "UPDATE $tbl_paiement SET st = 'S' WHERE idp = ? AND st = 'E'";
    $stmt_delete = mysqli_prepare($linki, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "s", $idp);
    
    if (mysqli_stmt_execute($stmt_delete)) {
        // Vérifier si la mise à jour a bien affecté une ligne
        if (mysqli_stmt_affected_rows($stmt_delete) > 0) {
            // Enregistrer un log de suppression (optionnel)
            $user = isset($_SESSION['u_prenom']) ? $_SESSION['u_prenom'] . ' ' . $_SESSION['u_nom'] : 'Utilisateur inconnu';
            $ip = $_SERVER['REMOTE_ADDR'];
            $date = date('Y-m-d H:i:s');
            
            $sql_log = "INSERT INTO $tbl_logs (action, description, utilisateur, ip, date) VALUES (?, ?, ?, ?, ?)";
            $action = "Suppression paiement";
            $description = "Suppression du paiement ID: $idp pour le client ID: $client_id";
            
            $stmt_log = mysqli_prepare($linki, $sql_log);
            mysqli_stmt_bind_param($stmt_log, "sssss", $action, $description, $user, $ip, $date);
            mysqli_stmt_execute($stmt_log);
            
            // Redirection avec message de succès
            $_SESSION['success_message'] = "Le paiement a été supprimé avec succès.";
            header("Location: co_facture_user.php?id=" . $client_id);
            exit;
        } else {
            // Aucune ligne n'a été affectée, le paiement a peut-être déjà été supprimé
            $_SESSION['error_message'] = "Le paiement n'a pas pu être supprimé ou a déjà été supprimé.";
            header("Location: co_facture_user.php?id=" . $client_id);
            exit;
        }
    } else {
        // Erreur lors de la suppression
        $_SESSION['error_message'] = "Erreur lors de la suppression du paiement: " . mysqli_error($linki);
        header("Location: co_facture_user.php?id=" . $client_id);
        exit;
    }
} else {
    // Si on arrive ici, c'est que la confirmation n'est pas correcte
    header("Location: co_facture_user.php?id=" . $client_id);
    exit;
}
?>