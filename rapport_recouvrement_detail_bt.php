<?php
require 'session.php';
require 'fonction.php';
require 'configuration.php';

$nserie1 = $cserie;
$annee1rp = $annee_recouvrement;

//$nserie1=addslashes($_POST['nserie']);
//$annee1rp=addslashes($_POST['annee']);
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Document sans titre</title>
</head>
<?php
require("bienvenue.php");  // on appelle la page contenant la fonction
?>
<body>
 <p>
   <?php

require 'configuration.php';
$sql = "SELECT COUNT(*) AS nbres, 
       SUM(f.totalttc) AS totalttc, 
       SUM(f.ortc) AS ortc, 
       SUM(f.impayee) AS impayee, 
       SUM(f.Pre) AS Pre, 
       SUM(f.totalnet) AS totalnet, 
       SUM(f.report) AS report, 
       f.refcommune
FROM $tv_facturation f 
WHERE f.fannee='$annee1rp' 
  AND f.nserie='$nserie1' 
  AND f.st='E' 
  AND f.idf NOT IN(
      SELECT idf 
      FROM $tbl_paiement 
      WHERE YEAR(date)='$annee1rp'
  ) 
GROUP BY f.refcommune";  
$req = mysqli_query($linki, $sql);
// Vérification de l'erreur pour la requête principale
if (!$req) {
    echo "Erreur MySQL pour requête principale: " . mysqli_error($linki);
}
?>
<div class="panel-body">| <a href="rapport_recouvrement_detail.php" class="btn btn-sm btn-success" > RECAP : Montant à recouvrer avec détail </a> |</div>

 <p>&nbsp;</p>
<p>
  <?php
$sql33i = "SELECT COUNT(*) AS nbres, 
       SUM(f.totalttc) AS totalttc, 
       SUM(f.ortc) AS ortc, 
       SUM(f.impayee) AS impayee, 
       SUM(f.Pre) AS Pre, 
       SUM(f.totalnet) AS totalnet, 
       SUM(f.report) AS report
FROM $tv_facturation f 
WHERE f.fannee='$annee1rp'  
  AND f.nserie='$nserie1' 
  AND f.st='E' 
  AND f.idf NOT IN (
      SELECT idf 
      FROM $tbl_paiement 
      WHERE YEAR(date)='$annee1rp'
  ) 
  AND f.Tarif=3";
 
