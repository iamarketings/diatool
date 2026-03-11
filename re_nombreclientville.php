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
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="calendar/calendar.css" rel="stylesheet" type="text/css" />
    
    <style>
        .stat-card {
            margin-bottom: 20px;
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
        }
        .progress {
            height: 5px;
        }
        .chart-container {
            position: relative;
            height: 400px;
            margin-bottom: 30px;
        }
        .charts-row {
            margin-top: 30px;
        }
    </style>
</head>

<body>
<?php require("bienvenue.php"); ?>

<div class="container-fluid mt-4">
    <?php
    try {
        // Statistiques globales
        $stats_queries = [
            "total_clients" => "SELECT COUNT(*) as count FROM $tbl_contact WHERE statut='6'",
            "total_villes" => "SELECT COUNT(DISTINCT ville) as count FROM $tbl_contact WHERE statut='6'",
            "total_quartiers" => "SELECT COUNT(DISTINCT quartier) as count FROM $tbl_contact WHERE statut='6'",
            "ville_max_clients" => "SELECT ville, COUNT(*) as count 
                                  FROM $tbl_contact 
                                  WHERE statut='6' 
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
        }

        // Requêtes pour les graphiques
        $sql_villes = "SELECT ville, COUNT(*) as nbch,
                      (COUNT(*) * 100.0 / (SELECT COUNT(*) FROM $tbl_contact WHERE statut='6')) as percentage
                      FROM $tbl_contact 
                      WHERE statut='6'
                      GROUP BY ville
                      ORDER BY nbch DESC";

        $sql_quartiers = "SELECT quartier, COUNT(*) as nbch,
                         (COUNT(*) * 100.0 / (SELECT COUNT(*) FROM $tbl_contact WHERE statut='6')) as percentage
                         FROM $tbl_contact 
                         WHERE statut='6' AND quartier IS NOT NULL AND quartier != ''
                         GROUP BY quartier
                         ORDER BY nbch DESC";

        $result_villes = mysqli_query($linki, $sql_villes);
        $result_quartiers = mysqli_query($linki, $sql_quartiers);
    ?>
        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-title">TOTAL CLIENTS</h6>
                        <div class="stat-number"><?php echo number_format($stats['total_clients']['count']); ?></div>
                        <div class="progress mt-2">
                            <div class="progress-bar bg-primary" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-title">NOMBRE DE VILLES</h6>
                        <div class="stat-number"><?php echo number_format($stats['total_villes']['count']); ?></div>
                        <div class="progress mt-2">
                            <div class="progress-bar bg-success" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-title">NOMBRE DE QUARTIERS</h6>
                        <div class="stat-number"><?php echo number_format($stats['total_quartiers']['count']); ?></div>
                        <div class="progress mt-2">
                            <div class="progress-bar bg-info" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="stat-title">VILLE LA PLUS ACTIVE</h6>
                        <div class="stat-number">
                            <?php echo htmlspecialchars($stats['ville_max_clients']['ville']); ?>
                            <small class="text-muted">(<?php echo number_format($stats['ville_max_clients']['count']); ?>)</small>
                        </div>
                        <div class="progress mt-2">
                            <div class="progress-bar bg-warning" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="row charts-row">
            <div class="col-md-6">
                <div class="chart-container">
                    <canvas id="villesChart"></canvas>
                </div>
            </div>
            <div class="col-md-6">
                <div class="chart-container">
                    <canvas id="quartiersChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tableaux de données -->
        <div class="row mt-4">
            <div class="col-md-6">
                <h5>Détail par Villes</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Ville</th>
                            <th class="text-end">Clients</th>
                            <th class="text-end">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        mysqli_data_seek($result_villes, 0);
                        while ($data = mysqli_fetch_array($result_villes)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($data['ville']); ?></td>
                                <td class="text-end"><?php echo number_format($data['nbch']); ?></td>
                                <td class="text-end"><?php echo number_format($data['percentage'], 1); ?>%</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Détail par Quartiers</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Quartier</th>
                            <th class="text-end">Clients</th>
                            <th class="text-end">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        mysqli_data_seek($result_quartiers, 0);
                        while ($data = mysqli_fetch_array($result_quartiers)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($data['quartier']); ?></td>
                                <td class="text-end"><?php echo number_format($data['nbch']); ?></td>
                                <td class="text-end"><?php echo number_format($data['percentage'], 1); ?>%</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php
    } catch (Exception $e) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($e->getMessage()) . '</div>';
    } finally {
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fonctions utilitaires
    function prepareChartData(result) {
        const labels = [];
        const data = [];
        const backgroundColors = [];
        
        for (let i = 0; i < result.rows.length; i++) {
            labels.push(result.rows[i].cells[0].textContent);
            data.push(parseFloat(result.rows[i].cells[1].textContent.replace(/,/g, '')));
            backgroundColors.push(`hsl(${(i * 360 / result.rows.length)}, 70%, 60%)`);
        }
        
        return { labels, data, backgroundColors };
    }

    function createChart(canvasId, labelText, chartData) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        
        return new Chart(ctx, {
            type: 'pie',
            data: {
                labels: chartData.labels,
                datasets: [{
                    data: chartData.data,
                    backgroundColor: chartData.backgroundColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: { size: 11 }
                        }
                    },
                    title: {
    display: true,
    text: labelText,
    font: { 
        size: 18,
    },
    align: 'start',
    padding: {
        top: 20,    // Espace au-dessus
        left: 20,   // Espace à gauche
        bottom: 20  // Espace en-dessous
    }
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
    }

    // Création des graphiques
    const villesTable = document.querySelector('.table:first-of-type tbody');
    const quartiersTable = document.querySelector('.table:last-of-type tbody');

    const villesData = prepareChartData(villesTable);
    const quartiersData = prepareChartData(quartiersTable);

    createChart('villesChart', 'Par Villes', villesData);
    createChart('quartiersChart', 'Par Quartiers', quartiersData);
});
</script>

<?php include_once('pied.php'); ?>

</body>
</html>