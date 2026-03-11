<?php
require 'session.php';
require_once('calendar/classes/tc_calendar.php');
require 'fc-affichage.php';
require 'fonction.php';
require 'configuration.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php include("titre.php"); ?></title>
    <meta name="viewport" content="width=device-width, minimum-scale=0.25"/>
    <meta charset="UTF-8">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="calendar/calendar.css" rel="stylesheet" type="text/css" />
    
    <style>
        .stat-card {
            margin-bottom: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #3071AA;
        }
        .stat-title {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
        }
        .chart-container {
            position: relative;
            height: 350px;
            margin-bottom: 15px;
        }
        .data-table {
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .table th {
            background-color: #3071AA;
            color: white;
            font-weight: 500;
        }
        .count-badge {
            background-color: #3071AA;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
        }
        .pagination-container {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
<?php require("bienvenue.php"); ?>

<div class="container-fluid mt-4">
    <?php
    try {
        // Statistiques générales des quartiers
        $stats_queries = [
            "total_quartiers" => "SELECT COUNT(DISTINCT quartier) as count 
                                FROM $tbl_contact 
                                WHERE statut='6' AND quartier IS NOT NULL AND quartier != ''",
            "quartier_max" => "SELECT quartier, COUNT(*) as count 
                             FROM $tbl_contact 
                             WHERE statut='6' AND quartier IS NOT NULL AND quartier != '' 
                             GROUP BY quartier 
                             ORDER BY count DESC 
                             LIMIT 1",
            "ville_quartiers" => "SELECT ville, COUNT(DISTINCT quartier) as count 
                                FROM $tbl_contact 
                                WHERE statut='6' AND quartier IS NOT NULL AND quartier != '' 
                                GROUP BY ville 
                                ORDER BY count DESC 
                                LIMIT 1"
        ];

        $stats = [];
        foreach ($stats_queries as $key => $query) {
            $result = mysqli_query($linki, $query);
            if (!$result) {
                throw new Exception('Erreur SQL : ' . mysqli_error($linki));
            }
            $stats[$key] = mysqli_fetch_assoc($result);
            mysqli_free_result($result);
        }
        ?>

        <!-- Cartes statistiques -->
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-title">Total Quartiers</h6>
                        <div class="stat-number"><?php echo number_format($stats['total_quartiers']['count']); ?></div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-title">Quartier le plus peuplé</h6>
                        <div class="stat-number">
                            <?php echo htmlspecialchars($stats['quartier_max']['quartier']); ?>
                            <small class="text-muted">(<?php echo number_format($stats['quartier_max']['count']); ?> clients)</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-title">Ville avec le plus de quartiers</h6>
                        <div class="stat-number">
                            <?php echo htmlspecialchars($stats['ville_quartiers']['ville']); ?>
                            <small class="text-muted">(<?php echo number_format($stats['ville_quartiers']['count']); ?> quartiers)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphique des quartiers -->
        <div class="row">
            <div class="col-md-12">
                <div class="chart-container">
                    <canvas id="quartiersChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Liste paginée des quartiers -->
        <?php
        $nb_affichage_par_page = 100;
        $debut = isset($_GET['debut']) ? (int)$_GET['debut'] : 0;

        // Requête pour la liste paginée
        $sql_liste = "SELECT 
                        ville,
                        quartier,
                        COUNT(*) as nbch,
                        (COUNT(*) * 100.0 / (
                            SELECT COUNT(*) 
                            FROM $tbl_contact 
                            WHERE statut='6'
                        )) as percentage
                    FROM $tbl_contact 
                    WHERE statut='6' 
                    AND quartier IS NOT NULL 
                    AND quartier != ''
                    GROUP BY ville, quartier
                    ORDER BY ville, nbch DESC
                    LIMIT ?, ?";

        $stmt_liste = mysqli_prepare($linki, $sql_liste);
        mysqli_stmt_bind_param($stmt_liste, "ii", $debut, $nb_affichage_par_page);
        mysqli_stmt_execute($stmt_liste);
        $result_liste = mysqli_stmt_get_result($stmt_liste);
        ?>

        <div class="table-responsive data-table">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Ville</th>
                        <th>Quartier</th>
                        <th class="text-center">Clients</th>
                        <th class="text-end">Pourcentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($data = mysqli_fetch_array($result_liste)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($data['ville']); ?></td>
                            <td><?php echo htmlspecialchars($data['quartier']); ?></td>
                            <td class="text-center">
                                <span class="count-badge">
                                    <?php echo number_format($data['nbch']); ?>
                                </span>
                            </td>
                            <td class="text-end"><?php echo number_format($data['percentage'], 1); ?>%</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            <?php
            $sql_count = "SELECT COUNT(*) as total 
                         FROM (
                             SELECT DISTINCT quartier 
                             FROM $tbl_contact 
                             WHERE statut='6' 
                             AND quartier IS NOT NULL 
                             AND quartier != ''
                         ) as subquery";
            $result_count = mysqli_query($linki, $sql_count);
            $total = mysqli_fetch_assoc($result_count)['total'];
            
            echo '<span class="gras">' . barre_navigation($total, $nb_affichage_par_page, $debut, 10) . '</span>';
            
            mysqli_free_result($result_count);
            ?>
        </div>

    <?php
    } catch (Exception $e) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($e->getMessage()) . '</div>';
    } finally {
        if (isset($stmt_liste)) {
            mysqli_stmt_close($stmt_liste);
        }
        if (isset($result_liste)) {
            mysqli_free_result($result_liste);
        }
        if (isset($linki)) {
            mysqli_close($linki);
        }
    }
    ?>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="calendar/calendar.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Préparation des données pour le graphique
    const tableRows = document.querySelectorAll('tbody tr');
    const quartiersData = new Map();
    
    tableRows.forEach(row => {
        const quartier = row.cells[1].textContent;
        const count = parseInt(row.cells[2].textContent.replace(/[^0-9]/g, ''));
        quartiersData.set(quartier, count);
    });

    // On ne garde que les 10 premiers quartiers pour le graphique
    const sortedData = new Map([...quartiersData.entries()]
        .sort((a, b) => b[1] - a[1])
        .slice(0, 10));

    // Création du graphique
    const ctx = document.getElementById('quartiersChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: [...sortedData.keys()],
            datasets: [{
                data: [...sortedData.values()],
                backgroundColor: [...sortedData.keys()].map((_, i) => 
                    `hsl(${(i * 360 / sortedData.size)}, 70%, 60%)`
                )
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: { font: { size: 11 } }
                },
                title: {
                    display: true,
                    text: 'Top 10 des quartiers par nombre de clients',
                    font: { size: 16, weight: 'bold' },
                    align: 'start',
                    padding: { top: 10, left: 20, bottom: 10 },
                    color: '#3071AA'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.raw;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value * 100) / total).toFixed(1);
                            return `${context.label}: ${value.toLocaleString()} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
});
</script>

<?php include_once('pied.php'); ?>

</body>
</html>