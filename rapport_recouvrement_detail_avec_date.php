<?php
require 'session.php';
require 'fonction.php';
require 'configuration.php';

// Vérifiez si les champs du formulaire sont vides
if (isset($_REQUEST['moisSelect']) && isset($_REQUEST['anneeSelect'])) {
    $nserie1 = $_REQUEST['moisSelect'];
    $annee1rp = $_REQUEST['anneeSelect'];
} else {
    // Si les champs sont vides, utilisez les valeurs par défaut
    $nserie1 = $cserie;
    $annee1rp = $annee_recouvrement;
}

// Redirigez vers la même page avec les paramètres mis à jour si les champs sont vides
if (empty($nserie1) || empty($annee1rp)) {
    header("Location: " . $_SERVER['PHP_SELF'] . "?mois=" . urlencode($nserie1) . "&annee=" . urlencode($annee1rp));
    exit();
}

// Tableaux pour stocker les valeurs exactes affichées
$val_mosquees = ['nbres' => 0, 'totalttc' => 0, 'impayee' => 0, 'ortc' => 0, 'Pre' => 0, 'totalnet' => 0, 'report' => 0];
$val_agents = ['nbres' => 0, 'totalttc' => 0, 'impayee' => 0, 'ortc' => 0, 'Pre' => 0, 'totalnet' => 0, 'report' => 0];
$val_triphases = ['nbres' => 0, 'totalttc' => 0, 'impayee' => 0, 'ortc' => 0, 'Pre' => 0, 'totalnet' => 0, 'report' => 0];
$val_bt = ['nbres' => 0, 'totalttc' => 0, 'impayee' => 0, 'ortc' => 0, 'Pre' => 0, 'totalnet' => 0, 'report' => 0];
$val_mt = ['nbres' => 0, 'totalttc' => 0, 'impayee' => 0, 'ortc' => 0, 'Pre' => 0, 'totalnet' => 0, 'report' => 0];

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
    $sql = "SELECT  COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, SUM(f.report) AS report,  any_value(f.refcommune) as refcommune , any_value(f.nserie) , any_value(f.fannee) , any_value(f.id) , any_value(f.st)  FROM $tv_facturation f where f.fannee='$annee1rp'  and f.nserie='$nserie1' and f.st='E' and f.idf NOT IN(SELECT idf FROM $tbl_paiement where YEAR(date)='$annee1rp') GROUP BY f.refcommune ";
    $req=mysqli_query($linki,$sql);
    ?>
<div class="panel-body"> <a href="rapport_recouvrementimp_detail.php?an=<?php echo md5(microtime()).$annee1rp;?>&ns=<?php echo md5(microtime()).$nserie1;?>" target="_blank"><img src="images/imprimante.png" width="50" height="30"></a>| <a href="rapport_recouvrement.php" class="btn btn-sm btn-success" > RECAP : Montant à recouvrer </a> | <a href="rapport_recouvrement_detail.php" class="btn btn-sm btn-success" > RECAP : Montant à recouvrer avec détail </a> |</div>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
    <select name="moisSelect" id="mois">
        <option value="">Sélectionnez un mois</option>
        <?php
        // Générer des options pour les mois
        $mois = [
            '01' => 'Janvier', '02' => 'Février', '03' => 'Mars', '04' => 'Avril',
            '05' => 'Mai', '06' => 'Juin', '07' => 'Juillet', '08' => 'Août',
            '09' => 'Septembre', '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre'
        ];
        foreach ($mois as $numero => $nom) {
            echo "<option value=\"$numero\" " . ($nserie1 == $numero ? 'selected' : '') . ">$nom</option>";
        }
        ?>
    </select>
    <select name="anneeSelect" id="annee">
        <option value="">Sélectionnez une année</option>
        <?php
        // Générer des options pour les années
        $anneeActuelle = date('Y');
        for ($i = $anneeActuelle; $i >= 2000; $i--) {
            echo "<option value=\"$i\" " . ($annee1rp == $i ? 'selected' : '') . ">$i</option>";
        }
        ?>
    </select>
    <input type="submit" value="Submit">
