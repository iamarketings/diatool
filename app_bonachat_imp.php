<?php
Require 'session.php';
?>
<html>
<head>
<title><?php include 'titre.php'; ?></title>
<?php include 'inc/head.php'; ?>
<style type="text/css">
.centre {
	text-align: center;
}
:root {
    --primary-color: #0077cc;
    --border-color: #dee2e6;
    --text-color: #333;
    --heading-color: #2c3e50;
    --panel-bg: #f8f9fa;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    line-height: 1.6;
    color: var(--text-color);
    margin: 0;
    padding: 20px;
    background-color: #fff;
}

.header-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
}

.logo-section {
    flex: 0 0 43%;
}

.logo img {
    max-width: 150px;
    height: auto;
}

.contact-info {
    font-size: 0.9rem;
    line-height: 1.8;
    color: #666;
    margin: 1rem 0;
}

.panel {
    background: var(--panel-bg);
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    margin-bottom: 2rem;
    border: 1px solid var(--border-color);
}

.panel-heading {
    background: var(--primary-color);
    color: white;
    padding: 1rem;
    font-size: 1.2rem;
    font-weight: 500;
    border-radius: 7px 7px 0 0;
}

.panel-body {
    padding: 1.5rem;
}

.info-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1rem;
}

.info-table td {
    padding: 0.75rem;
    border: 1px solid var(--border-color);
}

.info-table td:first-child {
    width: 36%;
    background-color: #f8f9fa;
}

.order-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

.order-table th,
.order-table td {
    padding: 0.75rem;
    border: 1px solid var(--border-color);
    text-align: left;
}

.order-table th {
    background: #f1f5f9;
    font-weight: 600;
    text-align: center;
}

.order-table td {
    text-align: center;
}

.signature-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

.signature-table td {
    padding: 1rem;
    border: 1px solid var(--border-color);
    height: 80px;
    vertical-align: top;
    font-weight: 500;
    width: 33.33%;
}

.total-row {
    background: #f1f5f9;
    font-weight: bold;
}

.barcode {
    margin: 1.5rem 0;
}

@media print {
    body {
        padding: 0;
        background: white;
    }

    .panel {
        box-shadow: none;
        border: 1px solid #ddd;
    }

    .panel-heading {
        background: #eee !important;
        color: black !important;
    }
}
</style>
</head>

<body>
<?php
 if((($_SESSION['u_niveau'] != 20) ) && ($_SESSION['u_niveau'] != 40) && ($_SESSION['u_niveau'] != 90)) {
	header("location:index.php?error=false");
	exit;
 }
?>
<table width="100%" border="0">
  <tr>
    <td width="43%" height="71"><p><strong>
       
    <?php
require 'fonction.php';
require 'rh_configuration_fonction.php';

//$date_dem=addslashes($_REQUEST['direction']);
$id_dem=substr($_REQUEST['id'],32);
$sql5="SELECT * FROM $tbl_appbonachatp where id_dem='$id_dem'";
$req5=mysqli_query($linki,$sql5);
$datam=mysqli_fetch_array($req5);
?>
    <img src="images/eda.png" width="150" height="66" /></strong><strong> </strong></p></td>
    <td width="57%"><h1 class="centre">&nbsp;</h1></td>
  </tr>
</table>
<table width="100%" border="0">
  <tr>
    <td width="50%" height="135"><p>Tel : 771 01 68 Fax : 771 02 09 </p>
      <p>Email: contact@sonelecanjouan.com</p>
      <p> http://www.sonelecanjouan.com</p>
    <p>&nbsp;</p></td>
    <td width="50%"><div class="panel panel-info">
      <div class="panel-heading">
        <h3 class="panel-title"> ORDRE DE SERVICE </h3>
      </div>
      <div class="panel-body">
        <table width="100%" border="0" cellpadding="0" cellspacing="0" bordercolor="#000000">
          <tr>
            <td width="47%"><table width="93%" border="0.5" align="center" cellpadding="0" cellspacing="0">
              <tr>
                <td width="36%">Direction</td>
                <td width="64%"><strong><?php echo $datam['direction'];?></strong></td>
              </tr>
              <tr>
                <td>Service </td>
                <td><strong><?php echo $datam['service'];?></strong></td>
              </tr>
              <tr>
                <td><span style="width:36%">Date de la demande </span></td>
                <td><strong>
                  <?php $date_dem=$datam['date_dem'];  echo  date("d-m-Y", strtotime($date_dem));?>
                </strong></td>
              </tr>
              <tr>
                <td>Nom du fournisseur </td>
                <td><font color="#000000"><strong><?php echo $datam['fournisseur'];?></strong></font></td>
              </tr>
            </table></td>
          </tr>
        </table>
      </div>
    </div></td>
  </tr>
</table>
<?php
	 $sqact="SELECT * FROM $tbl_appbonachatp WHERE id_dem='$id_dem'";
	 $resultact=mysqli_query($linki,$sqact);

	 $sqsomme="SELECT SUM(prixt) AS prixtt FROM $tbl_appbonachatp WHERE id_dem='$id_dem'";
	 $resomme=mysqli_query($linki,$sqsomme);

?>
<p align="left"> <font color="#000000"><strong><?php $Codebare=$datam['id_dem'];?> <img src="codeBarre.php?Code=<?=$Codebare?>"></strong></font></p>
<p align="center">&nbsp;</p>
<div class="panel">
    <div class="panel-body">
        <table class="order-table">
            <thead>
            <tr>
                <th>Designation des articles</th>
                <th>Quantite</th>
                <th>Prix unitaire</th>
                <th>Prix total</th>
            </tr>
            </thead>
            <tbody>
            <?php while($rowsact=mysqli_fetch_array($resultact)) { ?>
                <tr>
                    <td><?php echo $rowsact['designation'];?></td>
                    <td><?php echo strrev(chunk_split(strrev($rowsact['quantite']),3," "));?></td>
                    <td><?php echo strrev(chunk_split(strrev($rowsact['prixu']),3," "));?></td>
                    <td><?php echo strrev(chunk_split(strrev($rowsact['prixt']),3," "));?></td>
                </tr>
            <?php } ?>
            <tr class="total-row">
                <td colspan="2"></td>
                <td>Montant Total</td>
                <td>
                    <?php
                    while($datasomme=mysqli_fetch_array($resomme)){
                        echo $datasomme['prixtt'];
                    }
                    ?>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="panel panel-info">
  <div class="panel-heading">
    <h3 class="panel-title">SIGNATURE </h3>
  </div>
  <div class="panel-body">
    <table width="100%" border="0" cellpadding="0" cellspacing="0" bordercolor="#000000">
      <tr>
        <td width="47%"><table width="100%" border="0.5" cellspacing="0" cellpadding="0">
          <tr>
            <td width="30%">Visa du Chef Logistique</td>
            <td width="29%">Visa du RAF </td>
            <td width="41%">Visa du Directeur Regional</td>
          </tr>
          <tr>
            <td height="66"><p>&nbsp;</p></td>
            <td><p>&nbsp;</p></td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
      </tr>
    </table>
  </div>
</div>




