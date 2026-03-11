<?php
// Inclusion des fichiers requis
Require 'session.php';
require_once('calendar/classes/tc_calendar.php');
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
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title><?php include("titre.php"); ?></title>
    <!-- Inclusion des bibliothèques JavaScript -->
 <!-- Chart.js avec version complète -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    
    <!-- SheetJS avec les dépendances -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
    
    <!-- FileSaver.js pour l'export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    
    <!-- jQuery (peut être nécessaire pour certaines fonctionnalités) -->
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
        
        .chart-container {
    background: white;
    padding: 20px;
    margin: 20px 0;
    border-radius: 5px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    position: relative;
    height: 400px !important; /* Force la hauteur */
    width: 100%;
    border: 1px solid red; /* Temporaire pour voir les limites */
}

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
            }
            table {
                break-inside: auto;
            }
            tr {
                break-inside: avoid;
                break-after: auto;
            }
        }
        
        /* Pied de page */
        footer {
            margin-top: auto;
            padding: 20px;
            background: #fff;
            text-align: center;
            box-shadow: 0 -1px 3px rgba(0,0,0,0.1);
        }

        /* Style pour les cellules numériques */
        .number-cell {
            text-align: right;
            font-family: monospace;
        }

        /* Style pour la ligne des totaux */
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <div class="report-header">
            <h1>Rapport de Facturation MT</h1>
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

        <!-- Graphiques -->
        <div class="chart-container">
            <canvas id="consommationChart"></canvas>
        </div>
        <!-- Premier tableau - Récapitulatif par secteur -->
        <?php
        $sql1 = "SELECT 
                    SUM(cons) AS cons, 
                    SUM(totalht) AS totalht, 
                    SUM(tax) AS tax, 
                    SUM(totalttc) AS totalttc, 
                    SUM(ortc) AS ortc, 
                    SUM(impayee) AS impayee, 
                    SUM(Pre) AS Pre, 
                    SUM(totalnet) AS totalnet, 
                    refcommune, nserie, fannee, Tarif, st 
                FROM $tv_facturation 
                WHERE fannee = '$annee' 
                AND nserie = '$nserie' 
                AND Tarif = 10 
                AND st = 'E' 
                GROUP BY refcommune";
        $req1 = executeQuery($linki, $sql1);
        ?>

        <h2>RECAPITULATIF FACTURATION MT PAR SECTEUR <?php echo htmlspecialchars($nserie.'/'.$annee); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>SECTEUR</th>
                    <th>CONS</th>
                    <th>Montant THT</th>
                    <th>TCA</th>
                    <th>Montant TTC</th>
                    <th>IMPAYEE</th>
                    <th>ORTC</th>
                    <th>D_Remise</th>
                    <th>Montant NET</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total_cons = 0;
                $total_ht = 0;
                $total_tax = 0;
                $total_ttc = 0;
                $total_impayee = 0;
                $total_ortc = 0;
                $total_remise = 0;
                $total_net = 0;

                while($data = mysqli_fetch_array($req1)) { 
                    // Calcul des totaux
                    $total_cons += $data['cons'];
                    $total_ht += $data['totalht'];
                    $total_tax += $data['tax'];
                    $total_ttc += $data['totalttc'];
                    $total_impayee += $data['impayee'];
                    $total_ortc += $data['ortc'];
                    $total_remise += $data['Pre'];
                    $total_net += $data['totalnet'];

                    // Récupération du nom de la commune
                    $RefCommune = $data['refcommune'];
                    $sql_commune = "SELECT commune FROM commune WHERE ref_com = $RefCommune";
                    $result_commune = executeQuery($linki, $sql_commune);
                    $commune = mysqli_fetch_assoc($result_commune);
                    $secteur = $commune ? htmlspecialchars($commune['commune']) : 'N/A';
                ?>
                    <tr>
                        <td><?php echo $secteur; ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['cons']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['totalht']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['tax']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['totalttc']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['impayee']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['ortc']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['Pre']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data['totalnet']); ?></td>
                    </tr>
                <?php } ?>
                <!-- Ligne des totaux -->
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_cons); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ht); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_tax); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ttc); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_impayee); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ortc); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_remise); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_net); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Deuxième tableau - Récapitulatif par ville -->
        <?php
        $sql2 = "SELECT 
                    SUM(cons) AS cons, 
                    SUM(totalht) AS totalht, 
                    SUM(tax) AS tax, 
                    SUM(totalttc) AS totalttc, 
                    SUM(ortc) AS ortc, 
                    SUM(impayee) AS impayee, 
                    SUM(Pre) AS Pre, 
                    SUM(totalnet) AS totalnet, 
                    RefLocalite, nserie, fannee, Tarif, st 
                FROM $tv_facturation 
                WHERE fannee = '$annee' 
                AND nserie = '$nserie' 
                AND Tarif = 10 
                AND st = 'E' 
                GROUP BY RefLocalite";
        $req2 = executeQuery($linki, $sql2);
        ?>

        <h2>RECAPITULATIF FACTURATION MT PAR VILLE <?php echo htmlspecialchars($nserie.'/'.$annee); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>VILLE</th>
                    <th>CONS</th>
                    <th>Montant THT</th>
                    <th>TCA</th>
                    <th>Montant TTC</th>
                    <th>IMPAYEE</th>
                    <th>ORTC</th>
                    <th>D_Remise</th>
                    <th>Montant NET</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Réinitialisation des totaux pour le deuxième tableau
                $total_cons = 0;
                $total_ht = 0;
                $total_tax = 0;
                $total_ttc = 0;
                $total_impayee = 0;
                $total_ortc = 0;
                $total_remise = 0;
                $total_net = 0;

                while($data2 = mysqli_fetch_array($req2)) { 
                    // Calcul des totaux
                    $total_cons += $data2['cons'];
                    $total_ht += $data2['totalht'];
                    $total_tax += $data2['tax'];
                    $total_ttc += $data2['totalttc'];
                    $total_impayee += $data2['impayee'];
                    $total_ortc += $data2['ortc'];
                    $total_remise += $data2['Pre'];
                    $total_net += $data2['totalnet'];

                    // Récupération du nom de la ville
                    $RefLocalite = $data2['RefLocalite'];
                    $sql_ville = "SELECT ville FROM ville WHERE refville = $RefLocalite";
                    $result_ville = executeQuery($linki, $sql_ville);
                    $ville = mysqli_fetch_assoc($result_ville);
                    $nom_ville = $ville ? htmlspecialchars($ville['ville']) : 'N/A';
                ?>
                    <tr>
                        <td><?php echo $nom_ville; ?></td>
                        <td class="number-cell"><?php echo formatNumber($data2['cons']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data2['totalht']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data2['tax']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data2['totalttc']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data2['impayee']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data2['ortc']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data2['Pre']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data2['totalnet']); ?></td>
                    </tr>
                <?php } ?>
                <!-- Ligne des totaux -->
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_cons); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ht); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_tax); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ttc); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_impayee); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_ortc); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_remise); ?></strong></td>
                    <td class="number-cell"><strong><?php echo formatNumber($total_net); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Troisième tableau - Facturation totale -->
        <?php
        $sql3 = "SELECT 
                    SUM(cons) AS cons, 
                    SUM(totalht) AS totalht, 
                    SUM(tax) AS tax, 
                    SUM(totalttc) AS totalttc, 
                    SUM(ortc) AS ortc, 
                    SUM(impayee) AS impayee, 
                    SUM(Pre) AS Pre, 
                    SUM(totalnet) AS totalnet 
                FROM $tv_facturation 
                WHERE fannee = '$annee' 
                AND nserie = '$nserie' 
                AND Tarif = 10 
                AND st = 'E'";
        $req3 = executeQuery($linki, $sql3);
        ?>

        <h2>FACTURATION MT TOTAL <?php echo htmlspecialchars($nserie.'/'.$annee); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>TOTAL</th>
                    <th>CONS</th>
                    <th>Montant THT</th>
                    <th>TCA</th>
                    <th>Montant TTC</th>
                    <th>IMPAYEE</th>
                    <th>ORTC</th>
                    <th>D_Remise</th>
                    <th>Montant NET</th>
                </tr>
            </thead>
            <tbody>
                <?php if($data3 = mysqli_fetch_array($req3)) { ?>
                    <tr>
                        <td>TOTAL GENERAL</td>
                        <td class="number-cell"><?php echo formatNumber($data3['cons']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data3['totalht']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data3['tax']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data3['totalttc']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data3['impayee']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data3['ortc']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data3['Pre']); ?></td>
                        <td class="number-cell"><?php echo formatNumber($data3['totalnet']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Pied de page -->
    <?php include_once('pied.php'); ?>

    <script>
// Configuration initiale et gestionnaire d'événements principal
document.addEventListener('DOMContentLoaded', function() {
    // Vérification des dépendances requises
    if (typeof Chart === 'undefined') {
        console.error('Chart.js n\'est pas chargé');
        return;
    }

    // Configuration du conteneur du graphique
    setupChartContainer();
    // Initialisation du graphique
    initializeChart();
});

// Fonction de configuration du conteneur
function setupChartContainer() {
    const container = document.querySelector('.chart-container');
    if (container) {
        container.style.cssText = `
            position: relative;
            height: 400px;
            background: #ffffff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        `;
    }
}

// Fonction de recherche dans les tableaux
function searchTable(query) {
    if (!query) {
        document.querySelectorAll('table tr').forEach(row => {
            row.style.display = '';
        });
        return;
    }

    query = query.toLowerCase().trim();
    const tables = document.getElementsByTagName('table');

    for (let table of tables) {
        const rows = table.getElementsByTagName('tr');
        rows[0].style.display = ''; // En-tête toujours visible

        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let found = false;

            for (let cell of cells) {
                if (cell.textContent.toLowerCase().includes(query)) {
                    found = true;
                    break;
                }
            }
            row.style.display = found ? '' : 'none';
        }
    }
}

// Fonction d'export PDF
function exportToPDF() {
    try {
        window.print();
    } catch (error) {
        console.error('Erreur export PDF:', error);
        alert('Erreur lors de l\'export PDF');
    }
}

// Fonction d'export Excel
function exportToExcel() {
    try {
        const wb = XLSX.utils.book_new();
        const tables = document.getElementsByTagName('table');
        const fileName = 'rapport_facturation_' + new Date().toISOString().split('T')[0] + '.xlsx';
        
        Array.from(tables).forEach((table, index) => {
            const ws = XLSX.utils.table_to_sheet(table);
            const colWidths = [];
            
            table.querySelectorAll('tr').forEach(row => {
                row.querySelectorAll('td, th').forEach((cell, colIndex) => {
                    const width = cell.textContent.length;
                    colWidths[colIndex] = Math.max(colWidths[colIndex] || 0, width);
                });
            });
            
            ws['!cols'] = colWidths.map(width => ({ width: Math.min(width + 2, 50) }));
            XLSX.utils.book_append_sheet(wb, ws, `Données_${index + 1}`);
        });
        
        XLSX.writeFile(wb, fileName);
    } catch (error) {
        console.error('Erreur export Excel:', error);
        alert('Erreur lors de l\'export Excel');
    }
}

// Fonction d'initialisation du graphique
function initializeChart() {
    try {
        const ctx = document.getElementById('consommationChart').getContext('2d');
        if (!ctx) {
            throw new Error('Contexte du canvas non disponible');
        }

        // Données du graphique
        const data = {
            labels: ['MUTSAMUDU', 'OUANI', 'BAMBOU', 'SIMA', 'DOMONI', 'KONI', 'MREMANI'],
            datasets: [{
                label: 'Consommation (kWh)',
                data: [5602, 1235, 206, 0, 334, 212, 0],
                backgroundColor: 'rgba(48, 113, 170, 0.8)',
                borderColor: 'rgba(48, 113, 170, 1)',
                borderWidth: 1,
                yAxisID: 'y-cons'
            }, {
                label: 'Montant TTC',
                data: [13784255, 676095, 2767775, 106090, 497655, 294271, 106090],
                backgroundColor: 'rgba(40, 167, 69, 0.8)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1,
                yAxisID: 'y-montant'
            }]
        };

        // Configuration du graphique
        const config = {
            type: 'bar',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 20,
                            font: { 
                                size: 12,
                                family: 'Arial'
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Consommation et Montant TTC par secteur',
                        padding: 20,
                        font: { 
                            size: 16,
                            weight: 'bold',
                            family: 'Arial'
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) label += ': ';
                                let value = context.parsed.y;
                                return label + new Intl.NumberFormat('fr-FR').format(value);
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
                            text: 'Consommation (kWh)',
                            font: {
                                weight: 'bold'
                            }
                        },
                        ticks: {
                            callback: value => new Intl.NumberFormat('fr-FR').format(value)
                        }
                    },
                    'y-montant': {
                        type: 'linear',
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Montant TTC',
                            font: {
                                weight: 'bold'
                            }
                        },
                        ticks: {
                            callback: value => new Intl.NumberFormat('fr-FR').format(value)
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                },
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                animation: {
                    duration: 1000
                }
            }
        };

        // Création du graphique
        new Chart(ctx, config);

    } catch (error) {
        console.error('Erreur lors de l\'initialisation du graphique:', error);
        document.querySelector('.chart-container').innerHTML = 
            `<div style="color: red; text-align: center; padding: 20px;">
                Erreur lors du chargement du graphique: ${error.message}
            </div>`;
    }
}

// Gestionnaire de redimensionnement
window.addEventListener('resize', function() {
    const chartInstance = Chart.getChart('consommationChart');
    if (chartInstance) {
        chartInstance.resize();
    }
});
</script>
</body>
</html>