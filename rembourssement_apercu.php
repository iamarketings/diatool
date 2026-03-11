<?php
session_start();
require 'session.php';
require 'fonction.php';
require_once('calendar/classes/tc_calendar.php');

// Vérification niveau utilisateur
if($_SESSION['u_niveau'] != 6) {
    header("location:index.php?error=false");
    exit;
}

$idr = isset($_POST['idr']) ? intval($_POST['idr']) : 0;

// Récupération des données du paiement
$sqlreservation = "SELECT * FROM $tbl_paiement WHERE id='$idr' ORDER BY idp desc limit 0,1";
$resultatreserv = mysqli_query($linki, $sqlreservation);
$ident = mysqli_fetch_array($resultatreserv);

if ($ident) {
    $idr = $ident['idp'];
    $idf = $ident['idf'];
    $id = $ident['id'];
    $Nomclient = $ident['Nomclient'];
    $montant = $ident['montant'];
    $paiement = $ident['paiement'];
    $report = $ident['report'];
    $date = $ident['date'];

    // Historique des paiements
    $sqfac = "SELECT * FROM $tbl_paiement WHERE id='$id' ORDER BY idp DESC";
    $resultfac = mysqli_query($linki, $sqfac);
    
    // Date caisse
    $sqldate = "SELECT * FROM $tbl_caisse";
    $resultldate = mysqli_query($linki, $sqldate);
    $datecaisse = mysqli_fetch_array($resultldate);
} else {
    header("location:remboursement.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remboursement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="js/validator.js"></script>
    <script src="calendar/calendar.js"></script>
    <style>
        body { 
            background-color: #f5f5f5; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .panel { 
            margin-bottom: 20px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .panel-heading { 
            background-color: #3071AA;
            color: white;
            padding: 10px 15px;
            border-bottom: 1px solid #ddd;
            border-top-left-radius: 3px;
            border-top-right-radius: 3px;
        }
        .historique-table {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ddd;
            background: white;
            margin-bottom: 30px;
        }
        .table th { 
            position: sticky;
            top: 0;
            background: white;
            z-index: 1;
            vertical-align: middle;
        }
        .montant { 
            text-align: right !important; 
            font-family: monospace;
        }
        .container { 
            max-width: 1200px; 
            margin: 20px auto;
            flex: 1 0 auto;
            padding-bottom: 20px;
        }
        td em { font-style: normal; }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
            padding: 8px 20px;
            font-weight: 500;
        }
        .btn-danger:hover {
            background-color: #bb2d3b;
            border-color: #b02a37;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,.02);
        }
        .alert {
            margin-bottom: 20px;
        }
        footer {
            margin-top: auto;
            background: white;
            padding: 20px 0;
            border-top: 1px solid #ddd;
        }
        .message-zone {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            min-width: 300px;
        }
    </style>
</head>
<body>
    <?php require 'bienvenue.php'; ?>

    <div class="message-zone">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['success_message'];
                unset($_SESSION['success_message']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['error_message'];
                unset($_SESSION['error_message']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                switch($_GET['error']) {
                    case 'donnees_manquantes':
                        echo "Données manquantes pour le remboursement";
                        break;
                    case 'paiement_introuvable':
                        echo "Paiement introuvable";
                        break;
                    case 'save_failed':
                        echo "Erreur lors de l'enregistrement du remboursement";
                        break;
                    default:
                        echo "Une erreur est survenue";
                }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <div class="container">
        <div class="panel panel-danger">
            <div class="panel-heading">
                <h3 class="panel-title">Etape 2 ANNULATION</h3>
            </div>
            <div class="panel-body p-4">
                <form action="remboursement_save.php" method="post" id="form1">
                    <table class="table table-bordered">
                        <tr>
                            <td width="20%">ID_client</td>
                            <td><em><?php echo $ident['id']; ?></em></td>
                        </tr>
                        <tr>
                            <td>Nom client</td>
                            <td><em><?php echo $ident['Nomclient']; ?></em></td>
                        </tr>
                        <tr>
                            <td>N° Facture</td>
                            <td><em><?php echo $ident['nfacture']; ?></em></td>
                        </tr>
                        <tr>
                            <td>Date Facturation</td>
                            <td><em><?php echo $ident['date']; ?></em></td>
                        </tr>
                        <tr>
                            <td>Montant facturé</td>
                            <td class="montant"><em><?php echo number_format($ident['montant'], 0, ',', ' '); ?> KMF</em></td>
                        </tr>
                        <tr>
                            <td>Paiement</td>
                            <td class="montant"><em><?php echo number_format($ident['paiement'], 0, ',', ' '); ?> KMF</em></td>
                        </tr>
                        <tr>
                            <td>Montant restant</td>
                            <td class="montant"><em><?php echo number_format($ident['report'], 0, ',', ' '); ?> KMF</em></td>
                        </tr>
                        <tr>
                            <td>Date de paiement</td>
                            <td><em><?php echo $datecaisse['datecaisse']; ?></em></td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-center">
                                <?php if ($ident['date'] == $datecaisse['datecaisse']) : ?>
                                    <button type="submit" class="btn btn-danger" name="Paiement">
                                        Rembourser
                                    </button>
                                <?php else : ?>
                                    <div class="alert alert-warning mb-0">
                                        Le remboursement n'est possible que le jour même
                                    </div>
                                <?php endif; ?>
                                <input type="hidden" name="idf" value="<?php echo $idf; ?>" />
                                <input type="hidden" name="id_nom" value="<?php echo $id_nom; ?>" />
                                <input type="hidden" name="Nomclient" value="<?php echo $ident['Nomclient']; ?>" />
                                <input type="hidden" name="nserie" value="<?php echo $ident['nserie']; ?>" />
                                <input type="hidden" name="idp" value="<?php echo $ident['idp']; ?>" />
                                <input type="hidden" name="paiement" value="<?php echo $ident['paiement']; ?>" />
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>

        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Historique des paiements</h3>
            </div>
            <div class="historique-table">
                <table class="table table-striped table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>ID Paiement</th>
                            <th>Date</th>
                            <th>Nom/Raison sociale</th>
                            <th>N° Facture</th>
                            <th>N° Reçu</th>
                            <th class="text-right">Montant</th>
                            <th class="text-right">Payé</th>
                            <th class="text-right">Reste</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($rowsfac = mysqli_fetch_array($resultfac)) : ?>
                        <tr>
                            <td><?php echo $rowsfac['idp']; ?></td>
                            <td><?php echo $rowsfac['date']; ?></td>
                            <td><?php echo $rowsfac['Nomclient']; ?></td>
                            <td><?php echo $rowsfac['nfacture']; ?></td>
                            <td><?php echo $rowsfac['nrecu']; ?></td>
                            <td class="montant"><?php echo number_format($rowsfac['montant'], 0, ',', ' '); ?> KMF</td>
                            <td class="montant"><?php echo number_format($rowsfac['paiement'], 0, ',', ' '); ?> KMF</td>
                            <td class="montant"><?php echo number_format($rowsfac['report'], 0, ',', ' '); ?> KMF</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <br><br><br>

    <footer>
        <?php include_once('pied.php'); ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
</body>
</html>