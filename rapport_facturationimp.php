<?php
require 'session.php';
require 'fonction.php';
$nserie1 = $_REQUEST["ns"];
$annee1rp = $_REQUEST["an"];
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Document sans titre</title>
</head>
<body>
 <p>
   <?php
// Inclusion du fichier de configuration pour la connexion à la base de données
require 'configuration.php';

// Vérification et définition de la table de facturation
if (!isset($tv_facturation) || empty($tv_facturation)) {
    $tv_facturation = "facturation";
}

// Première requête: récapitulatif par commune
$sql = "SELECT COUNT(*) AS nbres, SUM(cons1) AS cons1, SUM(cons2) AS cons2, SUM(cons) AS cons, 
        SUM(mont1) AS mont1, SUM(mont2) AS mont2, SUM(puisct) AS puisct, SUM(totalht) AS totalht, 
        SUM(tax) AS tax, SUM(totalttc) AS totalttc, SUM(ortc) AS ortc, SUM(impayee) AS impayee, 
        SUM(Pre) AS Pre, SUM(totalnet) AS totalnet, refcommune, nserie, fannee 
        FROM $tv_facturation 
        WHERE fannee = '$annee1rp' AND nserie = '$nserie1' 
        GROUP BY refcommune";
$req = mysqli_query($linki, $sql);
if (!$req) {
    echo "Erreur MySQL (requête principale): " . mysqli_error($linki);
}
?>
 </p>
 <p>&nbsp; </p>
<H2> <p align="center" >  RECAPITULATIF FACTURATION PAR SECTEUR  <?php echo $nserie1.'/'.$annee1rp; ?></p> </H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
   <tr bgcolor="#3071AA">
    <td width="15%" align="center"><strong><font color="#FFFFFF" size="4">SECTEUR</font></strong></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nb client </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="10%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="10%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
  </tr>
   <?php
// Vérification que $req n'est pas false avant d'exécuter mysqli_fetch_array
if ($req) {
    while ($data = mysqli_fetch_array($req)) { // Boucle sur les résultats
?>
   <tr>
     <td  bgcolor="#FFFFFF"><em><?php 
     $RefCommune = $data['refcommune'];
     
     $sql3 = "SELECT * FROM commune WHERE ref_com = $RefCommune";
     $result3 = mysqli_query($linki, $sql3);
     
     if ($result3) {
         while ($row3 = mysqli_fetch_assoc($result3)) {
             echo $secteur = $row3['commune'];
         }
     } else {
         echo "Erreur dans la récupération des communes: " . mysqli_error($linki);
     }
     ?></em></td>
     <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['nbres'];?></em></td>
     <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['cons'];?></em></td>
     <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['totalht'];?></em></td>
     <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['tax'];?></em></td>
     <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['totalttc'];?></em></td>
     <td align="center" bgcolor="#FFFFFF"><?php echo $data['impayee'];?></td>
     <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['ortc'];?></em></td>
     <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['Pre'];?></em></td>
     <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['totalnet'];?></em></td>
   </tr>
   <?php
    }
}
?>
</table>

<p>&nbsp;</p>
<p>
  <?php 
// Requête pour les détails des consommations par secteur
require 'configuration.php';
$sql11 = "SELECT COUNT(*) AS nbres, SUM(cons1) AS cons1, SUM(cons2) AS cons2, SUM(cons) AS cons,
          SUM(mont1) AS mont1, SUM(mont2) AS mont2, SUM(puisct) AS puisct, SUM(totalht) AS totalht,
          SUM(tax) AS tax, SUM(totalttc) AS totalttc, SUM(ortc) AS ortc, SUM(impayee) AS impayee,
          SUM(Pre) AS Pre, SUM(totalnet) AS totalnet, refcommune, 
          ANY_VALUE(nserie) AS nserie,
          ANY_VALUE(fannee) AS fannee,
          ANY_VALUE(Tarif) AS Tarif,
          ANY_VALUE(st) AS st
          FROM $tv_facturation 
          WHERE fannee = '$annee1rp' AND nserie = '$nserie1'
          GROUP BY refcommune";
