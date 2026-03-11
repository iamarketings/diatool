<?php
require 'session.php';
require 'fonction.php';
require 'configuration.php';

// Vérification des variables requises
if (!isset($annee) || !isset($anneec) || !isset($nserie) || !isset($tv_facturation)) {
    die("Erreur: Variables manquantes");
}

// Fonction de sécurisation des entrées
function secure_input($var) {
    global $linki;
    return mysqli_real_escape_string($linki, $var);
}

// Sécurisation des variables
$annee = secure_input($annee);
$anneec = secure_input($anneec);
$nserie = secure_input($nserie);

// Sous-requête de base pour le filtrage des données
$base_subquery = "SELECT * FROM $tv_facturation WHERE fannee = '$annee' AND nserie = '$nserie' AND Tarif != 10 AND st = 'E'";
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Récapitulatif Facturation</title>
    
    <!-- Inclusion des bibliothèques JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .content-wrapper {
            flex: 1 0 auto;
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

        .number-cell {
            text-align: right;
            font-family: monospace;
            padding-right: 15px;
        }

        /* Styles des contrôles */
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
        
        .search-box {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 250px;
            font-size: 14px;
        }

        /* Style du conteneur de graphique */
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

        /* Styles d'impression */
        @media print {
            .controls, .no-print { 
                display: none; 
            }
            body { 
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
        <div class="controls">
            <input type="text" class="search-box" placeholder="Rechercher..." onkeyup="searchTable(this.value)">
            <div>
                <button class="btn btn-print" onclick="window.print()">Imprimer</button>
                <button class="btn btn-export" onclick="exportToExcel()">Export Excel</button>
                <button class="btn btn-export" onclick="window.print()">Export PDF</button>
            </div>
        </div>

        <div class="chart-container">
            <canvas id="consommationChart"></canvas>
        </div>
        <?php
// ===== TABLEAU 1 : FACTURATION PAR SECTEUR =====
$sql = "SELECT 
    SUM(cons) AS cons, 
    SUM(totalht) AS totalht, 
    SUM(tax) AS tax, 
    SUM(totalttc) AS totalttc, 
    SUM(ortc) AS ortc, 
    SUM(impayee) AS impayee, 
    SUM(Pre) AS Pre, 
    SUM(totalnet) AS totalnet, 
    refcommune
    FROM ($base_subquery) AS filtered_data 
    GROUP BY refcommune";

$req = mysqli_query($linki, $sql);
if (!$req) {
    die("Erreur dans la requête : " . mysqli_error($linki));
}
?>

<h2><p align="center">RECAPITULATIF FACTURATION BT PAR SECTEUR <?php echo htmlspecialchars($nserie.'/'.$anneec); ?></p></h2>

<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
    <tr bgcolor="#3071AA">
        <td width="15%" align="center"><strong><font color="#FFFFFF" size="4">SECTEUR</font></strong></td>
        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
        <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
        <td width="11%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
        <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
        <td width="12%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
        <td width="10%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
        <td width="11%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
        <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant NET</strong></font></td>
    </tr>

<?php
while($data = mysqli_fetch_array($req)) {
    $RefCommune = secure_input($data['refcommune']);
    $sql3 = "SELECT commune FROM commune WHERE ref_com = $RefCommune";
    $result3 = mysqli_query($linki, $sql3);
    $secteur = '';
    if ($row3 = mysqli_fetch_assoc($result3)) {
        $secteur = htmlspecialchars($row3['commune']);
    }
?>
    <tr>
        <td bgcolor="#FFFFFF"><em><?php echo $secteur; ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data['cons'], 0, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data['totalht'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data['tax'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data['totalttc'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><?php echo number_format($data['impayee'], 2, ',', ' '); ?></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data['ortc'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data['Pre'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data['totalnet'], 2, ',', ' '); ?></em></td>
    </tr>
<?php
}
?>
</table>

<p>&nbsp;</p>

<?php
// ===== TABLEAU 2 : FACTURATION PAR VILLE =====
$sql2 = "SELECT 
    SUM(cons) AS cons, 
    SUM(totalht) AS totalht, 
    SUM(tax) AS tax, 
    SUM(totalttc) AS totalttc, 
    SUM(ortc) AS ortc, 
    SUM(impayee) AS impayee, 
    SUM(Pre) AS Pre, 
    SUM(totalnet) AS totalnet, 
    RefLocalite
    FROM ($base_subquery) AS filtered_data 
    GROUP BY RefLocalite";

$req2 = mysqli_query($linki, $sql2);
if (!$req2) {
    die("Erreur dans la requête : " . mysqli_error($linki));
}
?>

<h2><p align="center">RECAPITULATIF FACTURATION BT PAR VILLE <?php echo htmlspecialchars($nserie.'/'.$anneec); ?></p></h2>

<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
    <tr bgcolor="#3071AA">
        <td width="15%" align="center"><strong><font color="#FFFFFF" size="4">VILLE</font></strong></td>
        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
        <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
        <td width="11%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
        <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
        <td width="12%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
        <td width="10%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
        <td width="11%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
        <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant NET</strong></font></td>
    </tr>

<?php
while($data2 = mysqli_fetch_array($req2)) {
    $RefLocalite = secure_input($data2['RefLocalite']);
    $sql32 = "SELECT ville FROM ville WHERE refville = $RefLocalite";
    $result32 = mysqli_query($linki, $sql32);
    $ville = '';
    if ($row32 = mysqli_fetch_assoc($result32)) {
        $ville = htmlspecialchars($row32['ville']);
    }
?>
    <tr>
        <td bgcolor="#FFFFFF"><em><?php echo $ville; ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data2['cons'], 0, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data2['totalht'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data2['tax'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data2['totalttc'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><?php echo number_format($data2['impayee'], 2, ',', ' '); ?></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data2['ortc'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data2['Pre'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data2['totalnet'], 2, ',', ' '); ?></em></td>
    </tr>
<?php
}
?>
</table>
<?php
// ===== TABLEAU 3 : FACTURATION TOTALE =====
$base_subquery_total = str_replace("'$annee'", "'$anneec'", $base_subquery);
$sql3 = "SELECT 
    SUM(cons) AS cons, 
    SUM(totalht) AS totalht, 
    SUM(tax) AS tax, 
    SUM(totalttc) AS totalttc, 
    SUM(ortc) AS ortc, 
    SUM(impayee) AS impayee, 
    SUM(Pre) AS Pre, 
    SUM(totalnet) AS totalnet
    FROM ($base_subquery_total) AS filtered_data";

$req3 = mysqli_query($linki, $sql3);
if (!$req3) {
    die("Erreur dans la requête : " . mysqli_error($linki));
}
?>

<h2><p align="center">FACTURATION BT TOTAL <?php echo htmlspecialchars($nserie.'/'.$anneec); ?></p></h2>

<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
    <tr bgcolor="#3071AA">
        <td width="15%" align="center">&nbsp;</td>
        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
        <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
        <td width="11%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
        <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
        <td width="12%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
        <td width="10%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
        <td width="11%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
        <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant NET</strong></font></td>
    </tr>

<?php
while($data3 = mysqli_fetch_array($req3)) {
?>
    <tr>
        <td bgcolor="#FFFFFF">&nbsp;</td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data3['cons'], 0, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data3['totalht'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data3['tax'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data3['totalttc'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><?php echo number_format($data3['impayee'], 2, ',', ' '); ?></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data3['ortc'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data3['Pre'], 2, ',', ' '); ?></em></td>
        <td align="center" bgcolor="#FFFFFF" class="number-cell"><em><?php echo number_format($data3['totalnet'], 2, ',', ' '); ?></em></td>
    </tr>
<?php
}
?>
</table>

<script>
// Initialisation du graphique lors du chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    initializeChart();
});

function initializeChart() {
    const ctx = document.getElementById('consommationChart').getContext('2d');
    
    // Configuration du graphique avec les données PHP
    const data = {
        labels: [<?php 
            $req = mysqli_query($linki, $sql);
            $labels = [];
            while($data = mysqli_fetch_array($req)) {
                $RefCommune = secure_input($data['refcommune']);
                $sql3 = "SELECT commune FROM commune WHERE ref_com = $RefCommune";
                $result3 = mysqli_query($linki, $sql3);
                if ($row3 = mysqli_fetch_assoc($result3)) {
                    $labels[] = "'" . addslashes($row3['commune']) . "'";
                }
            }
            echo implode(',', $labels);
        ?>],
        datasets: [{
            label: 'Consommation (kWh)',
            data: [<?php 
                $req = mysqli_query($linki, $sql);
                $consData = [];
                while($data = mysqli_fetch_array($req)) {
                    $consData[] = $data['cons'];
                }
                echo implode(',', $consData);
            ?>],
            backgroundColor: 'rgba(48, 113, 170, 0.8)',
            borderColor: 'rgba(48, 113, 170, 1)',
            yAxisID: 'y-cons'
        }, {
            label: 'Montant TTC',
            data: [<?php 
                $req = mysqli_query($linki, $sql);
                $ttcData = [];
                while($data = mysqli_fetch_array($req)) {
                    $ttcData[] = $data['totalttc'];
                }
                echo implode(',', $ttcData);
            ?>],
            backgroundColor: 'rgba(40, 167, 69, 0.8)',
            borderColor: 'rgba(40, 167, 69, 1)',
            yAxisID: 'y-montant'
        }]
    };

    // Configuration complète du graphique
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
                    title: { display: true, text: 'Consommation (kWh)' }
                },
                'y-montant': {
                    type: 'linear',
                    position: 'right',
                    title: { display: true, text: 'Montant TTC' },
                    grid: { drawOnChartArea: false }
                }
            }
        }
    });
}

// Fonction de recherche dans les tableaux
function searchTable(query) {
    query = query.toLowerCase().trim();
    document.querySelectorAll('table tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
}

// Fonction d'export vers Excel
function exportToExcel() {
    const wb = XLSX.utils.book_new();
    document.querySelectorAll('table').forEach((table, index) => {
        const ws = XLSX.utils.table_to_sheet(table);
        XLSX.utils.book_append_sheet(wb, ws, `Données_${index + 1}`);
    });
    XLSX.writeFile(wb, `rapport_facturation_${new Date().toISOString().split('T')[0]}.xlsx`);
}
</script>

<footer>
    <?php 
    // Fermeture de la connexion à la base de données
    if (isset($linki)) {
        mysqli_close($linki);
    }
    include_once('pied.php'); 
    ?>
</footer>

</div>
</body>
</html>