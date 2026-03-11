<?php
require 'session.php';
require_once 'fonction.php';
require 'configuration.php';

// Récupération des paramètres
$nserie1 = addslashes($_POST['nserie']);
$annee1rp = addslashes($_POST['annee']);
$ARCH = $annee1rp;

// Vérification de la connexion à la base de données
if (!$linki) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rapport de facturation</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #3071AA;
            color: white;
        }
        td {
            background-color: #FFFFFF;
        }
        h2 {
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
<?php require("bienvenue.php"); ?>

<!-- Bouton d'impression -->
<p>
    <a href="z_rapport_facturationimp.php?an=<?php echo $annee1rp;?>&ns=<?php echo $nserie1;?>" target="_blank">
        <img src="images/imprimante.png" width="50" height="30" alt="Imprimer">
    </a>
</p>
<?php
// RÉCAPITULATIF FACTURATION PAR SECTEUR
echo "<h2>RECAPITULATIF FACTURATION PAR SECTEUR {$nserie1}/{$annee1rp}</h2>";

$sql = "SELECT COUNT(*) AS nbres, 
               SUM(f.cons1) AS cons1, 
               SUM(f.cons2) AS cons2, 
               SUM(f.cons) AS cons, 
               SUM(f.mont1) AS mont1,
               SUM(f.mont2) AS mont2,
               SUM(f.puisct) AS puisct, 
               SUM(f.totalht) AS totalht, 
               SUM(f.tax) AS tax, 
               SUM(f.totalttc) AS totalttc, 
               SUM(f.ortc) AS ortc, 
               SUM(f.impayee) AS impayee, 
               SUM(f.Pre) AS Pre, 
               SUM(f.totalnet) AS totalnet, 
               c.refcommune 
        FROM $tbl_fact f 
        INNER JOIN $db.$tbl_contact c ON c.id = f.id 
        WHERE f.nserie = ? 
        GROUP BY c.refcommune";

$stmt = mysqli_prepare($linki, $sql);
mysqli_stmt_bind_param($stmt, "s", $nserie1);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Erreur dans la requête : " . mysqli_error($linki));
}
?>

<table>
    <tr>
        <th>SECTEUR</th>
        <th>Nb client</th>
        <th>CONS</th>
        <th>Montant THT</th>
        <th>TCA</th>
        <th>Montant TTC</th>
        <th>IMPAYEE</th>
        <th>ORTC</th>
        <th>D_Remise</th>
        <th>Montant NET</th>
    </tr>
    <?php
    while ($data = mysqli_fetch_array($result)) {
        // Récupération du nom du secteur
        $RefCommune = $data['refcommune'];
        $sql_commune = "SELECT commune FROM commune WHERE ref_com = ?";
        $stmt_commune = mysqli_prepare($linki, $sql_commune);
        mysqli_stmt_bind_param($stmt_commune, "i", $RefCommune);
        mysqli_stmt_execute($stmt_commune);
        $result_commune = mysqli_stmt_get_result($stmt_commune);
        $row_commune = mysqli_fetch_assoc($result_commune);
        $secteur = $row_commune['commune'];
    ?>
        <tr>
            <td><em><?php echo htmlspecialchars($secteur); ?></em></td>
            <td><em><?php echo htmlspecialchars($data['nbres']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data['cons']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data['totalht']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data['tax']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data['totalttc']); ?></em></td>
            <td><?php echo htmlspecialchars($data['impayee']); ?></td>
            <td><em><?php echo htmlspecialchars($data['ortc']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data['Pre']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data['totalnet']); ?></em></td>
        </tr>
    <?php
    }
    mysqli_stmt_close($stmt);
    mysqli_stmt_close($stmt_commune);
    ?> 
</table>
<?php
// DÉTAIL DES CONSOMMATIONS PAR SECTEUR
echo "<h2>DETAILLE DES CONSOMMATIONS PAR SECTEUR {$nserie1}/{$annee1rp}</h2>";

