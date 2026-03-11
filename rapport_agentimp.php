<?php
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';
require_once('calendar/classes/tc_calendar.php');
?>
<html>
<head>
<title><?php include("titre.php"); ?></title>
<meta name="viewport" content="width=device-width, minimum-scale=0.25"/>
<script language="JavaScript" src="js/validator.js" type="text/javascript" xml:space="preserve"></script>
<link href="calendar/calendar.css" rel="stylesheet" type="text/css" />
<style type="text/css">
.centrevaleur { text-align: center; }
.centrevaleur td { text-align: center; }
.taille16 { font-size: 16px; }
</style>
<script language="javascript" src="calendar/calendar.js"></script>
</head>
<body link="#0000FF" vlink="#0000FF" alink="#0000FF">
<?php
require 'configuration.php';

// Vérification et nettoyage des paramètres
if (!isset($_REQUEST["datec"]) || !isset($_REQUEST["agent"])) {
    die("Paramètres manquants");
}

$date = mysqli_real_escape_string($linki, substr($_REQUEST["datec"], 32));
$agent = mysqli_real_escape_string($linki, substr($_REQUEST["agent"], 32));

// Vérification de la connexion
if (!$linki) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Requête de comptage
$sql = "SELECT count(*) FROM $tbl_paiement";
$resultat = mysqli_query($linki, $sql);
if (!$resultat) {
    die("Erreur SQL (comptage): " . mysqli_error($linki));
}

$nb_total = mysqli_fetch_array($resultat);
if (($nb_total = $nb_total[0]) == 0) {
    echo 'Aucune réponse trouvée';
} else {
    if (!isset($_GET['debut'])) $_GET['debut'] = 0;
    $nb_affichage_par_page = 10;

    // Requête pour les activités
    $sql = "SELECT 
        SUM(paiement) AS Paie,
        st,
        date,
        id_nom 
    FROM $tbl_paiement 
    WHERE id_nom='$agent' AND date='$date' 
    GROUP BY st, date, id_nom
    LIMIT " . $_GET['debut'] . "," . $nb_affichage_par_page;

    $req = mysqli_query($linki, $sql);
    if (!$req) {
        die("Erreur SQL (activités): " . mysqli_error($linki));
    }

    // Requête pour les totaux
    $sqlt = "SELECT 
        SUM(paiement) AS Paie,
        id_nom,
        MAX(date) as date,
        MAX(st) as st,
        MAX(nserie) as nserie
    FROM $tbl_paiement 
    WHERE id_nom='$agent' AND date='$date'
    GROUP BY id_nom";

    $reqt = mysqli_query($linki, $sqlt);
    if (!$reqt) {
        die("Erreur SQL (totaux): " . mysqli_error($linki));
    }
?>
<p>&nbsp;</p>
<table width="100%" border="1" align="center" cellpadding="0" cellspacing="0" bgcolor="#CCCCCC">
    <tr bgcolor="#0000FF">
        <td width="489" align="center" bgcolor="#3071AA"><font color="#FFFFFF" size="4"><strong>ACTIVITES</strong></font></td>
        <td width="336" align="center" bgcolor="#3071AA"><font color="#FFFFFF" size="4"><strong>MONTANT PAR ACTIVITE</strong></font></td>
        <td width="257" align="center" bgcolor="#3071AA"><font color="#FFFFFF" size="4"><strong>Par date</strong></font></td>
    </tr>
    <?php
    while($data = mysqli_fetch_array($req)) {
        $activite = '';
        switch($data['st']) {
            case 'E': $activite = 'FACTURATION'; break;
            case 'P': $activite = 'POLICE D ABONNEMENT'; break;
            case 'D': $activite = 'BRANCHEMENT'; break;
            case 'F': $activite = 'FRAUDE'; break;
            case 'A': $activite = 'Autre (Chang Nom/compteur/Activation/Transfert)'; break;
        }
    ?>
    <tr bgcolor="#FFFFFF">
        <td><?php echo htmlspecialchars($activite); ?></td>
        <td align="center"><?php echo strrev(chunk_split(strrev($data['Paie']), 3, " ")); ?></td>
        <td align="center"><?php echo htmlspecialchars($data['date']); ?></td>
    </tr>
    <?php
    }
    ?>
</table>

<p>&nbsp;</p>
<p>&nbsp;</p>

<table width="100%" border="1" align="center" cellpadding="3" cellspacing="1" bgcolor="#CCCCCC">
    <tr bgcolor="#3071AA">
        <td width="19%" align="center"><font color="#FFFFFF" size="4"><strong>AGENT (VENDEUR)</strong></font></td>
        <td width="29%" align="center"><font color="#FFFFFF"><strong>SIGNATURE</strong></font></td>
        <td width="34%" align="center"><font color="#FFFFFF"><strong>MONTANT TOTAL</strong></font></td>
        <td width="18%" align="center"><font color="#FFFFFF" size="4"><strong>DATE</strong></font></td>
    </tr>
    <?php
    while($datat = mysqli_fetch_array($reqt)) {
    ?>
    <tr>
        <td height="102" align="center" bgcolor="#FFFFFF"><?php echo htmlspecialchars($datat['id_nom']); ?></td>
        <td align="center" bgcolor="#FFFFFF">&nbsp;</td>
        <td align="center" bgcolor="#FFFFFF"><?php echo strrev(chunk_split(strrev($datat['Paie']), 3, " ")); ?></td>
        <td align="center" bgcolor="#FFFFFF">
            <p>&nbsp;</p>
            <p><?php echo htmlspecialchars($datat['date']); ?></p>
            <p>&nbsp;</p>
        </td>
    </tr>
    <?php
    }

    // Libération des résultats
    mysqli_free_result($req);
    mysqli_free_result($reqt);
    mysqli_free_result($resultat);
}

// Fermeture de la connexion
mysqli_close($linki);
?>
</table>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr><td><div align="center"></div></td></tr>
    <tr><td height="21">&nbsp;</td></tr>
    <tr><td height="21"><?php include_once('pied.php'); ?></td></tr>
</table>

<p>&nbsp;</p>
</body>
</html>