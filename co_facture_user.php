<?php
require 'session.php';
require 'fonction.php';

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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Clients</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome pour les icônes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .card {
            margin-bottom: 2rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .table-header {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .btn-print {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 1000;
        }
        .client-info {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 0.5rem;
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
<?php
require 'bienvenue.php';

// Sécurisation des entrées avec gestion plus souple
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : null;
if (empty($id)) {
    die('ID client manquant');
}

// Préparation des requêtes avec l'ID sécurisé
$stmt = mysqli_prepare($linki, "SELECT * FROM $tbl_contact WHERE id = ?");
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);
$resultm = mysqli_stmt_get_result($stmt);
$datam = mysqli_fetch_array($resultm);

if (!$datam) {
    die('Client non trouvé');
}

$sqfac = "SELECT * FROM $tbl_fact WHERE id=? and st='E' ORDER BY idf desc";
$stmt_fac = mysqli_prepare($linki, $sqfac);
mysqli_stmt_bind_param($stmt_fac, "s", $id);
mysqli_stmt_execute($stmt_fac);
$resultfac = mysqli_stmt_get_result($stmt_fac);

$sqpaie = "SELECT * FROM $tbl_paiement WHERE id=? and st='E' ORDER BY idp DESC";
$stmt_paie = mysqli_prepare($linki, $sqpaie);
mysqli_stmt_bind_param($stmt_paie, "s", $id);
mysqli_stmt_execute($stmt_paie);
$resultpaie = mysqli_stmt_get_result($stmt_paie);
?>

<div class="container-fluid py-4">
    <!-- Bouton d'impression flottant -->
    <a href="co_facture_user_imp.php?id=<?php echo md5(microtime()).$id;?>" target="_blank" class="btn btn-primary btn-print">
        <i class="fas fa-print"></i> Imprimer
    </a>

    <!-- Information client -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Information du client</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="client-info">
                        <h6 class="mb-3">Information personnelle</h6>
                        <div class="row mb-2">
                            <div class="col-sm-4">ID Client:</div>
                            <div class="col-sm-8"><strong><?php echo htmlspecialchars($datam['id']); ?></strong></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4">Désignation:</div>
                            <div class="col-sm-8"><strong><?php echo htmlspecialchars($datam['Designation']); ?></strong></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4">Nom et Prénom:</div>
                            <div class="col-sm-8"><strong><?php echo htmlspecialchars($datam['nomprenom']); ?></strong></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="client-info">
                        <h6 class="mb-3">Information du compteur</h6>
                        <div class="row mb-2">
                            <div class="col-sm-4">Ville:</div>
                            <div class="col-sm-8"><strong><?php echo htmlspecialchars($datam['ville']); ?></strong></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4">Quartier:</div>
                            <div class="col-sm-8"><strong><?php echo htmlspecialchars($datam['quartier']); ?></strong></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4">N° Compteur:</div>
                            <div class="col-sm-8"><strong><?php echo htmlspecialchars($datam['ncompteur']); ?></strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Historique des facturations -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Historique des facturations</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-header">
                    <tr>
                        <th>N° Facture</th>
                        <th>Facturation</th>
                        <th>Date facturé</th>
                        <th>Index J</th>
                        <th>Index N</th>
                        <th>Mont TTC</th>
                        <th>ORTC</th>
                        <th>Impayé</th>
                        <th>Remise</th>
                        <th>Total net</th>
                        <th>Reste à payer</th>
                        
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php while($rowsfac = mysqli_fetch_array($resultfac)) { ?>
                        <tr>
                            <td><a href="<?php echo ($datam['Tarif']!=10) ? 'co_billimp.php' : 'co_billMTimp.php';?>?idf=<?php echo md5(microtime()).$rowsfac['idf'];?>" target="_blank" class="text-primary"><?php echo htmlspecialchars($rowsfac['nfacture']);?></a></td>
                            <td><?php echo htmlspecialchars($rowsfac['nserie'].'/'.$rowsfac['fannee']);?></td>
                            <td><?php echo htmlspecialchars($rowsfac['date']);?></td>
                            <td><?php echo htmlspecialchars($rowsfac['nf']);?></td>
                            <td><?php echo htmlspecialchars($rowsfac['nf2']);?></td>
                            <td><?php echo number_format($rowsfac['totalttc'], 2, '.', ',');?></td>
                            <td><?php echo number_format($rowsfac['ortc'], 2, '.', ',');?></td>
                            <td><?php echo number_format($rowsfac['impayee'], 2, '.', ',');?></td>
                            <td><?php echo number_format($rowsfac['Pre'], 2, '.', ',');?></td>
                            <td><?php echo number_format($rowsfac['totalnet'], 2, '.', ',');?></td>
                            <td><?php echo number_format($rowsfac['report'], 2, '.', ',');?></td>
                            <td class="text-nowrap">
                                <div class="btn-group">
                                <?php if (isset($_SESSION['privileges']) && $_SESSION['privileges'] > 6) { ?>
    <a href="co_modification_historique.php?idf=<?php echo md5(microtime()).$rowsfac['idf']; ?>" class="btn btn-warning btn-sm">
        <i class="fas fa-edit"></i> Modifier
    </a>
    <a href="co_suppression_historique.php?idf=<?php echo md5(microtime()).$rowsfac['idf'];?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?');">
        <i class="fas fa-trash"></i> Supprimer
    </a>
<?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Historique des paiements -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Historique des paiements</h5>
        </div>
        <!-- Bouton de correction et messages -->
        <div class="mb-3 text-end">
            <?php if (isset($_SESSION['privileges']) && $_SESSION['privileges'] > 5) { ?>
                <form action="correction_automatique.php" method="POST" class="d-inline">
                    <input type="hidden" name="client_id" value="<?php echo htmlspecialchars($datam['id']); ?>">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sync-alt"></i> Correction automatique des calculs
                    </button>
                </form>
            <?php } ?>
        </div>

        <!-- Affichage des messages de correction -->
        <?php if (isset($_SESSION['corrections_messages']) || isset($_SESSION['erreurs_messages'])) : ?>
            <div class="mt-3">
                <?php 
                if (isset($_SESSION['corrections_messages'])) {
                    foreach($_SESSION['corrections_messages'] as $correction) : ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($correction); ?>
                        </div>
                    <?php 
                    endforeach;
                    unset($_SESSION['corrections_messages']);
                }
                
                if (isset($_SESSION['erreurs_messages'])) {
                    foreach($_SESSION['erreurs_messages'] as $erreur) : ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($erreur); ?>
                        </div>
                    <?php 
                    endforeach;
                    unset($_SESSION['erreurs_messages']);
                }
                ?>
            </div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-header">
                <tr>
                    <th>N° Reçu</th>
                    <th>N° Facture</th>
                    <th>Facturation</th>
                    <th>Date Paiement</th>
                    <th>Nom du client</th>
                    <th>Total net</th>
                    <th>Payé</th>
                    <th>Avoir</th>
                    <th>Reste à payer</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                while($rowsp = mysqli_fetch_array($resultpaie)) { 
                    $total_net = floatval($rowsp['montant']);
                    $montant_paye = floatval($rowsp['paiement']);
                    $report_actuel = floatval($rowsp['report']);
                    
                    // Calcul pour l'affichage
                    $avoir = $montant_paye > $total_net ? $montant_paye - $total_net : 0;
                    $reste = $montant_paye < $total_net ? $total_net - $montant_paye : 0;
                    
                    // Vérification des calculs
                    $verification = verifierEtCorrigerCalculs($total_net, $montant_paye, $report_actuel);
                    
                    // Status et classe pour l'affichage
                    $status_class = $verification['needs_update'] ? 'text-warning' : 'text-success';
                    $status_text = $verification['needs_update'] ? 'À vérifier' : 'Validé';
                ?>
                    <tr>
                        <td><a href="paiement_billimp.php?idp=<?php echo md5(microtime()).$rowsp['idp'];?>" target="_blank" class="text-primary"><?php echo htmlspecialchars($rowsp['idp']);?></a></td>
                        <td><?php echo htmlspecialchars($rowsp['nfacture']);?></td>
                        <td><?php echo htmlspecialchars($rowsp['nserie'])."/".htmlspecialchars($rowsp['fannee']);?></td>
                        <td><?php echo htmlspecialchars($rowsp['date']);?></td>
                        <td><?php echo htmlspecialchars($rowsp['Nomclient']);?></td>
                        <td><?php echo number_format($total_net, 2, '.', ',');?></td>
                        <td><?php echo number_format($montant_paye, 2, '.', ',');?></td>
                        <td class="<?php echo $avoir > 0 ? 'text-avoir' : ''; ?>"><?php echo number_format($avoir, 2, '.', ',');?></td>
                        <td class="<?php echo $reste > 0 ? 'text-reste' : ''; ?>"><?php echo number_format($reste, 2, '.', ',');?></td>
                        <td class="<?php echo $status_class; ?>">
                            <i class="fas <?php echo $verification['needs_update'] ? 'fa-exclamation-circle' : 'fa-check-circle'; ?>"></i>
                            <?php echo $status_text; ?>
                        </td>
                        <td class="text-nowrap">
                            <?php if (isset($_SESSION['privileges']) && $_SESSION['privileges'] > 6) { ?>
                                <div class="btn-group">
                                    <a href="co_modification_paiement.php?idp=<?php echo md5(microtime()).$rowsp['idp']; ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <a href="co_suppression_paiement.php?idp=<?php echo md5(microtime()).$rowsp['idp'];?>" 
                                      class="btn btn-danger btn-sm"
                                      onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?');">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </a>
                                </div>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>


</body>
<footer><?php include_once('pied.php'); ?></footer>
</html>