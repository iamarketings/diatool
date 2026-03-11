<?php
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>D-IA Tool - LISTE </title>
</head>
<body>
<?php
require 'configuration.php';

// Vérification de la connexion
if (!isset($linki) || !$linki) {
    die("Erreur de connexion à la base de données: " . mysqli_connect_error());
}

// Sécurisation et récupération des paramètres
if (!isset($_REQUEST["dateB"]) || !isset($_REQUEST["agentv"])) {
    die("Paramètres manquants");
}

$date = mysqli_real_escape_string($linki, substr($_REQUEST["dateB"], 32));
$agent = mysqli_real_escape_string($linki, substr($_REQUEST["agentv"], 32));

// Première requête avec prepared statement
$stmt = mysqli_prepare($linki, "SELECT COUNT(*) FROM $tbl_paiement WHERE id_nom = ? AND date = ?");
if (!$stmt) {
    die("Erreur de préparation de la requête: " . mysqli_error($linki));
}

mysqli_stmt_bind_param($stmt, "ss", $agent, $date);
if (!mysqli_stmt_execute($stmt)) {
    die("Erreur d'exécution de la requête: " . mysqli_stmt_error($stmt));
}

$resultat = mysqli_stmt_get_result($stmt);
if (!$resultat) {
    die("Erreur de récupération du résultat: " . mysqli_error($linki));
}

$nb_total = mysqli_fetch_array($resultat)[0];

