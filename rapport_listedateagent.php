<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclusion des fichiers requis
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';
?>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rapport des paiements</title>
    <style>
        .error { color: red; padding: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #3071AA; color: white; }
        td, th { padding: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body>
<?php
require 'bienvenue.php';
require 'configuration.php';

// Vérification de la connexion
if (!isset($linki) || !$linki) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}

// Vérification des paramètres
if (!isset($_POST['dateB']) || !isset($_POST['agentv'])) {
    die('<p class="error">Les paramètres date et agent sont requis</p>');
}

$date = mysqli_real_escape_string($linki, trim($_POST['dateB']));
$agent = mysqli_real_escape_string($linki, trim($_POST['agentv']));

// Vérification que la table existe
$check_table = mysqli_query($linki, "SHOW TABLES LIKE '$tbl_paiement'");
if (!$check_table || mysqli_num_rows($check_table) === 0) {
    die("La table $tbl_paiement n'existe pas");
}

// Requête de comptage
$sql_count = "SELECT COUNT(*) FROM $tbl_paiement WHERE id_nom = ? AND date = ?";
$stmt_count = mysqli_prepare($linki, $sql_count);
if (!$stmt_count) {
    die("Erreur de préparation (comptage) : " . mysqli_error($linki));
}

mysqli_stmt_bind_param($stmt_count, "ss", $agent, $date);
if (!mysqli_stmt_execute($stmt_count)) {
    die("Erreur d'exécution (comptage) : " . mysqli_stmt_error($stmt_count));
}

$count_result = mysqli_stmt_get_result($stmt_count);
if (!$count_result) {
    die("Erreur de récupération (comptage) : " . mysqli_error($linki));
}

$nb_total = mysqli_fetch_array($count_result)[0];

if ($nb_total == 0) {
    echo '<p class="error">Aucune réponse trouvée</p>';
} else {
    // Pagination
    if (!isset($_GET['debut'])) $_GET['debut'] = 0;
    $nb_affichage_par_page = 400;
    
    // Bouton d'impression
    ?>
    <p>
        <a href="rapport_listedateagentimp.php?dateB=<?php echo md5(microtime()).$date;?>&agentv=<?php echo md5(microtime()).$agent;?>" target="_blank">
            <img src="images/imprimante.png" width="50" height="30" alt="Imprimer">
        </a>
    </p>
    
    <?php
    // Requête principale pour les données détaillées
    $sql_main = "SELECT * FROM $tbl_paiement WHERE id_nom = ? AND date = ? ORDER BY idp ASC LIMIT ? OFFSET ?";
    $stmt_main = mysqli_prepare($linki, $sql_main);
    if (!$stmt_main) {
        die("Erreur de préparation (principale) : " . mysqli_error($linki));
    }

    mysqli_stmt_bind_param($stmt_main, "ssii", $agent, $date, $nb_affichage_par_page, $_GET['debut']);
    if (!mysqli_stmt_execute($stmt_main)) {
        die("Erreur d'exécution (principale) : " . mysqli_stmt_error($stmt_main));
    }

    $req = mysqli_stmt_get_result($stmt_main);
    if (!$req) {
        die("Erreur de récupération (principale) : " . mysqli_error($linki));
    }

// Requête pour les totaux avec toutes les options
$sql_totaux = "SELECT 
    SUM(paiement) AS Paie, 
    SUM(ortc_dp) AS ortc_dp, 
    SUM(tax_dp) AS tax_dp, 
    SUM(totalht_dp) AS totalht_dp,
    id_nom,
    date,
    MAX(st) as st,         -- Garde la dernière valeur de st
    MAX(nserie) as nserie, -- Garde la dernière valeur de nserie
    COUNT(*) as total_records,
    MIN(st) as min_st,     -- Premier statut
    MAX(paiement) as max_paiement,
    MIN(paiement) as min_paiement,
    GROUP_CONCAT(DISTINCT st) as all_statuses,  -- Liste tous les statuts uniques
    AVG(paiement) as avg_paiement,
    SUM(CASE WHEN st = 'E' THEN paiement ELSE 0 END) as total_electricite,
    SUM(CASE WHEN st = 'S' THEN paiement ELSE 0 END) as total_rembourse
FROM $tbl_paiement 
WHERE id_nom = ? AND date = ? 
GROUP BY id_nom, date";

$stmt_totaux = mysqli_prepare($linki, $sql_totaux);
if (!$stmt_totaux) {
    die("Erreur de préparation (totaux) : " . mysqli_error($linki));
}

mysqli_stmt_bind_param($stmt_totaux, "ss", $agent, $date);
if (!mysqli_stmt_execute($stmt_totaux)) {
    die("Erreur d'exécution (totaux) : " . mysqli_stmt_error($stmt_totaux));
}

$reqt = mysqli_stmt_get_result($stmt_totaux);
if (!$reqt) {
    die("Erreur de récupération (totaux) : " . mysqli_error($linki));
}

    // Requête pour les paiements électriques
    $sql_elec = "SELECT SUM(paiement) AS PaieE FROM $tbl_paiement WHERE st = 'E' AND id_nom = ? AND date = ?";
    $stmt_elec = mysqli_prepare($linki, $sql_elec);
    if (!$stmt_elec) {
        die("Erreur de préparation (électricité) : " . mysqli_error($linki));
    }

    mysqli_stmt_bind_param($stmt_elec, "ss", $agent, $date);
    if (!mysqli_stmt_execute($stmt_elec)) {
        die("Erreur d'exécution (électricité) : " . mysqli_stmt_error($stmt_elec));
    }

    $reqtE = mysqli_stmt_get_result($stmt_elec);
    if (!$reqtE) {
        die("Erreur de récupération (électricité) : " . mysqli_error($linki));
    }

    $datatE = mysqli_fetch_array($reqtE);
    ?>

    <!-- Premier tableau - Résumé -->
    <table>
        <tr>
            <th>AGENT (VENDEUR)</th>
            <th>DATE</th>
            <th>TOTAL</th>
            <th>MONTANT ELEC</th>
            <th>TOTAL ORTC</th>
            <th>TOTAL TAX</th>
            <th>TOTAL ELC S ORTC/TAX</th>
        </tr>
        <?php
        while($datat = mysqli_fetch_array($reqt)) {
            $P2 = $datatE['PaieE'] - $datat['ortc_dp'];
            $tax_dp = round(0.03 * ($P2), 0);
            $P3 = $datatE['PaieE'] - $datat['ortc_dp'] - $tax_dp;
        ?>
        <tr>
            <td align="center"><?php echo htmlspecialchars($datat['id_nom']); ?></td>
            <td align="center"><?php echo htmlspecialchars($datat['date']); ?></td>
            <td align="right"><?php echo number_format($datat['Paie'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($datatE['PaieE'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($datat['ortc_dp'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($tax_dp, 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($P3, 0, ',', ' '); ?></td>
        </tr>
        <?php
        }
        ?>
    </table>

    <p>&nbsp;</p>

    <!-- Statistiques -->
    <div style="width: 80%; margin: 20px auto;">
        <div style="background-color: #3071AA; color: white; padding: 10px; text-align: center;">
            Récapitulatif des Factures
        </div>
        <table>
            <tr>
                <th>Catégorie</th>
                <th>Nombre de Factures</th>
                <th>Montant Total</th>
            </tr>
            <?php
            $sql_stats = "SELECT 
                CASE 
                    WHEN st = 'E' THEN 'Électricité'
                    WHEN st = 'S' THEN 'Facture remboursée'
                    ELSE 'Non catégorisé'
                END as categorie,
                COUNT(*) as nombre,
                SUM(paiement) as total
                FROM $tbl_paiement 
                WHERE id_nom = ? AND date = ?
                GROUP BY st
                ORDER BY st DESC";

            $stmt_stats = mysqli_prepare($linki, $sql_stats);
            if (!$stmt_stats) {
                die("Erreur de préparation (stats) : " . mysqli_error($linki));
            }

            mysqli_stmt_bind_param($stmt_stats, "ss", $agent, $date);
            if (!mysqli_stmt_execute($stmt_stats)) {
                die("Erreur d'exécution (stats) : " . mysqli_stmt_error($stmt_stats));
            }

            $req_stats = mysqli_stmt_get_result($stmt_stats);
            if (!$req_stats) {
                die("Erreur de récupération (stats) : " . mysqli_error($linki));
            }

            while($stats = mysqli_fetch_array($req_stats)) {
                $backgroundColor = $stats['categorie'] == 'Électricité' ? '#E8F4FE' : '#FFFFFF';
            ?>
            <tr style="background-color: <?php echo $backgroundColor; ?>">
                <td align="center"><?php echo htmlspecialchars($stats['categorie']); ?></td>
                <td align="center"><?php echo $stats['nombre']; ?></td>
                <td align="right"><?php echo number_format($stats['total'], 0, ',', ' '); ?> KMF</td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <!-- Tableau principal des détails -->
    <table>
        <tr>
            <th>ID Client</th>
            <th>N facture</th>
            <th>Raison sociale</th>
            <th>N Reçu</th>
            <th>Montant</th>
            <th>Payé</th>
            <th>ORTC</th>
            <th>TAX</th>
            <th>M.Fact</th>
        </tr>
        <?php
        // Calcul des totaux
        $sql_totals = "SELECT 
            SUM(montant) as total_montant,
            SUM(paiement) as total_paye,
            SUM(ortc_dp) as total_ortc,
            SUM(tax_dp) as total_tax,
            SUM(totalht_dp) as total_mfact
        FROM $tbl_paiement 
        WHERE id_nom = ? AND date = ?";

        $stmt_totals = mysqli_prepare($linki, $sql_totals);
        if (!$stmt_totals) {
            die("Erreur de préparation (totaux finaux) : " . mysqli_error($linki));
        }

        mysqli_stmt_bind_param($stmt_totals, "ss", $agent, $date);
        if (!mysqli_stmt_execute($stmt_totals)) {
            die("Erreur d'exécution (totaux finaux) : " . mysqli_stmt_error($stmt_totals));
        }

        $result_totals = mysqli_stmt_get_result($stmt_totals);
        if (!$result_totals) {
            die("Erreur de récupération (totaux finaux) : " . mysqli_error($linki));
        }

        $totals = mysqli_fetch_array($result_totals);

        while($data = mysqli_fetch_array($req)) {
            $bgColor = ($data['st'] != 'E') ? "#FFF8F8" : "#FFFFFF";
        ?>
        <tr style="background-color: <?php echo $bgColor; ?>">
            <td align="center"><?php echo htmlspecialchars($data['id']); ?></td>
            <td align="center"><?php echo htmlspecialchars($data['nfacture']); ?></td>
            <td align="left" style="padding-left: 5px;"><?php echo htmlspecialchars($data['Nomclient']); ?></td>
            <td align="center">
                <a href="paiement_billimp.php?idp=<?php echo md5(microtime()).$data['idp']; ?>" target="_blank">
                    <?php echo htmlspecialchars($data['nrecu']); ?>
                </a>
            </td>
            <td align="right"><?php echo number_format($data['montant'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($data['paiement'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($data['ortc_dp'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($data['tax_dp'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($data['totalht_dp'], 0, ',', ' '); ?></td>
        </tr>
        <?php } ?>

  <!-- Ligne des totaux -->
  <tr style="background-color: #E0E0E0; font-weight: bold;">
            <td colspan="4" align="right">TOTAUX :</td>
            <td align="right"><?php echo number_format($totals['total_montant'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($totals['total_paye'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($totals['total_ortc'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($totals['total_tax'], 0, ',', ' '); ?></td>
            <td align="right"><?php echo number_format($totals['total_mfact'], 0, ',', ' '); ?></td>
        </tr>
    </table>

    <?php
    // Pagination
    echo '<span class="gras">'.barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 10).'</span>';

    // Libération des résultats dans l'ordre inverse de leur création
    mysqli_free_result($result_totals);
    mysqli_free_result($req);
    mysqli_free_result($reqt);
    mysqli_free_result($reqtE);
    mysqli_free_result($req_stats);
    mysqli_free_result($count_result);
}

// Fermeture de la connexion
mysqli_close($linki);
?>

</body>
</html>