$sql_detail = "SELECT 
    c.refcommune,
    commune.commune AS nom_secteur,
    COUNT(*) AS nbres, 
    SUM(f.cons1) AS cons1, 
    SUM(f.cons2) AS cons2, 
    SUM(f.cons) AS cons, 
    SUM(f.mont1) AS mont1,
    SUM(f.mont2) AS mont2,
    SUM(f.puisct) AS puisct, 
    SUM(f.totalht) AS totalht, 
    SUM(f.tax) AS tax, 
    SUM(f.totalttc) AS totalttc,
    MAX(c.Tarif) AS Tarif,
    MAX(f.st) AS st
FROM $tbl_fact f
INNER JOIN $db.$tbl_contact c ON c.id = f.id 
INNER JOIN commune ON commune.ref_com = c.refcommune
WHERE f.nserie = ? 
GROUP BY c.refcommune, commune.commune";

$stmt_detail = mysqli_prepare($linki, $sql_detail);
if (!$stmt_detail) {
    die("Erreur de préparation de la requête : " . mysqli_error($linki));
}

mysqli_stmt_bind_param($stmt_detail, "s", $nserie1);
mysqli_stmt_execute($stmt_detail);
$result_detail = mysqli_stmt_get_result($stmt_detail);

if (!$result_detail) {
    die("Erreur dans l'exécution de la requête : " . mysqli_error($linki));
}
?>

<table>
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
    <?php
    while ($data_detail = mysqli_fetch_array($result_detail)) {
        // Récupération du nom du secteur
        $RefCommune = $data_detail['refcommune'];
        $sql_commune = "SELECT commune FROM commune WHERE ref_com = ?";
        $stmt_commune = mysqli_prepare($linki, $sql_commune);
        mysqli_stmt_bind_param($stmt_commune, "i", $RefCommune);
        mysqli_stmt_execute($stmt_commune);
        $result_commune = mysqli_stmt_get_result($stmt_commune);
        $row_commune = mysqli_fetch_assoc($result_commune);
        $secteur = $row_commune['commune'];
    ?>
        <tr>
            <td><em><?php echo htmlspecialchars($secteur); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['nbres']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['cons']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['cons1']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['cons2']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['mont1']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['mont2']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['puisct']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['totalht']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['tax']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail['totalttc']); ?></em></td>
        </tr>
    <?php
    }
    mysqli_stmt_close($stmt_detail);
    mysqli_stmt_close($stmt_commune);
    ?>
</table>
<?php
// RÉCAPITULATIF FACTURATION PAR VILLE
echo "<h2>RECAPITULATIF FACTURATION PAR VILLE {$nserie1}/{$annee1rp}</h2>";

$sql_ville = "SELECT 
    c.RefLocalite,
    ville.ville AS nom_ville,
    COUNT(*) AS nbres, 
    SUM(f.cons1) AS cons1, 
    SUM(f.cons2) AS cons2, 
    SUM(f.cons) AS cons, 
    SUM(f.mont1) AS mont1,
    SUM(f.mont2) AS mont2,
    SUM(f.puisct) AS puisct, 
    SUM(f.totalht) AS totalht, 
    SUM(f.tax) AS tax, 
    SUM(f.totalttc) AS totalttc, 
    SUM(f.ortc) AS ortc, 
    SUM(f.impayee) AS impayee, 
    SUM(f.Pre) AS Pre, 
    SUM(f.totalnet) AS totalnet
FROM $tbl_fact f
INNER JOIN $db.$tbl_contact c ON c.id = f.id 
INNER JOIN ville ON ville.refville = c.RefLocalite
WHERE f.nserie = ? 
GROUP BY c.RefLocalite, ville.ville";

$stmt_ville = mysqli_prepare($linki, $sql_ville);
if (!$stmt_ville) {
    die("Erreur de préparation de la requête : " . mysqli_error($linki));
}

mysqli_stmt_bind_param($stmt_ville, "s", $nserie1);
mysqli_stmt_execute($stmt_ville);
$result_ville = mysqli_stmt_get_result($stmt_ville);

if (!$result_ville) {
    die("Erreur dans l'exécution de la requête : " . mysqli_error($linki));
}
?>

