<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php include 'titre.php'; ?></title>
<?php include 'inc/head.php'; ?>
<style type="text/css">
.centre {
    text-align: center;
}
/* Styles pour optimiser l'espace avec plus d'espacement */
body {
    margin: 0;
    padding: 15px;
}
.panel {
    margin-bottom: 15px; /* Augmenté de 10px à 15px */
}
.panel-heading {
    padding: 8px 12px; /* Légèrement plus d'espace vertical */
}
.panel-body {
    padding: 12px; /* Augmenté de 8px à 12px */
}
table {
    margin-bottom: 12px; /* Augmenté de 8px à 12px */
}
p {
    margin: 5px 0; /* Augmenté de 3px à 5px */
}
/* Nouveaux styles pour les espacements */
.section-spacer {
    margin: 12px 0; /* Espace entre les grandes sections */
}
.table-wrapper {
    margin: 12px 0; /* Espace autour des tableaux principaux */
}
/* Style pour le séparateur */
.separator {
    margin: 15px 0;
    border-top: 1px dashed #000;
}
/* Ajustement pour les informations de contact */
.contact-info p {
    margin: 4px 0;
}
</style>
</head>

<body>
<table width="100%" border="0">
  <tr>
    <td width="47%" height="50"><p><strong><img src="images/eda.png" width="180" height="80" /></strong></p></td>
    <td width="53%"><h1 class="centre"> FACTURE <span style="width: 75%; font-size: 24px;">
      <?php
require 'fonction.php';
require 'configuration.php';

$idf=substr($_REQUEST["idf"],32);
$sql5="SELECT * FROM $tbl_contact c , $tbl_fact f WHERE c.id=f.id and f.idf='$idf' and st='E'";
$req5=mysqli_query($linki,$sql5);

$sqlp="update  $tbl_fact  set impression='imprimé' WHERE idf='$idf' and st='E'";
$resultp=mysqli_query($linki,$sqlp);

