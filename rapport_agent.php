<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
.centrevaleur {
    text-align: center;
}
.centrevaleur td {
    text-align: center;
}
.taille16 { 
    font-size: 16px;
}
</style>
<script language="javascript" src="calendar/calendar.js"></script>
</head>

<?php
require("bienvenue.php");
?>

<body link="#0000FF" vlink="#0000FF" alink="#0000FF">
<?php
if (!isset($_POST['datec']) || !isset($_POST['agent'])) {
    die('Les paramètres date et agent sont requis');
}

$date = $_POST['datec'];
$agent = $_POST['agent'];

// Requête de comptage
$sql = "SELECT COUNT(*) FROM $tbl_paiement";
$resultat = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));
$nb_total = mysqli_fetch_array($resultat);

if (($nb_total = $nb_total[0]) == 0) {
    echo 'Aucune reponse trouvee';
} else {
    if (!isset($_GET['debut'])) $_GET['debut'] = 0;
    $nb_affichage_par_page = 10;

    // Première requête modifiée pour respecter ONLY_FULL_GROUP_BY
    $sql = "SELECT SUM(paiement) AS Paie,  
            SUM(ortc_dp) AS ortc_dp, 
            SUM(tax_dp) AS tax_dp, 
            SUM(totalht_dp) AS totalht_dp,
            st
            FROM $tbl_paiement 
            WHERE id_nom = '$agent' AND date = '$date'
            GROUP BY st
            LIMIT ".$_GET['debut'].",".$nb_affichage_par_page;

    $req = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));

    // Deuxième requête pour les totaux
    $sqlt = "SELECT SUM(paiement) AS Paie,
             SUM(ortc_dp) AS ortc_dp,
             SUM(tax_dp) AS tax_dp,
             SUM(totalht_dp) AS totalht_dp,
             MAX(id_nom) as id_nom,
             MAX(date) as date
             FROM $tbl_paiement 
             WHERE id_nom = '$agent' AND date = '$date'";

    $reqt = mysqli_query($linki, $sqlt) or die('Erreur SQL !<br />'.$sqlt.'<br />'.mysqli_error($linki));

    // Troisième requête pour le montant électricité
    $sqltE = "SELECT SUM(paiement) AS PaieE
              FROM $tbl_paiement 
              WHERE st = 'E' AND id_nom = '$agent' AND date = '$date'";

    $reqtE = mysqli_query($linki, $sqltE) or die('Erreur SQL !<br />'.$sqltE.'<br />'.mysqli_error($linki));
    $datatE = mysqli_fetch_array($reqtE);
    ?>

    <p><a href="rapport_agentimp.php?datec=<?php echo md5(microtime()).$date;?>&agent=<?php echo md5(microtime()).$agent;?>" target="_blank">
        <img src="images/imprimante.png" width="50" height="30">
    </a></p>

    <table width="100%" border="1" align="center" cellpadding="3" cellspacing="1" bgcolor="#CCCCCC">
        <tr bgcolor="#3071AA">
            <td width="15%" align="center"><font color="#FFFFFF" size="4"><strong>AGENT (VENDEUR)</strong></font></td>
            <td width="10%" align="center"><font color="#FFFFFF" size="4"><strong>DATE</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>MONTANT TOTAL</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>MONTANT ELEC</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>TOTAL ORTC</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>TOTAL TAX</strong></font></td>
            <td width="12%" align="center"><font color="#FFFFFF"><strong>TOTAL M S ORTC/TAX</strong></font></td>
        </tr>
        <?php
        while($datat = mysqli_fetch_array($reqt)) {
            $P2 = $datatE['PaieE'] - $datat['ortc_dp'];
            $tax_dp = round(0.03 * $P2, 0);
            $P3 = $datatE['PaieE'] - $datat['ortc_dp'] - $tax_dp;
        ?>
        <tr>
            <td align="center" bgcolor="#FFFFFF"><?php echo $datat['id_nom']; ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $datat['date']; ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php $P=strrev(chunk_split(strrev($datat['Paie']),3," ")); echo $P;?></td>
            <td align="center" bgcolor="#FFFFFF"><?php $PE=strrev(chunk_split(strrev($datatE['PaieE']),3," ")); echo $PE;?></td>
            <td align="center" bgcolor="#FFFFFF"><?php $P1=strrev(chunk_split(strrev($datat['ortc_dp']),3," ")); echo $P1;?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $tax_dp; ?></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $P3; ?></td>
        </tr>
        <?php
        }
        ?>
    </table>

    <p>&nbsp;</p>

    <table width="100%" border="1" align="center" cellpadding="0" cellspacing="0" bgcolor="#CCCCCC">
        <tr bgcolor="#0000FF">
            <td width="516" align="center" bgcolor="#3071AA"><font color="#FFFFFF" size="4"><strong>Activités</strong></font></td>
            <td width="322" align="center" bgcolor="#3071AA"><font color="#FFFFFF" size="4"><strong>MONTANT PAR ACTIVITE</strong></font></td>
            <td width="261" align="center" bgcolor="#3071AA"><font color="#FFFFFF" size="4"><strong>Par date</strong></font></td>
        </tr>
        <?php
        while($data = mysqli_fetch_array($req)) {
        ?>
        <tr bgcolor="#FFFFFF">
            <td><?php 
                $n = $data['st'];
                if ($n == 'E') echo 'FACTURATION';
                if ($n == 'P') echo 'POLICE D ABONNEMENT';
                if ($n == 'D') echo 'BRANCHEMENT';
                if ($n == 'F') echo 'FRAUDE';
                if ($n == 'A') echo 'Autre (Chang Nom/compteur/Activation/Transfert)';
            ?></td>
            <td align="center"><?php $P=strrev(chunk_split(strrev($data['Paie']),3," ")); echo $P;?></td>
            <td align="center"><?php echo $date; ?></td>
        </tr>
        <?php
        }

        mysqli_free_result($req);
        mysqli_free_result($reqt);
        mysqli_free_result($reqtE);
        mysqli_free_result($resultat);
    }

    mysqli_close($linki);
    ?>
    </table>

    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr><td><div align="center"></div></td></tr>
        <tr><td height="21">&nbsp;</td></tr>
        <tr><td height="21"><?php include_once('pied.php'); ?></td></tr>
    </table>

</body>
</html>