<table>
    <tr>
        <th>VILLE</th>
        <th>Nb client</th>
        <th>CONS</th>
        <th>Montant THT</th>
        <th>TCA</th>
        <th>Montant TTC</th>
        <th>IMPAYEE</th>
        <th>ORTC</th>
        <th>D_Remise</th>
        <th>Montant NET</th>
    </tr>
    <?php
    while ($data_ville = mysqli_fetch_array($result_ville)) {
        // Récupération du nom de la ville
        $RefLocalite = $data_ville['RefLocalite'];
        $sql_ville_name = "SELECT ville FROM ville WHERE refville = ?";
        $stmt_ville_name = mysqli_prepare($linki, $sql_ville_name);
        mysqli_stmt_bind_param($stmt_ville_name, "i", $RefLocalite);
        mysqli_stmt_execute($stmt_ville_name);
        $result_ville_name = mysqli_stmt_get_result($stmt_ville_name);
        $row_ville = mysqli_fetch_assoc($result_ville_name);
        $ville = $row_ville['ville'];
    ?>
        <tr>
            <td><em><?php echo htmlspecialchars($ville); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_ville['nbres']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_ville['cons']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_ville['totalht']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_ville['tax']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_ville['totalttc']); ?></em></td>
            <td><?php echo htmlspecialchars($data_ville['impayee']); ?></td>
            <td><em><?php echo htmlspecialchars($data_ville['ortc']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_ville['Pre']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_ville['totalnet']); ?></em></td>
        </tr>
    <?php
    }
    mysqli_stmt_close($stmt_ville);
    mysqli_stmt_close($stmt_ville_name);
    ?>
</table>

<?php
// DÉTAIL DES CONSOMMATIONS PAR VILLE
echo "<h2>DETAILLE DES CONSOMMATIONS PAR VILLE {$nserie1}/{$annee1rp}</h2>";

$sql_detail_ville = "SELECT 
    c.RefLocalite,
    ville.ville AS nom_ville,
    COUNT(*) AS nbres, 
    SUM(f.cons1) AS cons1, 
    SUM(f.cons2) AS cons2, 
    SUM(f.cons) AS cons, 
    SUM(f.mont1) AS mont1,
    SUM(f.mont2) AS mont2,
    SUM(f.puisct) AS puisct, 
    SUM(f.totalht) AS totalht, 
    SUM(f.tax) AS tax, 
    SUM(f.totalttc) AS totalttc,
    MAX(c.Tarif) AS Tarif,
    MAX(f.st) AS st
FROM $tbl_fact f
INNER JOIN $db.$tbl_contact c ON c.id = f.id 
INNER JOIN ville ON ville.refville = c.RefLocalite
WHERE f.nserie = ? 
GROUP BY c.RefLocalite, ville.ville";

$stmt_detail_ville = mysqli_prepare($linki, $sql_detail_ville);
mysqli_stmt_bind_param($stmt_detail_ville, "s", $nserie1);
mysqli_stmt_execute($stmt_detail_ville);
$result_detail_ville = mysqli_stmt_get_result($stmt_detail_ville);
?>

<table>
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
    <?php
    while ($data_detail_ville = mysqli_fetch_array($result_detail_ville)) {
        // Récupération du nom de la ville
        $RefLocalite = $data_detail_ville['RefLocalite'];
        $sql_ville_detail = "SELECT ville FROM ville WHERE refville = ?";
        $stmt_ville_detail = mysqli_prepare($linki, $sql_ville_detail);
        mysqli_stmt_bind_param($stmt_ville_detail, "i", $RefLocalite);
        mysqli_stmt_execute($stmt_ville_detail);
        $result_ville_detail = mysqli_stmt_get_result($stmt_ville_detail);
        $row_ville_detail = mysqli_fetch_assoc($result_ville_detail);
        $ville = $row_ville_detail['ville'];
    ?>
        <tr>
            <td><em><?php echo htmlspecialchars($ville); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['nbres']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['cons']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['cons1']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['cons2']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['mont1']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['mont2']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['puisct']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['totalht']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['tax']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_ville['totalttc']); ?></em></td>
        </tr>
    <?php
    }
    mysqli_stmt_close($stmt_detail_ville);
    mysqli_stmt_close($stmt_ville_detail);
    ?> 