while($data5=mysqli_fetch_array($req5)){
?>
    </span></h1>
    <p align="center"><b><?php echo $data5['nserie'].'/'.$data5['fannee']; ?></b></p></td>
  </tr>
</table>

<table width="100%" border="0" style="margin-bottom: 5px;">
  <tr>
    <td width="43%" height="100"><p style="margin: 2px 0;">Tel : 771 01 68 Fax : 771 02 09</p>
      <p style="margin: 2px 0;">Email: facturation@sonelecanjouan.com</p>
      <p style="margin: 2px 0;">http://www.sonelecanjouan.com</p>
      <p style="margin: 2px 0;">Horaire : Lun-Jeu : 7h30-14h30 / Ven : 7h30-11h / Sam : 7h30-12h30</p>
    </td>
    <td width="57%"><table width="100%" border="1" cellspacing="0" cellpadding="3">
      <tr>
        <td><table width="100%" border="0" cellpadding="3" cellspacing="0">
          <tr>
            <td width="29%">Nom du client :</td>
            <td width="71%"><font color="#000000"><?php echo $data5['nomprenom'];?></font></td>
          </tr>
          <tr>
            <td>Adresse :</td>
            <td><span style="width: 40%; text-align: left"><?php echo $data5['ville'];?> - <?php echo $data5['quartier'];?></span></td>
          </tr>
          <tr>
            <td>ID Client :</td>
            <td><?php $Codebare=$data5['id']; echo $data5['id'];?> Type de compteur :<?php echo $data5['typecompteur'];?></td>
          </tr>
          <tr>
            <td colspan="2" style="text-align: center;">
              <img src="codeBarre.php?Code=<?=$Codebare?>" style="max-width: 250px; height: auto;">
            </td>
          </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
</table>

<p align="center" style="margin: 5px 0;">DATE LIMITE DE PAIEMENT : <b><?php echo date("d-m-Y", strtotime($data5['datelimite']));?></b></p>

<!-- Information du compteur -->
<div class="panel panel-info">
  <div class="panel-heading">
    <h3 class="panel-title">Information du compteur</h3>
  </div>
  <div class="panel-body">
    <table width="100%" border="1" cellspacing="0" cellpadding="3">
      <tr>
        <td width="18%" style="text-align: center;"><strong>Ancien Index</strong></td>
        <td width="21%" style="text-align: center;"><strong>Nouveau Index</strong></td>
        <td width="18%" style="text-align: center;"><strong>Consommation</strong></td>
        <td width="13%" style="text-align: center;"><strong>Facture N°</strong></td>
        <td width="12%" style="text-align: center;"><strong>Ampere</strong></td>
        <td width="18%" style="text-align: center;"><strong>Compteur N°</strong></td>
      </tr>
      <tr>
        <td style="text-align: center;"><?php echo $data5['n'];?> KWH</td>
        <td style="text-align: center;"><?php echo $data5['nf'];?> KWH</td>
        <td style="text-align: center;"><?php echo $data5['cons'];?> KWH</td>
        <td style="text-align: center;"><?php echo $data5['nfacture']; $nfacture=$data5['nfacture'];  if($data5['Pre'] != 0) {echo " (P)";} ?></td>
        <td style="text-align: center;"><?php echo $data5['amperage'];?></td>
        <td style="text-align: center;"><?php echo $data5['ncompteur'];?></td>
      </tr>
    </table>
  </div>
</div>

<!-- Détail de la facture -->
<table width="100%" border="1" cellspacing="0" cellpadding="3">
  <tr>
    <td><table width="99%" border="0" align="center">
      <tr>
        <td width="39%"><strong>Détail de la facture</strong></td>
        <td width="25%"><strong>Quantité</strong></td>
        <td width="23%"><strong>Tarification</strong></td>
        <td width="8%"><strong>Montant</strong></td>
        <td width="5%">&nbsp;</td>
      </tr>
      <tr>
        <td>Consommation Tranche 1</td>
        <td><?php echo $data5['cons1'];?> KWH</td>
        <td><?php echo $data5['t1'];?> KMF</td>
        <td><?php echo $data5['mont1'];?></td>
        <td>KMF</td>
      </tr>
      <tr>
        <td>Consommation Tranche 2</td>
        <td><?php echo $data5['cons2'];?> KWH</td>
        <td><?php echo $data5['t2'];?> KMF</td>
        <td><?php echo $data5['mont2'];?></td>
        <td>KMF</td>
      </tr>
      <tr>
        <td>Puissance Souscrite</td>
        <td><?php echo $data5['amperage'];?> A</td>
        <td>&nbsp;</td>
        <td><?php echo $data5['puisct'];?></td>
        <td>KMF</td>
      </tr>
      <tr>
        <td>Montant HT</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><?php echo $data5['totalht'];?></td>
        <td>KMF</td>
      </tr>
      <tr>
        <td>Montant TCA</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><?php echo $data5['tax'];?></td>
        <td>KMF</td>
      </tr>
      <tr>
        <td>Montant TTC</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><?php echo $data5['totalttc'];?></td>
        <td>KMF</td>
      </tr>
      <tr>
        <td>Contribution ORTC</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><?php echo $data5['ortc'];?></td>
        <td>KMF</td>
      </tr>
      <tr>
        <td>Impayes/avoir</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><?php echo $data5['impayee'];?></td>
        <td>KMF</td>
      </tr>
      <?php if ($data5['Pre']!=0){?>
      <tr>
        <td>Frais de remise</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><?php echo $data5['Pre'];?></td>
        <td>KMF</td>
      </tr>
      <?php } ?>
      <tr>
        <td><b>MONTANT TOTAL A PAYER</b></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><b><?php echo $data5['totalnet'];?></b></td>
        <td>KMF</td>
      </tr>
    </table></td>
  </tr>
</table>

<!-- Reçu -->
<div class="panel panel-info">
  <div class="panel-heading">
    <h3 class="panel-title">RECU DE : <?php echo $data5['nomprenom'];?></h3>
  </div>
  <div class="panel-body">
    <table width="100%" border="1" cellspacing="0" cellpadding="3">
      <tr>
        <td width="16%">
          <img src="codeqrfonction_fact.php?qr=<?=$Codebare?>&idf=<?=$idf?>" width="90" height="90"/>
        </td>
        <td width="84%">
          <table width="100%" border="0" cellspacing="0" cellpadding="3">
            <tr>
              <td width="69%">MONTANT PAYE : ....................................KMF</td>
              <td width="31%"><strong>SIGNATURE</strong></td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td>SOLDE A REPORTER :..............................KMF</td>
              <td>LE</td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </div>
</div>

<div style="margin: 5px 0; border-top: 1px dashed #000;"></div>

<!-- Coupon d'encaissement -->
<div class="panel panel-info">
  <div class="panel-heading">
    <h3 class="panel-title">COUPON D'ENCAISSEMENT</h3>
  </div>
  <div class="panel-body">
    <table width="100%" border="1" cellspacing="0" cellpadding="3">
      <tr>
        <td width="16.66%" style="text-align: center;"><strong>Ancien Index</strong></td>
        <td width="16.66%" style="text-align: center;"><strong>Nouveau Index</strong></td>
        <td width="16.66%" style="text-align: center;"><strong>Consommation</strong></td>
        <td width="16.66%" style="text-align: center;"><strong>Facture N°</strong></td>
        <td width="16.66%" style="text-align: center;"><strong>ID CLIENT</strong></td>
        <td width="16.66%" style="text-align: center;"><strong>Compteur N°</strong></td>
      </tr>
      <tr>
        <td style="text-align: center;"><?php echo $data5['n'];?> KWH</td>
        <td style="text-align: center;"><?php echo $data5['nf'];?> KWH</td>
        <td style="text-align: center;"><?php echo $data5['cons'];?> KWH</td>
        <td style="text-align: center;"><?php echo $data5['nfacture']; if($data5['Pre'] != 0) {echo " (P)";}?></td>
        <td style="text-align: center;"><?php echo $data5['id'];?></td>
        <td style="text-align: center;"><?php echo $data5['ncompteur'];?></td>
      </tr>
    </table>

    <table width="100%" border="0" cellspacing="0" cellpadding="3" style="margin-top: 10px;">
      <tr>
        <td width="50%" style="vertical-align: top;">
          <p><strong>Nom / Raison Sociale :</strong> <?php echo $data5['nomprenom'];?></p>
          <p><strong>ADRESSE :</strong> <?php echo $data5['ville'];?> - <?php echo $data5['quartier'];?></p>
          <div style="margin-top: 5px; max-width: 250px;">
            <img src="codeBarre.php?Code=<?=$Codebare?>" style="max-width: 100%; height: auto;">
          </div>
        </td>
        <td width="50%" style="vertical-align: top;">
          <p><strong>Montant total à payer :</strong> <?php echo $data5['totalnet'];?> KMF</p>
          <p><strong>Montant payé :</strong> ......................... KMF</p>
          <p><strong>Solde à reporter :</strong> ..................... KMF</p>
        </td>
      </tr>
    </table>
  </div>
</div>
<?php } ?>
</body>
</html>