$req33i = mysqli_query($linki, $sql33i);
// Vérification de l'erreur
if (!$req33i) {
    echo "Erreur MySQL pour requête MOSQUEES: " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" >   TOTAL A RECOUVRER DES MOSQUEES  <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#96d947">
    <td width="10%" align="center" bgcolor="#CC0000">&nbsp;</td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>A RECOUVRER</strong></font></td>
  </tr>
  <?php
if ($req33i) {
    while($data33i = mysqli_fetch_array($req33i)) { // Start looping table row 
?>
  <tr>
    <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_ms.php" class="btn btn-sm btn-success">Edit </a></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['totalttc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><?php echo $data33i['impayee'];?></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['ortc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['Pre'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['totalnet'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['report'];?></em></td>
  </tr>
  <?php
    }
} else {
    echo "<tr><td colspan='8' bgcolor='#FFFFFF'>Aucune donnée disponible pour les mosquées</td></tr>";
}
?>
</table>
<p>&nbsp;</p>
<p>
  <?php
$sql33A = "SELECT COUNT(*) AS nbres, 
       SUM(f.totalttc) AS totalttc, 
       SUM(f.ortc) AS ortc, 
       SUM(f.impayee) AS impayee, 
       SUM(f.Pre) AS Pre, 
       SUM(f.totalnet) AS totalnet, 
       SUM(f.report) AS report
FROM $tv_facturation f 
WHERE f.fannee='$annee1rp'  
  AND f.nserie='$nserie1' 
  AND f.st='E' 
  AND f.idf NOT IN (
      SELECT idf 
      FROM $tbl_paiement 
      WHERE YEAR(date)='$annee1rp'
  ) 
  AND (f.Tarif=6 OR f.Tarif=7 OR f.Tarif=8 OR f.Tarif=9 OR f.Tarif=11)";   
$req33A = mysqli_query($linki, $sql33A);
// Vérification de l'erreur
if (!$req33A) {
    echo "Erreur MySQL pour requête AGENTS & RETRAITES: " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" >   TOTAL A RECOUVRER DES AGENTS &amp; RETRAITES <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#96d947">
    <td width="10%" align="center" bgcolor="#CC0000">&nbsp;</td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>A RECOUVRER</strong></font></td>
  </tr>
  <?php
if ($req33A) {
    while($data33A = mysqli_fetch_array($req33A)) { // Start looping table row 
?>
  <tr>
    <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_a.php" class="btn btn-sm btn-success">Edit </a></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['totalttc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><?php echo $data33A['impayee'];?></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['ortc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['Pre'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['totalnet'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['report'];?></em></td>
  </tr>
  <?php
    }
} else {
    echo "<tr><td colspan='8' bgcolor='#FFFFFF'>Aucune donnée disponible pour les agents et retraités</td></tr>";
}
?>
</table>
<p>&nbsp;</p>
<p>
  <?php
$sql33T = "SELECT COUNT(*) AS nbres, 
       SUM(f.totalttc) AS totalttc, 
       SUM(f.ortc) AS ortc, 
       SUM(f.impayee) AS impayee, 
       SUM(f.Pre) AS Pre, 
       SUM(f.totalnet) AS totalnet, 
       SUM(f.report) AS report
FROM $tv_facturation f 
WHERE f.fannee='$annee1rp'  
  AND f.nserie='$nserie1' 
  AND f.st='E' 
  AND f.idf NOT IN (
      SELECT idf 
      FROM $tbl_paiement 
      WHERE YEAR(date)='$annee1rp'
  ) 
  AND (f.Tarif=1 OR f.Tarif=5 OR f.Tarif=12)";   
$req33T = mysqli_query($linki, $sql33T);
// Vérification de l'erreur
if (!$req33T) {
    echo "Erreur MySQL pour requête TRIPHASES: " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" > TOTAL DES TRIPHASES <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#96d947">
    <td width="10%" align="center" bgcolor="#CC0000">&nbsp;</td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>A RECOUVRER</strong></font></td>
  </tr>
  <?php
if ($req33T) {
    while($data33T = mysqli_fetch_array($req33T)) { // Start looping table row 
?>
  <tr>
    <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_t.php" class="btn btn-sm btn-success">Edit </a></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33T['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33T['totalttc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><?php echo $data33T['impayee'];?></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33T['ortc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33T['Pre'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33T['totalnet'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33T['report'];?></em></td>
  </tr>
  <?php
    }
} else {
    echo "<tr><td colspan='8' bgcolor='#FFFFFF'>Aucune donnée disponible pour les triphases</td></tr>";
}
?>
</table>
<p></p>
<p>
  <?php
$sql33B = "SELECT COUNT(*) AS nbres, 
       SUM(f.totalttc) AS totalttc, 
       SUM(f.ortc) AS ortc, 
       SUM(f.impayee) AS impayee, 
       SUM(f.Pre) AS Pre, 
       SUM(f.totalnet) AS totalnet, 
       SUM(f.report) AS report, 
       f.RefLocalite 
FROM $tv_facturation f 
WHERE f.fannee='$annee1rp'  
  AND f.nserie='$nserie1' 
  AND f.st='E' 
  AND f.idf NOT IN (
      SELECT idf 
      FROM $tbl_paiement 
      WHERE YEAR(date)='$annee1rp'
  ) 
  AND (f.Tarif=2 OR f.Tarif=4) 
GROUP BY f.RefLocalite";   
$req33B = mysqli_query($linki, $sql33B);
// Vérification de l'erreur
if (!$req33B) {
    echo "Erreur MySQL pour requête BASES TENSION - MONOPHASE: " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" > TOTAL A RECOUVRER DES BASES TENSION  - MONOPHASE <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#96d947">
    <td width="10%" align="center" bgcolor="#CC0000">&nbsp;</td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>A RECOUVRER</strong></font></td>
  </tr>
  <?php
if ($req33B) {
    while($data33B = mysqli_fetch_array($req33B)) { // Start looping table row 
?>
  <tr>
    <td  bgcolor="#FFFFFF"><em>
      <?php 
      $RefLocalite = $data33B['RefLocalite'];
      $ville = "Non défini";
	 
      // Vérification que la variable $RefLocalite contient une valeur numérique
      if (is_numeric($RefLocalite)) {
        $sql32 = "SELECT * FROM ville WHERE refville=$RefLocalite";
        $result32 = mysqli_query($linki, $sql32);
        if ($result32 && mysqli_num_rows($result32) > 0) {
          $row32 = mysqli_fetch_assoc($result32);
          $ville = $row32['ville'];
        }
      }
      echo $ville;
      ?>
    </em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33B['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33B['totalttc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><?php echo $data33B['impayee'];?></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33B['ortc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33B['Pre'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33B['totalnet'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33B['report'];?></em></td>
  </tr>
  <?php
    }
} else {
    echo "<tr><td colspan='8' bgcolor='#FFFFFF'>Aucune donnée disponible pour les bases tension - monophase</td></tr>";
}
?>
</table>
<p>&nbsp;</p>
<p>
  <?php
$sql33M = "SELECT COUNT(*) AS nbres, 
       SUM(f.totalttc) AS totalttc, 
       SUM(f.ortc) AS ortc, 
       SUM(f.impayee) AS impayee, 
       SUM(f.Pre) AS Pre, 
       SUM(f.totalnet) AS totalnet, 
       SUM(f.report) AS report
FROM $tv_facturation f 
WHERE f.fannee='$annee1rp'  
  AND f.nserie='$nserie1' 
  AND f.st='E' 
  AND f.idf NOT IN (
      SELECT idf 
      FROM $tbl_paiement 
      WHERE YEAR(date)='$annee1rp'
  ) 
  AND f.Tarif=10";   
$req33M = mysqli_query($linki, $sql33M);
// Vérification de l'erreur
if (!$req33M) {
    echo "Erreur MySQL pour requête MOYENS TENSION: " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" > TOTAL A RECOUVRER DES MOYENS TENSION <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#96d947">
    <td width="10%" align="center" bgcolor="#CC0000">&nbsp;</td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
    <td width="9%" align="center" bgcolor="#CC0000"><font color="#FFFFFF"><strong>A RECOUVRER</strong></font></td>
  </tr>
  <?php
if ($req33M) {
    while($data33M = mysqli_fetch_array($req33M)) { // Start looping table row 
?>
  <tr>
    <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_mt.php" class="btn btn-sm btn-success">Edit </a></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33M['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33M['totalttc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><?php echo $data33M['impayee'];?></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33M['ortc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33M['Pre'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33M['totalnet'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33M['report'];?></em></td>
  </tr>
  <?php
    }
} else {
    echo "<tr><td colspan='8' bgcolor='#FFFFFF'>Aucune donnée disponible pour les moyens tension</td></tr>";
}
?>
</table>
<p>&nbsp;</p>
<p>
  <?php
$sql3 = "SELECT COUNT(*) AS nbres, 
       SUM(f.totalttc) AS totalttc, 
       SUM(f.ortc) AS ortc, 
       SUM(f.impayee) AS impayee, 
       SUM(f.Pre) AS Pre, 
       SUM(f.totalnet) AS totalnet, 
       SUM(f.report) AS report
FROM $tv_facturation f 
WHERE f.fannee='$annee1rp'  
  AND f.nserie='$nserie1' 
  AND f.st='E' 
  AND f.idf NOT IN (
      SELECT idf 
      FROM $tbl_paiement 
      WHERE YEAR(date)='$annee1rp'
  )";  
$req3 = mysqli_query($linki, $sql3);
// Vérification de l'erreur
if (!$req3) {
    echo "Erreur MySQL pour requête MONTANT TOTAL: " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" >  MONTANT TOTAL A RECOUVRER   <?php echo $nserie1.'/'.$annee1rp; ?></p>
  <p align="center" >&nbsp;</p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#3071AA">
    <td width="9%" align="center">&nbsp;</td>
    <td width="8%" align="center"><font color="#FFFFFF" size="3"><strong>Nb client </strong></font></td>
    <td width="15%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="13%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="12%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="13%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="16%" align="center"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
    <td width="14%" align="center"><font color="#FFFFFF"><strong>A RECOUVRER</strong></font></td>
  </tr>
  <?php
if ($req3) {
    while($data3 = mysqli_fetch_array($req3)) { // Start looping table row 
?>
  <tr>
    <td height="43"  bgcolor="#FFFFFF">&nbsp;</td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['totalttc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><?php echo $data3['impayee'];?></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['ortc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['Pre'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['totalnet'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['report'];?></em></td>
  </tr>
  <?php
    }
} else {
    echo "<tr><td colspan='8' bgcolor='#FFFFFF'>Aucune donnée disponible pour le montant total</td></tr>";
}
?>
</table>
<p>
  <?php
$sql33 = "SELECT COUNT(*) AS nbres, 
       SUM(cons1) AS cons1, 
       SUM(cons2) AS cons2, 
       SUM(cons) AS cons, 
       SUM(mont1) AS mont1,
       SUM(mont2) AS mont2,
       SUM(puisct) AS puisct, 
       SUM(totalht) AS totalht, 
       SUM(tax) AS tax, 
       SUM(totalttc) AS totalttc, 
       SUM(ortc) AS ortc, 
       SUM(impayee) AS impayee, 
       SUM(Pre) AS Pre, 
       SUM(totalnet) AS totalnet
FROM $tv_facturation 
WHERE fannee='$annee1rp' 
  AND nserie='$nserie1'";   
$req33 = mysqli_query($linki, $sql33);
// Vérification de l'erreur
if (!$req33) {
    echo "Erreur MySQL pour dernière requête: " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" >&nbsp;</p>
</H2>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center"></div></td>
  </tr>
  <tr>
    <td height="21">&nbsp;</td>
  </tr>
  <tr>
    <td height="21"><?php
include_once('pied.php');
?></td>
  </tr>
</table>
<p></p>
</body>
</html>