if ($nb_total == 0) {
    echo 'Aucune réponse trouvée';
} else {
    // Pagination
    if (!isset($_GET['debut'])) $_GET['debut'] = 0;
    $nb_affichage_par_page = 400;

    // Requête principale avec prepared statement
    $stmt_main = mysqli_prepare($linki, "SELECT * FROM $tbl_paiement WHERE id_nom = ? AND date = ? ORDER BY idp ASC LIMIT ? OFFSET ?");
    if (!$stmt_main) {
        die("Erreur de préparation de la requête principale: " . mysqli_error($linki));
    }

    mysqli_stmt_bind_param($stmt_main, "ssii", $agent, $date, $nb_affichage_par_page, $_GET['debut']);
    if (!mysqli_stmt_execute($stmt_main)) {
        die("Erreur d'exécution de la requête principale: " . mysqli_stmt_error($stmt_main));
    }

    $req = mysqli_stmt_get_result($stmt_main);
    if (!$req) {
        die("Erreur de récupération des résultats: " . mysqli_error($linki));
    }

    // Requête pour les totaux
    $sql_totaux = "SELECT 
        SUM(paiement) AS Paie, 
        SUM(ortc_dp) AS ortc_dp, 
        SUM(tax_dp) AS tax_dp, 
        SUM(totalht_dp) AS totalht_dp,
        id_nom,
        date,
        MAX(st) as st,
        MAX(nserie) as nserie
    FROM $tbl_paiement 
    WHERE id_nom = ? AND date = ?
    GROUP BY id_nom, date";

    $stmt_totaux = mysqli_prepare($linki, $sql_totaux);
    if (!$stmt_totaux) {
        die("Erreur de préparation de la requête des totaux: " . mysqli_error($linki));
    }

    mysqli_stmt_bind_param($stmt_totaux, "ss", $agent, $date);
    if (!mysqli_stmt_execute($stmt_totaux)) {
        die("Erreur d'exécution des totaux: " . mysqli_stmt_error($stmt_totaux));
    }

    $reqt = mysqli_stmt_get_result($stmt_totaux);
    if (!$reqt) {
        die("Erreur de récupération des totaux: " . mysqli_error($linki));
    }

    // Requête pour les paiements électriques
    $stmt_elec = mysqli_prepare($linki, "SELECT SUM(paiement) AS PaieE FROM $tbl_paiement WHERE st = 'E' AND id_nom = ? AND date = ?");
    if (!$stmt_elec) {
        die("Erreur de préparation de la requête électrique: " . mysqli_error($linki));
    }

    mysqli_stmt_bind_param($stmt_elec, "ss", $agent, $date);
    if (!mysqli_stmt_execute($stmt_elec)) {
        die("Erreur d'exécution électrique: " . mysqli_stmt_error($stmt_elec));
    }

    $reqtE = mysqli_stmt_get_result($stmt_elec);
    if (!$reqtE) {
        die("Erreur de récupération électrique: " . mysqli_error($linki));
    }

    $datatE = mysqli_fetch_array($reqtE);
    ?>

    <!-- Premier tableau - Résumé -->
    <table width="100%" border="1" align="center" cellpadding="3" cellspacing="1" bgcolor="#CCCCCC">
        <tr bgcolor="#3071AA">
            <td width="10%" align="center"><font color="#FFFFFF" size="4"><strong>AGENT (VENDEUR)</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF" size="4"><strong>DATE</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>TOTAL</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>MONTANT ELEC</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>TOTAL ortc</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>TOTAL tax</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>TOTAL M S ortc/tax</strong></font></td>
        </tr>
        <?php
        while($datat = mysqli_fetch_array($reqt)){
            $PE = strrev(chunk_split(strrev($datatE['PaieE']), 3, " "));
            $P = strrev(chunk_split(strrev($datat['Paie']), 3, " "));
            $P1 = strrev(chunk_split(strrev($datat['ortc_dp']), 3, " "));
            $P2 = $datatE['PaieE'] - $datat['ortc_dp'];
            $tax_dp = round(0.03 * $P2, 0);
            $P3 = $datatE['PaieE'] - $datat['ortc_dp'] - $tax_dp;
        ?>
        <tr>
            <td align="center" bgcolor="#FFFFFF"><?php echo htmlspecialchars($datat['id_nom']); ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo htmlspecialchars($datat['date']); ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $P; ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $PE; ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $P1; ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $tax_dp; ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $P3; ?></td>
        </tr>
        <?php } ?>
    </table>

    <p>&nbsp;</p>

    <!-- Deuxième tableau - Détails -->
    <table width="100%" border="1" align="center" cellpadding="3" cellspacing="1" bgcolor="#CCCCCC">
        <tr bgcolor="#3071AA">
            <td width="10%" align="center"><font color="#FFFFFF" size="4"><strong>ID Client</strong></font></td>
            <td width="14%" align="center"><font color="#FFFFFF" size="4"><strong>N facture</strong></font></td>
            <td width="18%" align="center"><font color="#FFFFFF" size="3"><strong>Raison sociale</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>N Reçu</strong></font></td>
            <td width="13%" align="center"><font color="#FFFFFF"><strong>Montant</strong></font></td>
            <td width="10%" align="center"><font color="#FFFFFF"><strong>Payé</strong></font></td>
            <td width="7%" align="center"><font color="#FFFFFF"><strong>ORTC</strong></font></td>
            <td width="7%" align="center"><font color="#FFFFFF"><strong>TAX</strong></font></td>
            <td width="10%" align="center"><font color="#FFFFFF"><strong>M.Fact</strong></font></td>
        </tr>
        <?php
        while($data = mysqli_fetch_array($req)) {
        ?>
        <tr>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['id']); ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['nfacture']); ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['Nomclient']); ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['nrecu']); ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['montant']); ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo strrev(chunk_split(strrev($data['paiement']), 3, " ")); ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['ortc_dp']); ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['tax_dp']); ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo strrev(chunk_split(strrev($data['totalht_dp']), 3, " ")); ?></em></td>
        </tr>
        <?php } ?>
    </table>

    <?php
    // Libération des résultats
    mysqli_free_result($req);
    mysqli_free_result($reqt);
    mysqli_free_result($reqtE);
    mysqli_free_result($resultat);
}

// Fermeture de la connexion
mysqli_close($linki);
?>

<p>&nbsp;</p>
<p>&nbsp;</p>
</body>
</html>