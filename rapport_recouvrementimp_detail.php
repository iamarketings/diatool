<?php
// Inclusion des fichiers requis
require 'session.php';
require 'fonction.php';
require 'configuration.php';

// Amélioration de la récupération des paramètres
$nserie1 = isset($_REQUEST["ns"]) ? trim(substr($_REQUEST["ns"], 32)) : '';
$annee1rp = isset($_REQUEST["an"]) ? trim(substr($_REQUEST["an"], 32)) : '';

// Vérification que les variables essentielles sont définies
if (!isset($tv_facturation) || !isset($tbl_paiement)) {
    die("Erreur: Variables de tables non définies dans configuration.php");
}

// Fonction pour exécuter une requête SQL en toute sécurité
function executer_requete($connexion, $requete) {
    $resultat = mysqli_query($connexion, $requete);
    if (!$resultat) {
        echo "<div class='erreur'>Erreur MySQL: " . mysqli_error($connexion) . "</div>";
        echo "<div class='debug'>Requête: " . $requete . "</div>";
    }
    return $resultat;
}

// Fonction pour formater les montants
function formater_montant($montant) {
    return number_format($montant, 2, ',', ' ');
}
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Récapitulatif de recouvrement</title>
<style>
    .erreur {
        color: red;
        font-weight: bold;
        padding: 5px;
        margin: 5px;
        border: 1px solid red;
        background-color: #ffeeee;
    }
    .debug {
        color: #666;
        font-size: 12px;
        padding: 5px;
        margin: 5px;
        border: 1px solid #ccc;
        background-color: #f8f8f8;
        display: none; /* Commentez cette ligne pour afficher les informations de débogage */
    }
    table {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 20px;
    }
    th, td {
        padding: 8px;
        text-align: center;
    }
    th {
        background-color: #3071AA;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    .section-header {
        text-align: center;
        margin: 20px 0;
        font-size: 18px;
        font-weight: bold;
    }
    .sous-section {
        background-color: #CC0000;
        color: white;
    }
</style>
</head>

<body>
<?php
// Vérification des paramètres
if (empty($nserie1) || empty($annee1rp)) {
    echo "<div class='erreur'>Erreur: Paramètres de série ou d'année manquants.</div>";
}
?>

<h2 class="section-header">RÉCAPITULATIF RECOUVREMENT PAR SECTEUR <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête optimisée avec jointure au lieu de sous-requête
// Correction pour ONLY_FULL_GROUP_BY : MAX() pour les colonnes non agrégées
$sql = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
        SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
        SUM(f.report) AS report, f.refcommune
        FROM $tv_facturation f 
        LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
        WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL
        GROUP BY f.refcommune";