</form>

<p>&nbsp; </p>
<H2> <p align="center" >  RECAPITULATIF RECOUVREMENT PAR SECTEUR  <?php echo $nserie1.'/'.$annee1rp; ?> </p> </H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
    <tr bgcolor="#3071AA">
        <td width="15%" align="center"><strong><font color="#FFFFFF" size="4">SECTEUR</font></strong></td>
        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nb client </strong></font></td>
        <td width="9%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
        <td width="10%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
        <td width="10%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
        <td width="10%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
        <td width="10%" align="center"><font color="#FFFFFF"><strong>TT NET</strong></font></td>
        <td width="9%" align="center"><font color="#FFFFFF"><strong>A RECOUVRER</strong></font></td>
    </tr>
    <?php
    while($data=mysqli_fetch_array($req)){ // Start looping table row
        ?>
        <tr>
            <td  bgcolor="#FFFFFF"><em><?php $RefCommune=$data['refcommune'];

                    $sql3 = "SELECT * FROM commune where ref_com=$RefCommune";
                    $result3 = mysqli_query($linki,$sql3);
                    while ($row3 = mysqli_fetch_assoc($result3)) {
                        echo $secteur=$row3['commune'];
                    }

                    ?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['nbres'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['totalttc'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['ortc'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $data['impayee'];?></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['Pre'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['totalnet'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data['report'];?></em></td>
        </tr>
        <?php
    }

    ?>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>
    <?php

    $sql2 = "SELECT  COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, SUM(f.report) AS report, any_value(f.RefLocalite) as RefLocalite , any_value(f.nserie) , any_value(f.fannee) , any_value(f.id) , any_value(f.st) FROM $tv_facturation f where f.fannee='$annee1rp'  and f.nserie='$nserie1' and f.st='E' and f.idf NOT IN(SELECT idf FROM $tbl_paiement where YEAR(date)='$annee1rp') GROUP BY f.RefLocalite";

    $req2=mysqli_query($linki,$sql2);
    ?>
</p>
<H2>
    <p align="center" > RECAPITULATIF RECOUVREMENT PAR VILLE  <?php echo $nserie1.'/'.$annee1rp; ?></p>
</H2>
<table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
    <tr bgcolor="#3071AA">
        <td width="15%" align="center" bgcolor="#FF00FF"><strong><font color="#FFFFFF" size="4">Ville</font></strong></td>
        <td width="9%" align="center" bgcolor="#FF00FF"><font color="#FFFFFF" size="3"><strong>Nb client </strong></font></td>
        <td width="9%" align="center" bgcolor="#FF00FF"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
        <td width="10%" align="center" bgcolor="#FF00FF"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
        <td width="10%" align="center" bgcolor="#FF00FF"><strong><font color="#FFFFFF">ORTC</font></strong></td>
        <td width="10%" align="center" bgcolor="#FF00FF"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
        <td width="10%" align="center" bgcolor="#FF00FF"><font color="#FFFFFF"><strong>Montant NET </strong></font></td>
        <td width="9%" align="center" bgcolor="#FF00FF"><font color="#FFFFFF"><strong>A RECOUVRER</strong></font></td>
    </tr>
    <?php
    while($data2=mysqli_fetch_array($req2)){ // Start looping table row
        ?>
        <tr>
            <td  bgcolor="#FFFFFF"><em>
                    <?php $RefLocalite=$data2['RefLocalite'];

                    $sql32 = "SELECT * FROM ville where refville=$RefLocalite";
                    $result32 = mysqli_query($linki,$sql32);
                    while ($row32 = mysqli_fetch_assoc($result32)) {
                        echo $ville=$row32['ville'];
                    }

                    ?>
                </em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['nbres'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['totalttc'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><?php echo $data2['impayee'];?></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['ortc'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['Pre'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['totalnet'];?></em></td>
            <td align="center" bgcolor="#FFFFFF"><em><?php echo $data2['report'];?></em></td>
        </tr>
        <?php
    }
    ?>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>
    <?php
    // SECTION MOSQUÉES
    $sql33i = "SELECT  COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, SUM(f.report) AS report,  any_value(f.RefLocalite) as RefLocalite, any_value(f.nserie) , any_value(f.fannee) , any_value(f.id) , any_value(f.st) FROM $tv_facturation f where f.fannee='$annee1rp'  and f.nserie='$nserie1' and f.st='E' and f.idf NOT IN(SELECT idf FROM $tbl_paiement where YEAR(date)='$annee1rp') and f.Tarif=3";
    $req33i=mysqli_query($linki,$sql33i);
    $data33i=mysqli_fetch_array($req33i);
    
    // Stocker les valeurs à afficher
    $val_mosquees['nbres'] = $data33i['nbres'];
    $val_mosquees['totalttc'] = $data33i['totalttc'];
    $val_mosquees['ortc'] = $data33i['ortc'];
    $val_mosquees['impayee'] = $data33i['impayee'];
    $val_mosquees['Pre'] = $data33i['Pre'];
    $val_mosquees['totalnet'] = $data33i['totalnet'];
    $val_mosquees['report'] = $data33i['totalnet'];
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
    <tr>
        <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_ms.php" class="btn btn-sm btn-success">Edit </a></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mosquees['nbres'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mosquees['totalttc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><?php echo $val_mosquees['impayee'];?></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mosquees['ortc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mosquees['Pre'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mosquees['totalnet'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mosquees['report'];?></em></td>
    </tr>
</table>
<p>&nbsp;</p>
<p>
    <?php
    // SECTION AGENTS & RETRAITES
    $sql33A = "SELECT  COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, SUM(f.report) AS report,  any_value(f.RefLocalite) as RefLocalite, any_value(f.nserie) , any_value(f.fannee) , any_value(f.id) , any_value(f.st) FROM $tv_facturation f where f.fannee='$annee1rp'  and f.nserie='$nserie1' and f.st='E' and f.idf NOT IN(SELECT idf FROM $tbl_paiement where YEAR(date)='$annee1rp') and (f.Tarif=6 OR f.Tarif=7 or f.Tarif=8  or f.Tarif=9 or f.Tarif=11)";
    $req33A=mysqli_query($linki,$sql33A);
    $data33A=mysqli_fetch_array($req33A);
    
    // Stocker les valeurs à afficher
    $val_agents['nbres'] = $data33A['nbres'];
    $val_agents['totalttc'] = $data33A['totalttc'];
    $val_agents['ortc'] = $data33A['ortc'];
    $val_agents['impayee'] = $data33A['impayee'];
    $val_agents['Pre'] = $data33A['Pre'];
    $val_agents['totalnet'] = $data33A['totalnet'];
    $val_agents['report'] = $data33A['totalnet'];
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
    <tr>
        <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_a.php" class="btn btn-sm btn-success">Edit </a></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_agents['nbres'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_agents['totalttc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><?php echo $val_agents['impayee'];?></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_agents['ortc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_agents['Pre'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_agents['totalnet'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_agents['report'];?></em></td>
    </tr>
</table>
<p>&nbsp;</p>
<p>
    <?php
    // SECTION TRIPHASES
    $sql33T = "SELECT  COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, SUM(f.report) AS report,  any_value(f.RefLocalite) as RefLocalite, any_value(f.nserie) , any_value(f.fannee) , any_value(f.id) , any_value(f.st) FROM $tv_facturation f where f.fannee='$annee1rp'  and f.nserie='$nserie1' and f.st='E' and f.idf NOT IN(SELECT idf FROM $tbl_paiement where YEAR(date)='$annee1rp') and (f.Tarif=1 or f.Tarif=5 or f.Tarif=12)";
    $req33T=mysqli_query($linki,$sql33T);
    $data33T=mysqli_fetch_array($req33T);
    
    // Stocker les valeurs à afficher
    $val_triphases['nbres'] = $data33T['nbres'];
    $val_triphases['totalttc'] = $data33T['totalttc'];
    $val_triphases['ortc'] = $data33T['ortc'];
    $val_triphases['impayee'] = $data33T['impayee'];
    $val_triphases['Pre'] = $data33T['Pre'];
    $val_triphases['totalnet'] = $data33T['totalnet'];
    $val_triphases['report'] = $data33T['totalnet'];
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
    <tr>
        <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_t.php" class="btn btn-sm btn-success">Edit </a></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_triphases['nbres'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_triphases['totalttc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><?php echo $val_triphases['impayee'];?></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_triphases['ortc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_triphases['Pre'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_triphases['totalnet'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_triphases['totalnet'];?></em></td>
    </tr>
</table>
<p></p>
<p>

<p>
    <?php
    // SECTION BASES TENSION - MONOPHASE
    $sql33B = "SELECT  COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, SUM(f.report) AS report,  any_value(f.RefLocalite) as RefLocalite, any_value(f.nserie) , any_value(f.fannee) , any_value(f.id) , any_value(f.st) FROM $tv_facturation f where f.fannee='$annee1rp'  and f.nserie='$nserie1' and f.st='E' and f.idf NOT IN(SELECT idf FROM $tbl_paiement where YEAR(date)='$annee1rp') and ( f.Tarif=2 or f.Tarif=4)";
    $req33B=mysqli_query($linki,$sql33B);
    $data33B=mysqli_fetch_array($req33B);
    
    // Stocker les valeurs de base
    $val_bt['nbres'] = $data33B['nbres'];
    $val_bt['totalttc'] = $data33B['totalttc'];
    $val_bt['ortc'] = $data33B['ortc'];
    $val_bt['impayee'] = $data33B['impayee'];
    $val_bt['Pre'] = $data33B['Pre'];
    
    // Calcul spécial pour cette section
    $montantNetBT = (float)$data33B['ortc'] + (float)$data33B['impayee'] + (float)$data33B['totalttc'] + (float)$data33B['Pre'];
    $val_bt['totalnet'] = $montantNetBT; // Valeur calculée pour affichage
    $val_bt['report'] = $montantNetBT; // Valeur calculée pour affichage
    ?>
</p>

<H2>
    <p align="center" > TOTAL A RECOUVRER DES BASES TENSION   - MONOPHASE <?php echo $nserie1.'/'.$annee1rp; ?></p>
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
    <tr>
        <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_bt.php" class="btn btn-sm btn-success">Edit </a></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_bt['nbres'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_bt['totalttc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><?php echo $val_bt['impayee'];?></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_bt['ortc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_bt['Pre'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_bt['totalnet'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_bt['totalnet'];?></em></td>
    </tr>
</table>

<p>&nbsp;</p>


<p>
    <?php
    // SECTION MOYENS TENSION
    $sql33M = "SELECT  COUNT(*) AS nbres, SUM(f.totalttc) AS totalttc, SUM(f.ortc) AS ortc, SUM(f.impayee) AS impayee, SUM(f.Pre) AS Pre, SUM(f.totalnet) AS totalnet, SUM(f.report) AS report,  any_value(f.RefLocalite) as RefLocalite, any_value(f.nserie) , any_value(f.fannee) , any_value(f.id) , any_value(f.st) FROM $tv_facturation f where f.fannee='$annee1rp'  and f.nserie='$nserie1' and f.st='E' and f.idf NOT IN(SELECT idf FROM $tbl_paiement where YEAR(date)='$annee1rp') and f.Tarif=10";
    $req33M=mysqli_query($linki,$sql33M);
    $data33M=mysqli_fetch_array($req33M);
    
    // Stocker les valeurs à afficher
    $val_mt['nbres'] = $data33M['nbres'];
    $val_mt['totalttc'] = $data33M['totalttc'];
    $val_mt['ortc'] = $data33M['ortc'];
    $val_mt['impayee'] = $data33M['impayee'];
    $val_mt['Pre'] = $data33M['Pre'];
    $val_mt['totalnet'] = $data33M['totalnet'];
    $val_mt['report'] = $data33M['totalnet'];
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
    <tr>
        <td  bgcolor="#FFFFFF"><a href="rapport_recouvrement_detail_mt.php" class="btn btn-sm btn-success">Edit </a></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mt['nbres'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mt['totalttc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><?php echo $val_mt['impayee'];?></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mt['ortc'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mt['Pre'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mt['totalnet'];?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $val_mt['totalnet'];?></em></td>
    </tr>
</table>
<p>&nbsp;</p>

<!-- Section pour le total à recouvrer -->
<p>&nbsp;</p>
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
    // Calcul du total à partir des tableaux de valeurs
    $total_nbres = intval($val_mosquees['nbres']) + intval($val_agents['nbres']) + intval($val_triphases['nbres']) + intval($val_bt['nbres']) + intval($val_mt['nbres']);
    $total_totalttc = doubleval($val_mosquees['totalttc']) + doubleval($val_agents['totalttc']) + doubleval($val_triphases['totalttc']) + doubleval($val_bt['totalttc']) + doubleval($val_mt['totalttc']);
    $total_impayee = doubleval($val_mosquees['impayee']) + doubleval($val_agents['impayee']) + doubleval($val_triphases['impayee']) + doubleval($val_bt['impayee']) + doubleval($val_mt['impayee']);
    $total_ortc = doubleval($val_mosquees['ortc']) + doubleval($val_agents['ortc']) + doubleval($val_triphases['ortc']) + doubleval($val_bt['ortc']) + doubleval($val_mt['ortc']);
    $total_pre = doubleval($val_mosquees['Pre']) + doubleval($val_agents['Pre']) + doubleval($val_triphases['Pre']) + doubleval($val_bt['Pre']) + doubleval($val_mt['Pre']);
    $total_totalnet = doubleval($val_mosquees['totalnet']) + doubleval($val_agents['totalnet']) + doubleval($val_triphases['totalnet']) + doubleval($val_bt['totalnet']) + doubleval($val_mt['totalnet']);
    $total_report = doubleval($val_mosquees['report']) + doubleval($val_agents['report']) + doubleval($val_triphases['report']) + doubleval($val_bt['report']) + doubleval($val_mt['report']);

    ?>
    <tr>
        <td height="43" bgcolor="#FFFFFF">&nbsp;</td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $total_nbres; ?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $total_totalttc; ?></em></td>
        <td align="center" bgcolor="#FFFFFF"><?php echo $total_impayee; ?></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $total_ortc; ?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $total_pre; ?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $total_totalnet; ?></em></td>
        <td align="center" bgcolor="#FFFFFF"><em><?php echo $total_report; ?></em></td>
    </tr>
</table>

<p>
    <?php
    $sql33 = "SELECT COUNT(*) AS nbres, SUM(cons1) AS cons1, SUM(cons2) AS cons2, SUM(cons) AS cons, SUM(mont1) AS mont1,SUM(mont2) AS mont2,SUM(puisct) AS puisct, SUM(totalht) AS totalht, SUM(tax) AS tax, SUM(totalttc) AS totalttc, SUM(ortc) AS ortc, SUM(impayee) AS impayee, SUM(Pre) AS Pre, SUM(totalnet) AS totalnet, any_value(RefLocalite) , any_value(nserie) , any_value(fannee) , any_value(Tarif), any_value(st) FROM $tv_facturation where  fannee='$annee1rp'  and nserie='$nserie1' and st!='S'";
    $req33=mysqli_query($linki,$sql33);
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