$req11 = mysqli_query($linki, $sql11);
if (!$req11) {
    echo "Erreur MySQL (détails consommations): " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" >  DETAILLE  DES CONSOMMATIONS PAR SECTEUR <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#3071AA">
    <td width="10%" align="center"><strong><font color="#FFFFFF" size="4">SECTEUR</font></strong></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Puis Sct</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="15%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
  </tr>
  <?php
// Vérification que $req11 n'est pas false avant d'exécuter mysqli_fetch_array
if ($req11) {
    while ($data11 = mysqli_fetch_array($req11)) { // Boucle sur les résultats
?>
  <tr>
    <td  bgcolor="#FFFFFF"><em>
      <?php 
      $RefCommune = $data11['refcommune'];
      
      $sql3 = "SELECT * FROM commune WHERE ref_com = $RefCommune";
      $result3 = mysqli_query($linki, $sql3);
      
      if ($result3) {
          while ($row3 = mysqli_fetch_assoc($result3)) {
              echo $secteur = $row3['commune'];
          }
      } else {
          echo "Erreur dans la récupération des communes: " . mysqli_error($linki);
      }
      ?>
    </em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['cons'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['cons1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['cons2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['mont1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['mont2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['puisct'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['totalht'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['tax'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data11['totalttc'];?></em></td>
  </tr>
  <?php
    }
}
?>
</table>

<p>&nbsp;</p>
<p>
  <?php
// Requête pour le récapitulatif par ville
$sql2 = "SELECT COUNT(*) AS nbres, SUM(cons1) AS cons1, SUM(cons2) AS cons2, SUM(cons) AS cons, 
         SUM(mont1) AS mont1, SUM(mont2) AS mont2, SUM(puisct) AS puisct, SUM(totalht) AS totalht, 
         SUM(tax) AS tax, SUM(totalttc) AS totalttc, SUM(ortc) AS ortc, SUM(impayee) AS impayee, 
         SUM(Pre) AS Pre, SUM(totalnet) AS totalnet, RefLocalite, nserie, fannee 
         FROM $tv_facturation 
         WHERE fannee = '$annee1rp' AND nserie = '$nserie1' 
         GROUP BY RefLocalite";  
$req2 = mysqli_query($linki, $sql2);
if (!$req2) {
    echo "Erreur MySQL (récapitulatif par ville): " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" > RECAPITULATIF FACTURATION PAR VILLE  <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#3071AA">
    <td width="15%" align="center"><strong><font color="#FFFFFF" size="4">SECTEUR</font></strong></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nb client </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="10%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="10%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
  </tr>
  <?php
// Vérification que $req2 n'est pas false avant d'exécuter mysqli_fetch_array
if ($req2) {
    while ($data2 = mysqli_fetch_array($req2)) { // Boucle sur les résultats
?>
  <tr>
    <td  bgcolor="#FFFFFF"><em>
      <?php 
      $RefLocalite = $data2['RefLocalite'];
      
      $sql32 = "SELECT * FROM ville WHERE refville = $RefLocalite";
      $result32 = mysqli_query($linki, $sql32);
      
      if ($result32) {
          while ($row32 = mysqli_fetch_assoc($result32)) {
              echo $ville = $row32['ville'];
          }
      } else {
          echo "Erreur dans la récupération des villes: " . mysqli_error($linki);
      }
      ?>
    </em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['cons'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['totalht'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['tax'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['totalttc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><?php echo $data2['impayee'];?></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['ortc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['Pre'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['totalnet'];?></em></td>
  </tr>
  <?php
    }
}
?>
</table>

<p>&nbsp;</p>
<p>
  <?php
// Requête pour les détails des consommations par ville
$sql22 = "SELECT COUNT(*) AS nbres, SUM(cons1) AS cons1, SUM(cons2) AS cons2, SUM(cons) AS cons, 
          SUM(mont1) AS mont1, SUM(mont2) AS mont2, SUM(puisct) AS puisct, SUM(totalht) AS totalht, 
          SUM(tax) AS tax, SUM(totalttc) AS totalttc, SUM(ortc) AS ortc, SUM(impayee) AS impayee, 
          SUM(Pre) AS Pre, SUM(totalnet) AS totalnet, RefLocalite, 
          ANY_VALUE(nserie) AS nserie, 
          ANY_VALUE(fannee) AS fannee, 
          ANY_VALUE(Tarif) AS Tarif, 
          ANY_VALUE(st) AS st 
          FROM $tv_facturation 
          WHERE fannee = '$annee1rp' AND nserie = '$nserie1' 
          GROUP BY RefLocalite";  
$req22 = mysqli_query($linki, $sql22);
if (!$req22) {
    echo "Erreur MySQL (détails consommations par ville): " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" >DETAILLE  DES CONSOMMATIONS PAR VILLE <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#3071AA">
    <td width="10%" align="center"><strong><font color="#FFFFFF" size="4">VILLE</font></strong></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Puis Sct</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="15%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
  </tr>
  <?php
// Vérification que $req22 n'est pas false avant d'exécuter mysqli_fetch_array
if ($req22) {
    while ($data22 = mysqli_fetch_array($req22)) { // Boucle sur les résultats
?>
  <tr>
    <td  bgcolor="#FFFFFF"><em>
      <?php 
      $RefLocalite = $data22['RefLocalite'];
      
      $sql322 = "SELECT * FROM ville WHERE refville = $RefLocalite";
      $result322 = mysqli_query($linki, $sql322);
      
      if ($result322) {
          while ($row322 = mysqli_fetch_assoc($result322)) {
              echo $ville = $row322['ville'];
          }
      } else {
          echo "Erreur dans la récupération des villes: " . mysqli_error($linki);
      }
      ?>
    </em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['cons'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['cons1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['cons2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['mont1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['mont2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['puisct'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['totalht'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['tax'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data22['totalttc'];?></em></td>
  </tr>
  <?php
    }
}
?>
</table>
<p>
  <?php
// Requête pour le total des mosquées
$sql33i = "SELECT 
COUNT(*) AS nbres,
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
WHERE fannee = '$annee1rp' 
AND nserie = '$nserie1' 
AND Tarif = 3";
$req33i = mysqli_query($linki, $sql33i);
if (!$req33i) {
    echo "Erreur MySQL (statistiques mosquées): " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" > TOTAL DES MOSQUEES <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#96d947">
    <td width="10%" align="center">&nbsp;</td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Puis Sct</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
  </tr>
  <?php
// Vérification que $req33i n'est pas false avant d'exécuter mysqli_fetch_array
if ($req33i) {
    while ($data33i = mysqli_fetch_array($req33i)) { // Boucle sur les résultats
?>
  <tr>
    <td  bgcolor="#FFFFFF">&nbsp;</td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['cons'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['cons1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['cons2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['mont1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['mont2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['puisct'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['totalht'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['tax'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['totalttc'];?></em></td>
  </tr>
  <?php
    }
}
?>
</table>

<p>
  <?php
// Requête pour le total des mosquées
$sql33i = "SELECT 
COUNT(*) AS nbres,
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
WHERE fannee = '$annee1rp' 
AND nserie = '$nserie1' 
AND Tarif = 3";
$req33i = mysqli_query($linki, $sql33i);
if (!$req33i) {
    echo "Erreur MySQL (statistiques mosquées): " . mysqli_error($linki);
}
?>
</p>

<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#96d947">
    <td width="10%" align="center">&nbsp;</td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Puis Sct</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
  </tr>
  <?php
// Vérification que $req33i n'est pas false avant d'exécuter mysqli_fetch_array
if ($req33i) {
    while ($data33i = mysqli_fetch_array($req33i)) { // Boucle sur les résultats
?>
  <tr>
    <td  bgcolor="#FFFFFF">&nbsp;</td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['cons'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['cons1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['cons2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['mont1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['mont2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['puisct'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['totalht'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['tax'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33i['totalttc'];?></em></td>
  </tr>
  <?php
    }
}
?>
</table>

<p>&nbsp;</p>
<p>
  <?php
// Requête pour le total des agents et retraités
// CORRECTION DE LA REQUÊTE PROBLÉMATIQUE
$sql33A = "SELECT 
COUNT(*) AS nbres,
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
WHERE fannee = '$annee1rp' 
AND nserie = '$nserie1' 
AND (Tarif = 6 OR Tarif = 7 OR Tarif = 8 OR Tarif = 9 OR Tarif = 11) 
AND st != 'S'";
$req33A = mysqli_query($linki, $sql33A);
if (!$req33A) {
    echo "Erreur MySQL (statistiques agents): " . mysqli_error($linki);
}
?>
</p>
<H2>
  <p align="center" > TOTAL DES AGENTS &amp; RETRAITES <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#96d947">
    <td width="10%" align="center">&nbsp;</td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Puis Sct</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
  </tr>
  <?php
// Vérification que $req33A n'est pas false avant d'exécuter mysqli_fetch_array
if ($req33A) {
    while ($data33A = mysqli_fetch_array($req33A)) { // Boucle sur les résultats
?>
  <tr>
    <td  bgcolor="#FFFFFF">&nbsp;</td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['cons'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['cons1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['cons2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['mont1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['mont2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['puisct'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['totalht'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['tax'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33A['totalttc'];?></em></td>
  </tr>
  <?php
    }
}
?>
</table>
<?php
// Requête pour la facturation totale
// CORRECTION DE LA REQUÊTE PROBLÉMATIQUE
$sql3 = "SELECT 
COUNT(*) AS nbres,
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
WHERE fannee = '$annee1rp' 
AND nserie = '$nserie1' 
AND st != 'S'";
$req3 = mysqli_query($linki, $sql3);
if (!$req3) {
    echo "Erreur MySQL (facturation totale): " . mysqli_error($linki);
}
?>

<H2>
  <p align="center">FACTURATION TOTAL <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#3071AA">
    <td width="10%" align="center">&nbsp;</td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nb client </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
    <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="11%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
    <td width="12%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
    <td width="10%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
    <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
  </tr>
  <?php
// Vérification que $req3 n'est pas false avant d'exécuter mysqli_fetch_array
if ($req3) {
    while ($data3 = mysqli_fetch_array($req3)) { // Boucle sur les résultats
?>
  <tr>
    <td bgcolor="#FFFFFF">&nbsp;</td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['cons'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['totalht'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['tax'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['totalttc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><?php echo $data3['impayee'];?></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['ortc'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['Pre'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data3['totalnet'];?></em></td>
  </tr>
  <?php
    }
}
?>
</table>
<?php
// Requête pour les détails des consommations total
// CORRECTION DE LA REQUÊTE PROBLÉMATIQUE
$sql33 = "SELECT 
COUNT(*) AS nbres,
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
WHERE fannee = '$annee1rp' 
AND nserie = '$nserie1' 
AND st != 'S'";
$req33 = mysqli_query($linki, $sql33);
if (!$req33) {
    echo "Erreur MySQL (détails consommations total): " . mysqli_error($linki);
}
?>

<H2>
  <p align="center">DETAILLE DES CONSOMMATIONS TOTAL <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
  <tr bgcolor="#3071AA">
    <td width="10%" align="center">&nbsp;</td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS </strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 1</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>MT 2</strong></font></td>
    <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Puis Sct</strong></font></td>
    <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
    <td width="9%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
    <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
  </tr>
  <?php
// Vérification que $req33 n'est pas false avant d'exécuter mysqli_fetch_array
if ($req33) {
    while ($data33 = mysqli_fetch_array($req33)) { // Boucle sur les résultats
?>
  <tr>
    <td bgcolor="#FFFFFF">&nbsp;</td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['nbres'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['cons'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['cons1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['cons2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['mont1'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['mont2'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['puisct'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['totalht'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['tax'];?></em></td>
    <td align="center" bgcolor="#FFFFFF"><em><?php echo $data33['totalttc'];?></em></td>
  </tr>
  <?php
    }
}
// Fermeture de la connexion à la base de données
mysqli_close($linki);  
?>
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