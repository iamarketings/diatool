<?php
// Inclusion des fichiers requis
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';
require 'configuration.php';

// Vérification des variables requises
if (!isset($annee)) {
    $annee = isset($anneec) ? $anneec : date('Y');
}

// Fonctions utilitaires
function formatNumber($number) {
    return number_format($number, 0, ',', ' ');
}

function executeQuery($linki, $sql) {
    $result = mysqli_query($linki, $sql);
    if (!$result) {
        die("Erreur SQL: " . mysqli_error($linki));
    }
    return $result;
}

// Fonction pour récupérer le nom de la commune avec requête préparée
function getCommune($linki, $RefCommune) {
    $sql = "SELECT commune FROM commune WHERE ref_com = ?";
    $stmt = mysqli_prepare($linki, $sql);
    mysqli_stmt_bind_param($stmt, "i", $RefCommune);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['commune'] : 'N/A';
}

// Fonction pour récupérer le nom de la ville avec requête préparée
function getVille($linki, $RefVille) {
    $sql = "SELECT ville FROM ville WHERE refville = ?";
    $stmt = mysqli_prepare($linki, $sql);
    mysqli_stmt_bind_param($stmt, "i", $RefVille);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['ville'] : 'N/A';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title><?php include("titre.php"); ?></title>
    
    <!-- Inclusion des bibliothèques JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <style>
        /* Styles de base */
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Conteneur principal */
        .content-wrapper {
            flex: 1 0 auto;
        }
        
        /* En-tête du rapport */
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        /* Barre de contrôles */
        .controls {
            margin: 20px 0;
            padding: 15px;
            background: #fff;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        /* Styles des tableaux */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background-color: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        
        th, td {
            padding: 12px 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        
        th {
            background-color: #3071AA;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Styles pour les cellules de données */
        .number-cell {
            text-align: right;
            font-family: monospace;
            padding-right: 15px;
        }

        /* Ligne des totaux */
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        /* Styles des boutons */
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 5px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .btn-print {
            background: #3071AA;
            color: white;
        }
        
        .btn-export {
            background: #28a745;
            color: white;
        }
        
        /* Zone de recherche */
        .search-box {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 250px;
            font-size: 14px;
        }
        
        /* Conteneur du graphique */
        .chart-container {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: relative;
            height: 400px !important;
            width: 100%;
        }
        
        /* Styles pour l'impression */
        @media print {
            .controls, .no-print {
                display: none;
            }
            body {
                margin: 0;
                background: white;
            }
            .chart-container {
                break-inside: avoid;
                margin: 0;
                padding: 10px;
            }
            table {
                break-inside: auto;
                margin: 10px 0;
            }
            tr {
                break-inside: avoid;
                break-after: auto;
            }
            th {
                background-color: #3071AA !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <div class="report-header">
            <h1>Rapport de Facturation BT</h1>
            <p>Période: <?php echo htmlspecialchars($nserie.'/'.$annee); ?></p>
        </div>

        <div class="controls">
            <input type="text" class="search-box" placeholder="Rechercher..." onkeyup="searchTable(this.value)">
            <div>
                <button class="btn btn-print" onclick="window.print()">Imprimer</button>
                <button class="btn btn-export" onclick="exportToPDF()">Export PDF</button>
                <button class="btn btn-export" onclick="exportToExcel()">Export Excel</button>
            </div>
        </div>

        <!-- Graphique de consommation -->
        <div class="chart-container">
            <canvas id="consommationChart"></canvas>
        </div>

        <!-- Tableau de facturation par secteur -->
        <?php
        $sql_secteur = "SELECT 
            COUNT(*) AS nbres, 
            SUM(cons1) AS cons1, 
            SUM(cons2) AS cons2, 
            SUM(cons) AS cons,
            SUM(mont1) AS mont1,
            SUM(mont2) AS mont2,
            SUM(puisct) AS puisct, 
            SUM(totalht) AS totalht,
            SUM(tax) AS tax,
            SUM(totalttc) AS totalttc,
            refcommune
        FROM $tv_facturation 
        WHERE fannee = ? 
        AND nserie = ? 
        AND Tarif != 10 
        AND st = 'E'
        GROUP BY refcommune";

        $stmt_secteur = mysqli_prepare($linki, $sql_secteur);
        mysqli_stmt_bind_param($stmt_secteur, "ss", $annee, $nserie);
        mysqli_stmt_execute($stmt_secteur);
        $result_secteur = mysqli_stmt_get_result($stmt_secteur);

        // Initialisation des totaux pour le secteur
        $total_secteur = array(
            'nbres' => 0, 'cons1' => 0, 'cons2' => 0, 'cons' => 0,
            'mont1' => 0, 'mont2' => 0, 'puisct' => 0, 'totalht' => 0,
            'tax' => 0, 'totalttc' => 0
        );
        ?>

        <h2 align="center">RÉCAPITULATIF FACTURATION DÉTAILLÉ BT PAR SECTEUR <?php echo htmlspecialchars($nserie.'/'.$annee); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>SECTEUR</th>
                    <th>Nbre</th>
                    <th>CONS</th>
                    <th>CONS 1</th>
                    <th>CONS 2</th>
                    <th>MT 1</th>
                    <th>MT 2</th>
                    <th>Puis Sct</th>
                    <th>Montant THT</th>
                    <th>TCA</th>
                    <th>Montant TTC</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_array($result_secteur)) { 
                    // Calcul des totaux pour le secteur
                    foreach ($total_secteur as $key => $value) {
                        if (isset($data[$key])) {
                            $total_secteur[$key] += $data[$key];
                        }
                    }
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars(getCommune($linki, $data['refcommune'])); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['nbres']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['cons']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['cons1']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['cons2']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['mont1']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['mont2']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['puisct']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['totalht']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['tax']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['totalttc']); ?></td>
                    </tr>
                <?php } ?>
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['nbres']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['cons']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['cons1']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['cons2']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['mont1']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['mont2']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['puisct']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['totalht']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['tax']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_secteur['totalttc']); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Tableau de facturation par ville -->
        <?php
        $sql_ville = "SELECT 
            COUNT(*) AS nbres,
            SUM(cons1) AS cons1,
            SUM(cons2) AS cons2,
            SUM(cons) AS cons,
            SUM(mont1) AS mont1,
            SUM(mont2) AS mont2,
            SUM(puisct) AS puisct,
            SUM(totalht) AS totalht,
            SUM(tax) AS tax,
            SUM(totalttc) AS totalttc,
            RefLocalite
        FROM $tv_facturation 
        WHERE fannee = ? 
        AND nserie = ? 
        AND Tarif != 10 
        AND st = 'E'
        GROUP BY RefLocalite";

        $stmt_ville = mysqli_prepare($linki, $sql_ville);
        mysqli_stmt_bind_param($stmt_ville, "ss", $annee, $nserie);
        mysqli_stmt_execute($stmt_ville);
        $result_ville = mysqli_stmt_get_result($stmt_ville);

        // Initialisation des totaux pour la ville
        $total_ville = array(
            'nbres' => 0, 'cons1' => 0, 'cons2' => 0, 'cons' => 0,
            'mont1' => 0, 'mont2' => 0, 'puisct' => 0, 'totalht' => 0,
            'tax' => 0, 'totalttc' => 0
        );
        ?>
<h2 align="center">RÉCAPITULATIF FACTURATION DÉTAILLÉ BT PAR VILLE <?php echo htmlspecialchars($nserie.'/'.$annee); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>VILLE</th>
                    <th>Nbre</th>
                    <th>CONS</th>
                    <th>CONS 1</th>
                    <th>CONS 2</th>
                    <th>MT 1</th>
                    <th>MT 2</th>
                    <th>Puis Sct</th>
                    <th>Montant THT</th>
                    <th>TCA</th>
                    <th>Montant TTC</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_array($result_ville)) { 
                    // Calcul des totaux pour la ville
                    foreach ($total_ville as $key => $value) {
                        if (isset($data[$key])) {
                            $total_ville[$key] += $data[$key];
                        }
                    }
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars(getVille($linki, $data['RefLocalite'])); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['nbres']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['cons']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['cons1']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['cons2']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['mont1']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['mont2']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['puisct']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['totalht']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['tax']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['totalttc']); ?></td>
                    </tr>
                <?php } ?>
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['nbres']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['cons']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['cons1']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['cons2']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['mont1']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['mont2']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['puisct']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['totalht']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['tax']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ville['totalttc']); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <?php
        // Requête pour le total général
        $sql_total = "SELECT 
            COUNT(*) AS nbres,
            SUM(cons1) AS cons1,
            SUM(cons2) AS cons2,
            SUM(cons) AS cons,
            SUM(mont1) AS mont1,
            SUM(mont2) AS mont2,
            SUM(puisct) AS puisct,
            SUM(totalht) AS totalht,
            SUM(tax) AS tax,
            SUM(totalttc) AS totalttc
        FROM $tv_facturation 
        WHERE fannee = ? 
        AND nserie = ? 
        AND Tarif != 10 
        AND st = 'E'";

        $stmt_total = mysqli_prepare($linki, $sql_total);
        mysqli_stmt_bind_param($stmt_total, "ss", $annee, $nserie);
        mysqli_stmt_execute($stmt_total);
        $result_total = mysqli_stmt_get_result($stmt_total);
        $data_total = mysqli_fetch_array($result_total);
        ?>

        <h2 align="center">FACTURATION DÉTAILLÉE BT TOTAL <?php echo htmlspecialchars($nserie.'/'.$annee); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Total</th>
                    <th>Nbre</th>
                    <th>CONS</th>
                    <th>CONS 1</th>
                    <th>CONS 2</th>
                    <th>MT 1</th>
                    <th>MT 2</th>
                    <th>Puis Sct</th>
                    <th>Montant THT</th>
                    <th>TCA</th>
                    <th>Montant TTC</th>
                </tr>
            </thead>
            <tbody>
                <tr class="total-row">
                    <td><strong>TOTAL GÉNÉRAL</strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['nbres']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['cons']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['cons1']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['cons2']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['mont1']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['mont2']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['puisct']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['totalht']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['tax']); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($data_total['totalttc']); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof Chart === 'undefined') {
                    console.error('Chart.js n\'est pas chargé');
                    return;
                }
                initializeChart();
            });

            function initializeChart() {
                const ctx = document.getElementById('consommationChart').getContext('2d');
                if (!ctx) {
                    console.error('Canvas non trouvé');
                    return;
                }

                // Données du graphique (à adapter selon vos besoins)
                const data = {
                    labels: ['MUTSAMUDU', 'OUANI', 'BAMBOU', 'SIMA', 'DOMONI', 'KONI', 'MREMANI'],
                    datasets: [{
                        label: 'Consommation (kWh)',
                        data: [5602, 1235, 206, 0, 334, 212, 0],
                        backgroundColor: 'rgba(48, 113, 170, 0.8)',
                        borderColor: 'rgba(48, 113, 170, 1)',
                        yAxisID: 'y-cons'
                    }, {
                        label: 'Montant TTC',
                        data: [13784255, 676095, 2767775, 106090, 497655, 294271, 106090],
                        backgroundColor: 'rgba(40, 167, 69, 0.8)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        yAxisID: 'y-montant'
                    }]
                };

                new Chart(ctx, {
                    type: 'bar',
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) label += ': ';
                                        return label + new Intl.NumberFormat('fr-FR').format(context.parsed.y);
                                    }
                                }
                            }
                        },
                        scales: {
                            'y-cons': {
                                type: 'linear',
                                position: 'left',
                                title: { 
                                    display: true, 
                                    text: 'Consommation (kWh)' 
                                }
                            },
                            'y-montant': {
                                type: 'linear',
                                position: 'right',
                                title: { 
                                    display: true, 
                                    text: 'Montant TTC' 
                                },
                                grid: {
                                    drawOnChartArea: false
                                }
                            }
                        }
                    }
                });
            }

            function searchTable(query) {
                query = query.toLowerCase().trim();
                document.querySelectorAll('table tbody tr').forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(query) ? '' : 'none';
                });
            }

            function exportToExcel() {
                const wb = XLSX.utils.book_new();
                document.querySelectorAll('table').forEach((table, index) => {
                    const ws = XLSX.utils.table_to_sheet(table);
                    XLSX.utils.book_append_sheet(wb, ws, `Données_${index + 1}`);
                });
                XLSX.writeFile(wb, `rapport_facturation_${new Date().toISOString().split('T')[0]}.xlsx`);
            }

            function exportToPDF() {
                window.print();
            }
        </script>

        <footer>
        <footer>
            <?php 
            // Vérification que la connexion existe avant de la fermer
            if (isset($linki) && $linki instanceof mysqli) {
                mysqli_close($linki);
            }
            include_once('pied.php'); 
            ?>
        </footer>
    </div>
</body>
</html>