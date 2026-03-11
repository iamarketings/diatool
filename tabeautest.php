<?php
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';
require 'configuration.php';

if(($_SESSION['u_niveau'] != 2)) {
    header("location:index.php?error=false");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php include "titre.php" ?> - Tableau de bord</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --warning-color: #f1c40f;
            --danger-color: #e74c3c;
        }
        
        body {
            background-color: #f8f9fa;
            position: relative;
            min-height: 100vh;
        }
        
        .top-menu {
            position: relative;
            z-index: 1030;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .dashboard-stats {
            margin: 20px 0;
            padding: 15px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            border-left: 4px solid var(--primary-color);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .quick-actions {
            margin-bottom: 20px;
        }

        .action-button {
            padding: 10px;
            border-radius: 8px;
            border: none;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .search-panel {
            background: white;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .card-header {
            border-radius: 10px 10px 0 0;
            padding: 15px 20px;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 20px;
            margin-top: 20px;
        }

        .client-table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
        }

        .pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination {
            padding: 0;
            margin: 0;
            list-style: none;
            display: flex;
            gap: 5px;
        }

        .pagination a, .pagination span {
            padding: 8px 12px;
            border-radius: 5px;
            background: white;
            border: 1px solid #dee2e6;
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-action {
            padding: 5px 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .stat-card {
                margin-bottom: 15px;
            }
            
            .action-button {
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="top-menu">
        <?php Require("bienvenue.php"); ?>
    </div>

    <div class="container-fluid">
        <!-- Statistics Section -->
        <div class="row dashboard-stats">
            <?php
            // Requêtes pour les statistiques
            $sql_total = "SELECT COUNT(*) as total FROM $tbl_contact WHERE statut='6'";
            $sql_non_factures = "SELECT COUNT(*) as count FROM $tbl_contact WHERE statut='6' AND id NOT IN(SELECT id FROM $tbl_factsave WHERE annee='$anneec' AND nserie='$nserie')";
            $sql_factures = "SELECT COUNT(*) as count FROM $tbl_contact WHERE statut='6' AND id IN(SELECT id FROM $tbl_factsave WHERE annee='$anneec' AND nserie='$nserie')";
            
            $result_total = mysqli_query($linki, $sql_total);
            $result_non_factures = mysqli_query($linki, $sql_non_factures);
            $result_factures = mysqli_query($linki, $sql_factures);
            
            $total = mysqli_fetch_assoc($result_total)['total'];
            $non_factures = mysqli_fetch_assoc($result_non_factures)['count'];
            $factures = mysqli_fetch_assoc($result_factures)['count'];
            ?>

            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: var(--primary-color);">
                    <h6>Total Clients</h6>
                    <h3><?php echo number_format($total); ?></h3>
                    <div class="progress mt-2" style="height: 5px;">
                        <div class="progress-bar" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: var(--danger-color);">
                    <h6>Non Facturés</h6>
                    <h3><?php echo number_format($non_factures); ?></h3>
                    <div class="progress mt-2" style="height: 5px;">
                        <div class="progress-bar bg-danger" role="progressbar" 
                             style="width: <?php echo ($non_factures/$total)*100; ?>%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: var(--success-color);">
                    <h6>Facturés</h6>
                    <h3><?php echo number_format($factures); ?></h3>
                    <div class="progress mt-2" style="height: 5px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?php echo ($factures/$total)*100; ?>%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: var(--warning-color);">
                    <h6>Taux de facturation</h6>
                    <h3><?php echo round(($factures/$total)*100, 1); ?>%</h3>
                    <div class="progress mt-2" style="height: 5px;">
                        <div class="progress-bar bg-warning" role="progressbar" 
                             style="width: <?php echo ($factures/$total)*100; ?>%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="row quick-actions">
            <div class="col-md-8">
                <div class="card search-panel">
                    <div class="card-header bg-primary text-white">
                        Recherche rapide
                    </div>
                    <div class="card-body">
                        <form action="imp_chercher.php" method="post" class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="mr1" class="form-control" placeholder="ID, Nom ou Ville">
                            </div>
                            <div class="col-md-4">
                                <select name="filter" class="form-select">
                                    <option value="all">Tous les clients</option>
                                    <option value="non_factures">Non facturés</option>
                                    <option value="factures">Facturés</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card search-panel">
                    <div class="card-header bg-success text-white">
                        Actions rapides
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            <a href="client_document_chercher.php" class="btn btn-outline-primary flex-grow-1">
                                <i class="fas fa-file-alt"></i> Documents
                            </a>
                            <a href="co_liste_factNoimp.php" class="btn btn-outline-success flex-grow-1">
                                <i class="fas fa-print"></i> Imprimer
                            </a>
                            <a href="z_co_facture_user.php" class="btn btn-outline-warning flex-grow-1">
                                <i class="fas fa-archive"></i> Archives
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Data Table -->
        <div class="table-container">
            <h5 class="mb-3">Derniers clients</h5>
            <div class="table-responsive">
                <table class="table table-hover table-striped client-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom et Prénom</th>
                            <th>Ville</th>
                            <th>Quartier</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM $tbl_contact WHERE statut='6' ORDER BY id DESC LIMIT 10";
                        $result = mysqli_query($linki, $sql);
                        while($row = mysqli_fetch_assoc($result)) {
                            $est_facture = mysqli_query($linki, "SELECT id FROM $tbl_factsave WHERE id='".$row['id']."' AND annee='$anneec' AND nserie='$nserie'");
                            $statut = mysqli_num_rows($est_facture) > 0 ? 'Facturé' : 'Non facturé';
                            $statut_class = mysqli_num_rows($est_facture) > 0 ? 'success' : 'warning';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['nomprenom']); ?></td>
                            <td><?php echo htmlspecialchars($row['ville']); ?></td>
                            <td><?php echo htmlspecialchars($row['quartier']); ?></td>
                            <td><span class="badge bg-<?php echo $statut_class; ?>"><?php echo $statut; ?></span></td>
                            <td>
                                <div class="btn-group">
                                    <a href="co_affichage_user.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-primary btn-action">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="co_facture_user.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-success btn-action">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>