// Préparation de la requête avec des paramètres liés
$stmt = mysqli_prepare($linki, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt);
    $req = mysqli_stmt_get_result($stmt);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr>
        <th width="15%">SECTEUR</th>
        <th width="9%">Nb client</th>
        <th width="9%">Montant TTC</th>
        <th width="10%">ORTC</th>
        <th width="10%">IMPAYEE</th>
        <th width="10%">D_Remise</th>
        <th width="10%">TT NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req && mysqli_num_rows($req) > 0) {
        while ($data = mysqli_fetch_array($req)) {
            // Requête pour récupérer le nom du secteur
            $RefCommune = $data['refcommune'];
            $sql3 = "SELECT commune FROM commune WHERE ref_com = ?";
            $stmt3 = mysqli_prepare($linki, $sql3);
            mysqli_stmt_bind_param($stmt3, "i", $RefCommune);
            mysqli_stmt_execute($stmt3);
            $result3 = mysqli_stmt_get_result($stmt3);
            $secteur = '';
            if ($row3 = mysqli_fetch_assoc($result3)) {
                $secteur = $row3['commune'];
            }
            ?>
            <tr>
                <td><em><?php echo htmlspecialchars($secteur); ?></em></td>
                <td align="center"><em><?php echo $data['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data['totalttc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data['ortc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">RECAPITULATIF RECOUVREMENT PAR VILLE <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour le récapitulatif par ville
// Correction pour ONLY_FULL_GROUP_BY : suppression des colonnes non agrégées qui ne sont pas dans GROUP BY
$sql2 = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
         SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
         SUM(f.report) AS report, f.RefLocalite
         FROM $tv_facturation f 
         LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
         WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL
         GROUP BY f.RefLocalite";

$stmt2 = mysqli_prepare($linki, $sql2);
if ($stmt2) {
    mysqli_stmt_bind_param($stmt2, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt2);
    $req2 = mysqli_stmt_get_result($stmt2);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req2 = false;
}
?>
<table border="1" cellpadding="1" cellspacing="0">
    <tr>
        <th width="15%" bgcolor="#FF00FF">Ville</th>
        <th width="9%" bgcolor="#FF00FF">Nb client</th>
        <th width="9%" bgcolor="#FF00FF">Montant TTC</th>
        <th width="10%" bgcolor="#FF00FF">IMPAYEE</th>
        <th width="10%" bgcolor="#FF00FF">ORTC</th>
        <th width="10%" bgcolor="#FF00FF">D_Remise</th>
        <th width="10%" bgcolor="#FF00FF">Montant NET</th>
        <th width="9%" bgcolor="#FF00FF">A RECOUVRER</th>
    </tr>
    <?php
    if ($req2 && mysqli_num_rows($req2) > 0) {
        while ($data2 = mysqli_fetch_array($req2)) {
            // Requête pour récupérer le nom de la ville
            $RefLocalite = $data2['RefLocalite'];
            $sql32 = "SELECT ville FROM ville WHERE refville = ?";
            $stmt32 = mysqli_prepare($linki, $sql32);
            mysqli_stmt_bind_param($stmt32, "i", $RefLocalite);
            mysqli_stmt_execute($stmt32);
            $result32 = mysqli_stmt_get_result($stmt32);
            $ville = '';
            if ($row32 = mysqli_fetch_assoc($result32)) {
                $ville = $row32['ville'];
            }
            ?>
            <tr>
                <td><em><?php echo htmlspecialchars($ville); ?></em></td>
                <td align="center"><em><?php echo $data2['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data2['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data2['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data2['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data2['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data2['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data2['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">TOTAL A RECOUVRER DES MOSQUEES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les mosquées
// Correction pour ONLY_FULL_GROUP_BY : suppression des champs non agrégés non nécessaires
$sql_mosq = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
             SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
             SUM(f.report) AS report
             FROM $tv_facturation f 
             LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
             WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
             AND f.Tarif = 3";

$stmt_mosq = mysqli_prepare($linki, $sql_mosq);
if ($stmt_mosq) {
    mysqli_stmt_bind_param($stmt_mosq, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_mosq);
    $req_mosq = mysqli_stmt_get_result($stmt_mosq);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_mosq = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_mosq && mysqli_num_rows($req_mosq) > 0) {
        while ($data_mosq = mysqli_fetch_array($req_mosq)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_mosq['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_mosq['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">TOTAL A RECOUVRER DES AGENTS & RETRAITES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les agents et retraités
// Correction pour ONLY_FULL_GROUP_BY
$sql_agents = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
               SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
               SUM(f.report) AS report
               FROM $tv_facturation f 
               LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
               WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
               AND (f.Tarif = 6 OR f.Tarif = 7 OR f.Tarif = 8 OR f.Tarif = 9 OR f.Tarif = 11)";

$stmt_agents = mysqli_prepare($linki, $sql_agents);
if ($stmt_agents) {
    mysqli_stmt_bind_param($stmt_agents, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_agents);
    $req_agents = mysqli_stmt_get_result($stmt_agents);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_agents = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_agents && mysqli_num_rows($req_agents) > 0) {
        while ($data_agents = mysqli_fetch_array($req_agents)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_agents['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_agents['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_agents['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_agents['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_agents['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_agents['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_agents['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>
<h2 class="section-header">TOTAL DES TRIPHASES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les triphases
// Correction pour ONLY_FULL_GROUP_BY
$sql_tri = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
            SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
            SUM(f.report) AS report
            FROM $tv_facturation f 
            LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
            WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
            AND (f.Tarif = 1 OR f.Tarif = 5 OR f.Tarif = 12)";

$stmt_tri = mysqli_prepare($linki, $sql_tri);
if ($stmt_tri) {
    mysqli_stmt_bind_param($stmt_tri, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_tri);
    $req_tri = mysqli_stmt_get_result($stmt_tri);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_tri = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_tri && mysqli_num_rows($req_tri) > 0) {
        while ($data_tri = mysqli_fetch_array($req_tri)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_tri['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_tri['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_tri['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_tri['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_tri['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_tri['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_tri['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">TOTAL A RECOUVRER DES BASES TENSION - MONOPHASE <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les bases tension - monophase
// Correction pour ONLY_FULL_GROUP_BY
$sql_mono = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
             SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
             SUM(f.report) AS report
             FROM $tv_facturation f 
             LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
             WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
             AND (f.Tarif = 2 OR f.Tarif = 4)";

$stmt_mono = mysqli_prepare($linki, $sql_mono);
if ($stmt_mono) {
    mysqli_stmt_bind_param($stmt_mono, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_mono);
    $req_mono = mysqli_stmt_get_result($stmt_mono);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_mono = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_mono && mysqli_num_rows($req_mono) > 0) {
        while ($data_mono = mysqli_fetch_array($req_mono)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_mono['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mono['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_mono['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_mono['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mono['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mono['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mono['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">TOTAL A RECOUVRER DES MOYENS TENSION <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les moyens tension
// Correction pour ONLY_FULL_GROUP_BY
$sql_mt = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
           SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
           SUM(f.report) AS report
           FROM $tv_facturation f 
           LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
           WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
           AND f.Tarif = 10";

$stmt_mt = mysqli_prepare($linki, $sql_mt);
if ($stmt_mt) {
    mysqli_stmt_bind_param($stmt_mt, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_mt);
    $req_mt = mysqli_stmt_get_result($stmt_mt);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_mt = false;
}
?>
<table border="1" cellpadding="1" cellspacing="0">
    <tr>
        <th width="15%" bgcolor="#FF00FF">Ville</th>
        <th width="9%" bgcolor="#FF00FF">Nb client</th>
        <th width="9%" bgcolor="#FF00FF">Montant TTC</th>
        <th width="10%" bgcolor="#FF00FF">IMPAYEE</th>
        <th width="10%" bgcolor="#FF00FF">ORTC</th>
        <th width="10%" bgcolor="#FF00FF">D_Remise</th>
        <th width="10%" bgcolor="#FF00FF">Montant NET</th>
        <th width="9%" bgcolor="#FF00FF">A RECOUVRER</th>
    </tr>
    <?php
    if ($req2 && mysqli_num_rows($req2) > 0) {
        while ($data2 = mysqli_fetch_array($req2)) {
            // Requête pour récupérer le nom de la ville
            $RefLocalite = $data2['RefLocalite'];
            $sql32 = "SELECT ville FROM ville WHERE refville = ?";
            $stmt32 = mysqli_prepare($linki, $sql32);
            mysqli_stmt_bind_param($stmt32, "i", $RefLocalite);
            mysqli_stmt_execute($stmt32);
            $result32 = mysqli_stmt_get_result($stmt32);
            $ville = '';
            if ($row32 = mysqli_fetch_assoc($result32)) {
                $ville = $row32['ville'];
            }
            ?>
            <tr>
                <td><em><?php echo htmlspecialchars($ville); ?></em></td>
                <td align="center"><em><?php echo $data2['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data2['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data2['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data2['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data2['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data2['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data2['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">TOTAL A RECOUVRER DES MOSQUEES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les mosquées
// Correction pour ONLY_FULL_GROUP_BY : suppression des champs non agrégés non nécessaires
$sql_mosq = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
             SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
             SUM(f.report) AS report
             FROM $tv_facturation f 
             LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
             WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
             AND f.Tarif = 3";

$stmt_mosq = mysqli_prepare($linki, $sql_mosq);
if ($stmt_mosq) {
    mysqli_stmt_bind_param($stmt_mosq, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_mosq);
    $req_mosq = mysqli_stmt_get_result($stmt_mosq);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_mosq = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_mosq && mysqli_num_rows($req_mosq) > 0) {
        while ($data_mosq = mysqli_fetch_array($req_mosq)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_mosq['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_mosq['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mosq['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">TOTAL A RECOUVRER DES AGENTS & RETRAITES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les agents et retraités
// Correction pour ONLY_FULL_GROUP_BY
$sql_agents = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
               SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
               SUM(f.report) AS report
               FROM $tv_facturation f 
               LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
               WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
               AND (f.Tarif = 6 OR f.Tarif = 7 OR f.Tarif = 8 OR f.Tarif = 9 OR f.Tarif = 11)";

$stmt_agents = mysqli_prepare($linki, $sql_agents);
if ($stmt_agents) {
    mysqli_stmt_bind_param($stmt_agents, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_agents);
    $req_agents = mysqli_stmt_get_result($stmt_agents);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_agents = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_agents && mysqli_num_rows($req_agents) > 0) {
        while ($data_agents = mysqli_fetch_array($req_agents)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_agents['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_agents['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_agents['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_agents['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_agents['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_agents['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_agents['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>
<h2 class="section-header">TOTAL DES TRIPHASES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les triphases
// Correction pour ONLY_FULL_GROUP_BY
$sql_tri = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
            SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
            SUM(f.report) AS report
            FROM $tv_facturation f 
            LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
            WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
            AND (f.Tarif = 1 OR f.Tarif = 5 OR f.Tarif = 12)";

$stmt_tri = mysqli_prepare($linki, $sql_tri);
if ($stmt_tri) {
    mysqli_stmt_bind_param($stmt_tri, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_tri);
    $req_tri = mysqli_stmt_get_result($stmt_tri);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_tri = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_tri && mysqli_num_rows($req_tri) > 0) {
        while ($data_tri = mysqli_fetch_array($req_tri)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_tri['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_tri['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_tri['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_tri['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_tri['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_tri['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_tri['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">TOTAL A RECOUVRER DES BASES TENSION - MONOPHASE <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les bases tension - monophase
// Correction pour ONLY_FULL_GROUP_BY
$sql_mono = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
             SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
             SUM(f.report) AS report
             FROM $tv_facturation f 
             LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
             WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
             AND (f.Tarif = 2 OR f.Tarif = 4)";

$stmt_mono = mysqli_prepare($linki, $sql_mono);
if ($stmt_mono) {
    mysqli_stmt_bind_param($stmt_mono, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_mono);
    $req_mono = mysqli_stmt_get_result($stmt_mono);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_mono = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_mono && mysqli_num_rows($req_mono) > 0) {
        while ($data_mono = mysqli_fetch_array($req_mono)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_mono['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mono['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_mono['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_mono['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mono['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mono['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mono['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

<h2 class="section-header">TOTAL A RECOUVRER DES MOYENS TENSION <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour les moyens tension
// Correction pour ONLY_FULL_GROUP_BY
$sql_mt = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
           SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
           SUM(f.report) AS report
           FROM $tv_facturation f 
           LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
           WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL 
           AND f.Tarif = 10";

$stmt_mt = mysqli_prepare($linki, $sql_mt);
if ($stmt_mt) {
    mysqli_stmt_bind_param($stmt_mt, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_mt);
    $req_mt = mysqli_stmt_get_result($stmt_mt);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_mt = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr class="sous-section">
        <th width="10%">&nbsp;</th>
        <th width="9%">Nbre</th>
        <th width="9%">Montant TTC</th>
        <th width="9%">IMPAYEE</th>
        <th width="9%">ORTC</th>
        <th width="9%">D_Remise</th>
        <th width="9%">Montant NET</th>
        <th width="9%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_mt && mysqli_num_rows($req_mt) > 0) {
        while ($data_mt = mysqli_fetch_array($req_mt)) { 
            ?>
            <tr>
                <td>&nbsp;</td>
                <td align="center"><em><?php echo $data_mt['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mt['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_mt['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_mt['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mt['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mt['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_mt['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>
<h2 class="section-header">MONTANT TOTAL A RECOUVRER <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></h2>

<?php
// Requête pour le total général
// Correction pour ONLY_FULL_GROUP_BY - suppression des colonnes non agrégées non nécessaires
$sql_total = "SELECT COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, 
              SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, 
              SUM(f.report) AS report
              FROM $tv_facturation f 
              LEFT JOIN $tbl_paiement p ON f.idf = p.idf AND YEAR(p.date) = ?
              WHERE f.fannee = ? AND f.nserie = ? AND f.st = 'E' AND p.idf IS NULL";

$stmt_total = mysqli_prepare($linki, $sql_total);
if ($stmt_total) {
    mysqli_stmt_bind_param($stmt_total, "sss", $annee1rp, $annee1rp, $nserie1);
    mysqli_stmt_execute($stmt_total);
    $req_total = mysqli_stmt_get_result($stmt_total);
} else {
    echo "<div class='erreur'>Erreur de préparation de la requête: " . mysqli_error($linki) . "</div>";
    $req_total = false;
}
?>

<table border="1" cellpadding="1" cellspacing="0">
    <tr>
        <th width="9%">&nbsp;</th>
        <th width="8%">Nb client</th>
        <th width="15%">Montant TTC</th>
        <th width="13%">IMPAYEE</th>
        <th width="12%">ORTC</th>
        <th width="13%">D_Remise</th>
        <th width="16%">Montant NET</th>
        <th width="14%">A RECOUVRER</th>
    </tr>
    <?php
    if ($req_total && mysqli_num_rows($req_total) > 0) {
        while ($data_total = mysqli_fetch_array($req_total)) { 
            ?>
            <tr>
                <td height="43">&nbsp;</td>
                <td align="center"><em><?php echo $data_total['nbres']; ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_total['totalttc']); ?></em></td>
                <td align="center"><?php echo formater_montant($data_total['impayee']); ?></td>
                <td align="center"><em><?php echo formater_montant($data_total['ortc']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_total['Pre']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_total['totalnet']); ?></em></td>
                <td align="center"><em><?php echo formater_montant($data_total['report']); ?></em></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="8">Aucune donnée trouvée ou erreur dans la requête</td></tr>';
    }
    ?>
</table>

</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center"></div></td>
  </tr>
  <tr>
    <td height="50">&nbsp;</td>
  </tr>
  <tr>
    <td height="50">&nbsp;</td>
  </tr>
  <tr>
    <td height="50">&nbsp;</td>
  </tr>
  <tr>
    <td height="21"><?php
include_once('pied.php');
?></td>
  </tr>
</table>
</body>
</html>