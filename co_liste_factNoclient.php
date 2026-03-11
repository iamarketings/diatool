<?php
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';

if(($_SESSION['u_niveau'] != 2)) {
    header("location:index.php?error=false");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, minimum-scale=0.25"/>
    <title><?php include("titre.php"); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style type="text/css">
        body {
            position: relative;
            min-height: 100vh;
            padding-bottom: 60px;
        }
        .main-content {
            padding-top: 20px;
        }
        .table-responsive {
            margin-bottom: 2rem;
        }
        .pagination-container {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px 0;
        }
        .gras {
            width: 100%;
            text-align: center;
        }
        .gras span, .gras a {
            padding: 8px 12px;
            margin: 0 4px;
            border: 1px solid #ddd;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
        }
        .gras a:hover {
            background-color: #f0f0f0;
            border-color: #bbb;
        }
        .gras span {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .stats-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .print-button {
            transition: transform 0.2s;
        }
        .print-button:hover {
            transform: scale(1.1);
        }
        /* Style pour s'assurer que les éléments du menu sont cliquables */
        .top-menu {
            position: relative;
            z-index: 1030;
        }
    </style>
</head>

<body>
    <div class="top-menu">
        <?php Require("bienvenue.php"); ?>
    </div>
    
    <div class="main-content">
        <div class="container-fluid py-4">
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <a href="co_liste_factNoimp.php" target="_blank" class="btn btn-primary print-button">
                            <i class="fas fa-print fa-2x"></i>
                        </a>
                    </div>

                    <?php
                    require 'configuration.php';
                    $sql = "SELECT count(*) FROM $tbl_contact where statut='6' and id NOT IN(SELECT id FROM $tbl_factsave where annee='$anneec' and nserie='$nserie')";
                    $resultat = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));
                    $nb_total = mysqli_fetch_array($resultat);

                    if (($nb_total = $nb_total[0]) == 0) {
                        echo '<div class="alert alert-info">Aucune réponse trouvée</div>';
                    } else {
                        if (!isset($_GET['debut'])) $_GET['debut'] = 0;
                        $nb_affichage_par_page = 50;

                        $sql = "SELECT * FROM $tbl_contact where statut='6' and id NOT IN(SELECT id FROM $tbl_factsave where annee='$anneec' and nserie='$nserie') ORDER BY id ASC LIMIT ".$nb_affichage_par_page." OFFSET ".$_GET['debut'];
                        $req = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));

                        $sqlT = "SELECT COUNT(*) AS Nomimprime FROM $tbl_contact where statut='6' and id NOT IN(SELECT id FROM $tbl_factsave where annee='$anneec' and nserie='$nserie')";
                        $reqT = mysqli_query($linki, $sqlT);
                        $datanombre = mysqli_fetch_assoc($reqT);
                        $Nomimprime = $datanombre['Nomimprime'];

                        $sql7 = "SELECT COUNT(*) AS bt FROM $tbl_contact WHERE statut='6' and Tarif!='10'";
                        $req7 = mysqli_query($linki, $sql7);
                        $data7 = mysqli_fetch_assoc($req7);
                        $cbt = $data7['bt'];
                        $percentage = round($Nomimprime*100/$cbt, 2);
                    ?>

                    <div class="stats-card">
                        <div class="row">
                            <div class="col-md-4">
                                <h5>Clients non facturés</h5>
                                <h3 class="text-primary"><?php echo number_format($Nomimprime); ?></h3>
                            </div>
                            <div class="col-md-4">
                                <h5>Total BT</h5>
                                <h3 class="text-secondary"><?php echo number_format($cbt); ?></h3>
                            </div>
                            <div class="col-md-4">
                                <h5>Pourcentage restant</h5>
                                <h3 class="text-danger"><?php echo $percentage; ?>%</h3>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-primary">
                                        <tr>
                                            <th class="text-center">Id_Client</th>
                                            <th class="text-center">Nom Raison social</th>
                                            <th class="text-center">Ville</th>
                                            <th class="text-center">Quartier</th>
                                            <th class="text-center">Index</th>
                                            <th class="text-center">Index</th>
                                            <th class="text-center">Index</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($data = mysqli_fetch_array($req)) { ?>
                                            <tr>
                                                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['id']); ?></td>
                                                <td class="text-center"><?php echo htmlspecialchars($data['nomprenom']); ?></td>
                                                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['ville']); ?></td>
                                                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['quartier']); ?></td>
                                                <td class="text-center">&nbsp;</td>
                                                <td class="text-center">&nbsp;</td>
                                                <td class="text-center">&nbsp;</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="pagination-container">
                        <?php
                        mysqli_free_result($req);
                        echo '<div class="gras">'.barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 10).'</div>';
                        }
                        mysqli_free_result($resultat);
                        mysqli_close($linki);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>