</table>
<?php
// Fonction réutilisable pour afficher les totaux par catégorie
function afficher_totaux_categorie($linki, $nserie1, $sql, $titre) {
    echo "<h2>{$titre} {$nserie1}/{$GLOBALS['annee1rp']}</h2>";

    $stmt = mysqli_prepare($linki, $sql);
    if (!$stmt) {
        die("Erreur de préparation de la requête : " . mysqli_error($linki));
    }

    mysqli_stmt_bind_param($stmt, "s", $nserie1);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        die("Erreur dans l'exécution de la requête : " . mysqli_error($linki));
    }
?>
    <table>
        <tr>
            <th>&nbsp;</th>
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
        <?php while ($data = mysqli_fetch_array($result)) { ?>
            <tr>
                <td>&nbsp;</td>
                <td><em><?php echo htmlspecialchars($data['nbres']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['cons']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['cons1']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['cons2']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['mont1']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['mont2']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['puisct']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['totalht']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['tax']); ?></em></td>
                <td><em><?php echo htmlspecialchars($data['totalttc']); ?></em></td>
            </tr>
        <?php } 
        mysqli_stmt_close($stmt);
        ?>
    </table>
<?php
}

// Requête de base pour les totaux
$sql_base = "SELECT 
    COUNT(*) AS nbres, 
    SUM(f.cons1) AS cons1, 
    SUM(f.cons2) AS cons2, 
    SUM(f.cons) AS cons, 
    SUM(f.mont1) AS mont1,
    SUM(f.mont2) AS mont2,
    SUM(f.puisct) AS puisct, 
    SUM(f.totalht) AS totalht, 
    SUM(f.tax) AS tax, 
    SUM(f.totalttc) AS totalttc,
    SUM(f.ortc) AS ortc,
    SUM(f.impayee) AS impayee,
    SUM(f.Pre) AS Pre,
    SUM(f.totalnet) AS totalnet
FROM $tbl_fact f
INNER JOIN $db.$tbl_contact c ON c.id = f.id 
WHERE f.nserie = ? ";

// Total des mosquées (Tarif = 3)
$sql_mosquees = $sql_base . "AND c.Tarif = 3";
afficher_totaux_categorie($linki, $nserie1, $sql_mosquees, "TOTAL DES MOSQUEES");

// Total des agents et retraités (Tarif = 6,7,8,9,11)
$sql_agents = $sql_base . "AND (c.Tarif = 6 OR c.Tarif = 7 OR c.Tarif = 8 OR c.Tarif = 9 OR c.Tarif = 11)";
afficher_totaux_categorie($linki, $nserie1, $sql_agents, "TOTAL DES AGENTS & RETRAITES");

// Total des triphasés (Tarif = 1,5,12)
$sql_triphases = $sql_base . "AND (c.Tarif = 1 OR c.Tarif = 5 OR c.Tarif = 12)";
afficher_totaux_categorie($linki, $nserie1, $sql_triphases, "TOTAL DES TRIPHASES");

// Total des bases tension (Tarif = 2,4)
$sql_bases = $sql_base . "AND (c.Tarif = 2 OR c.Tarif = 4)";
afficher_totaux_categorie($linki, $nserie1, $sql_bases, "TOTAL DES BASES TENSION");

// Total des moyennes tensions (Tarif = 10)
$sql_moyennes = $sql_base . "AND c.Tarif = 10";
afficher_totaux_categorie($linki, $nserie1, $sql_moyennes, "TOTAL DES MOYENS TENSION");
?>
<?php
// FACTURATION TOTAL
echo "<h2>FACTURATION TOTAL {$nserie1}/{$annee1rp}</h2>";

