<?php
require 'session.php';
require 'fonction.php';

// Vérification du niveau de privilège
if (!isset($_SESSION['privileges']) || $_SESSION['privileges'] <= 6) {
    header('Location: index.php');
    exit();
}

// Récupération et sécurisation de l'ID de la facture
$idf = substr($_REQUEST["idf"], 32);

// Vérification si la facture existe
$sql = "SELECT * FROM $tbl_fact WHERE idf='$idf'";
$result = mysqli_query($linki, $sql);
$rows = mysqli_fetch_array($result);

if (!$rows) {
    die('Facture non trouvée');
}

$sql_date = "SELECT * FROM $tbl_caisse";
$resultl_date = mysqli_query($linki, $sql_date);
$date_caisse = mysqli_fetch_array($resultl_date);

?>
<!DOCTYPE html>
<html>
<head>
    <title><?php include("titre.php"); ?></title>
    <meta name="viewport" content="width=device-width, minimum-scale=0.25"/>
    <script language="javascript" src="calendar/calendar.js"></script>
    <script language="JavaScript" src="js/validator.js" type="text/javascript" xml:space="preserve"></script>
</head>
<body>
<?php require("bienvenue.php"); ?>

<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title">Supprimer une facture</h3>
    </div>
    <form name="form1" method="post" action="co_suppression_process.php">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width="16%"><strong><font color="#CC9933" size="5">Indication</font></strong></td>
                <td width="28%">&nbsp;</td>
                <td width="18%"><strong>Date</strong></td>
                <td width="38%">
                    <input name="date" type="text" id="date" value="<?php echo $date_caisse['datecaisse']; ?>" size="30" readonly />
                </td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>N° Facture</td>
                <td>
                    <input name="nfacture" type="text" disabled value="<?php echo $rows['nfacture']; ?>" size="30" readonly>
                </td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>Facturation</td>
                <td>
                    <input name="facturation" type="text" disabled value="<?php echo $rows['nserie'].'/'.$rows['fannee']; ?>" size="30" readonly>
                </td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td><strong>Montant Total</strong></td>
                <td>
                    <input name="totalnet" type="text" disabled value="<?php echo number_format($rows['totalnet'], 2, '.', ' '); ?>" size="30">
                </td>
                <td>
                    <input name="idf" type="hidden" value="<?php echo $idf; ?>">
                    <input name="id" type="hidden" value="<?php echo $rows['id']; ?>">
                    <input name="st" type="hidden" value="<?php echo $rows['st']; ?>">
                </td>
                <td>
                    <input type="submit" class="btn btn-danger" value="Confirmer la suppression" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?');">
                    <a href="co_facture_user.php?id=<?php echo $rows['id']; ?>" class="btn btn-default">Annuler</a>
                </td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        </table>
    </form>
</div>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
        <td><div align="center"></div></td>
    </tr>
    <tr>
        <td height="21">&nbsp;</td>
    </tr>
    <tr>
        <td height="21">
            <?php include_once('pied.php'); ?>
        </td>
    </tr>
</table>

<script language="JavaScript" type="text/javascript" xml:space="preserve">
    var frmvalidator = new Validator("form1");
    frmvalidator.EnableOnPageErrorDisplaySingleBox();
    frmvalidator.EnableMsgsTogether();
</script>

</body>
</html>