$sql_total = "SELECT 
    COUNT(*) AS nbres, 
    SUM(f.cons1) AS cons1, 
    SUM(f.cons2) AS cons2, 
    SUM(f.cons) AS cons, 
    SUM(f.mont1) AS mont1,
    SUM(f.mont2) AS mont2,
    SUM(f.puisct) AS puisct, 
    SUM(f.totalht) AS totalht, 
    SUM(f.tax) AS tax, 
    SUM(f.totalttc) AS totalttc, 
    SUM(f.ortc) AS ortc, 
    SUM(f.impayee) AS impayee, 
    SUM(f.Pre) AS Pre, 
    SUM(f.totalnet) AS totalnet,
    ROUND(SUM(f.totalht)/COUNT(*), 2) AS moyenne_ht,
    ROUND(SUM(f.totalttc)/COUNT(*), 2) AS moyenne_ttc
FROM $tbl_fact f 
INNER JOIN $db.$tbl_contact c ON c.id = f.id
WHERE f.nserie = ?
GROUP BY f.nserie";

$stmt_total = mysqli_prepare($linki, $sql_total);
if (!$stmt_total) {
    die("Erreur de préparation de la requête : " . mysqli_error($linki));
}

mysqli_stmt_bind_param($stmt_total, "s", $nserie1);
mysqli_stmt_execute($stmt_total);
$result_total = mysqli_stmt_get_result($stmt_total);

if (!$result_total) {
    die("Erreur dans l'exécution de la requête : " . mysqli_error($linki));
}
?>

<table>
    <tr>
        <th>&nbsp;</th>
        <th>Nb client</th>
        <th>CONS</th>
        <th>Montant THT</th>
        <th>TCA</th>
        <th>Montant TTC</th>
        <th>IMPAYEE</th>
        <th>ORTC</th>
        <th>D_Remise</th>
        <th>Montant NET</th>
    </tr>
    <?php while ($data_total = mysqli_fetch_array($result_total)) { ?>
        <tr>
            <td>&nbsp;</td>
            <td><em><?php echo htmlspecialchars($data_total['nbres']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_total['cons']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_total['totalht']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_total['tax']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_total['totalttc']); ?></em></td>
            <td><?php echo htmlspecialchars($data_total['impayee']); ?></td>
            <td><em><?php echo htmlspecialchars($data_total['ortc']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_total['Pre']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_total['totalnet']); ?></em></td>
        </tr>
    <?php } 
    mysqli_stmt_close($stmt_total);
    ?>
</table>

<?php
// DÉTAIL DES CONSOMMATIONS TOTAL
echo "<h2>DETAILLE DES CONSOMMATIONS TOTAL {$nserie1}/{$annee1rp}</h2>";

$sql_detail_total = "SELECT 
    COUNT(*) AS nbres, 
    SUM(f.cons1) AS cons1, 
    SUM(f.cons2) AS cons2, 
    SUM(f.cons) AS cons, 
    SUM(f.mont1) AS mont1,
    SUM(f.mont2) AS mont2,
    SUM(f.puisct) AS puisct, 
    SUM(f.totalht) AS totalht, 
    SUM(f.tax) AS tax, 
    SUM(f.totalttc) AS totalttc
FROM $tbl_fact f 
WHERE f.nserie = ?";

$stmt_detail_total = mysqli_prepare($linki, $sql_detail_total);
mysqli_stmt_bind_param($stmt_detail_total, "s", $nserie1);
mysqli_stmt_execute($stmt_detail_total);
$result_detail_total = mysqli_stmt_get_result($stmt_detail_total);
?>

<table>
    <tr>
        <th>&nbsp;</th>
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
    <?php while ($data_detail_total = mysqli_fetch_array($result_detail_total)) { ?>
        <tr>
            <td>&nbsp;</td>
            <td><em><?php echo htmlspecialchars($data_detail_total['nbres']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['cons']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['cons1']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['cons2']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['mont1']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['mont2']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['puisct']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['totalht']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['tax']); ?></em></td>
            <td><em><?php echo htmlspecialchars($data_detail_total['totalttc']); ?></em></td>
        </tr>
    <?php }
    mysqli_stmt_close($stmt_detail_total);
    mysqli_close($linki);
    ?>
</table>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
        <td height="21">&nbsp;</td>
    </tr>
    <tr>
        <td height="21"><?php include_once('pied.php'); ?></td>
    </tr>
</table>

</body>
</html>