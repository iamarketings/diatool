<?php
// Inclusion des fichiers requis
require 'session.php';
require 'fonction.php';

// Sécurisation des entrées
$nserie1 = isset($_POST['nserie']) ? mysqli_real_escape_string($linki, $_POST['nserie']) : '';
$annee1rp = isset($_POST['annee']) ? mysqli_real_escape_string($linki, $_POST['annee']) : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rapport de facturation</title>
</head>
<?php require("bienvenue.php"); ?>
<body>
<p>
<?php
require 'configuration.php';

// Requête pour le récapitulatif par secteur - Corrigée avec MAX() pour ONLY_FULL_GROUP_BY
$sql = "SELECT 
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
    SUM(totalnet) AS totalnet, 
    refcommune,
    MAX(nserie) AS nserie,
    MAX(fannee) AS fannee
FROM $tv_facturation 
WHERE fannee = ? AND nserie = ? 
GROUP BY refcommune";

if($stmt = mysqli_prepare($linki, $sql)) {
    mysqli_stmt_bind_param($stmt, "ss", $annee1rp, $nserie1);
    
    if(mysqli_stmt_execute($stmt)) {
        $req = mysqli_stmt_get_result($stmt);
?>
        <a href="rapport_facturationimp.php?an=<?= $annee1rp;?>&ns=<?= $nserie1;?>" target="_blank">
            <img src="images/imprimante.png" width="50" height="30">
        </a>
        </p>
        <p>&nbsp;</p>

        <H2><p align="center">RECAPITULATIF FACTURATION PAR SECTEUR <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p></H2>
        <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
            <tr bgcolor="#3071AA">
                <td width="15%" align="center"><strong><font color="#FFFFFF" size="4">SECTEUR</font></strong></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nb client</strong></font></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
                <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
                <td width="10%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
                <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
                <td width="10%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
                <td width="9%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
                <td width="10%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
                <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant NET</strong></font></td>
            </tr>
            <?php
            while($data = mysqli_fetch_array($req)) {
                // Récupération sécurisée des données de la commune
                $RefCommune = $data['refcommune'];
                $stmt_commune = mysqli_prepare($linki, "SELECT commune FROM commune WHERE ref_com = ?");
                mysqli_stmt_bind_param($stmt_commune, "i", $RefCommune);
                mysqli_stmt_execute($stmt_commune);
                $result_commune = mysqli_stmt_get_result($stmt_commune);
                $row_commune = mysqli_fetch_assoc($result_commune);
            ?>
                <tr>
                    <td bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($row_commune['commune']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['nbres']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['cons']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['totalht']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['tax']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['totalttc']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><?php echo htmlspecialchars($data['impayee']); ?></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['ortc']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['Pre']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data['totalnet']); ?></em></td>
                </tr>
            <?php
                mysqli_stmt_close($stmt_commune);
            }
            ?>
        </table>
<?php
    } else {
        echo "Erreur lors de l'exécution de la requête : " . mysqli_error($linki);
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Erreur de préparation de la requête : " . mysqli_error($linki);
}
?>
<?php
// DÉTAIL DES CONSOMMATIONS PAR SECTEUR
$sql11 = "SELECT 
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
    refcommune,
    MAX(nserie) AS nserie,
    MAX(fannee) AS fannee,
    MAX(Tarif) AS Tarif,
    MAX(st) AS st
FROM $tv_facturation 
WHERE fannee = ? AND nserie = ? 
GROUP BY refcommune";

if($stmt11 = mysqli_prepare($linki, $sql11)) {
    mysqli_stmt_bind_param($stmt11, "ss", $annee1rp, $nserie1);
    
    if(mysqli_stmt_execute($stmt11)) {
        $req11 = mysqli_stmt_get_result($stmt11);
?>
        <H2><p align="center">DETAILLE DES CONSOMMATIONS PAR SECTEUR <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p></H2>
        <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
            <tr bgcolor="#3071AA">
                <td width="10%" align="center"><strong><font color="#FFFFFF" size="4">SECTEUR</font></strong></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre</strong></font></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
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
            while($data11 = mysqli_fetch_array($req11)) {
                // Récupération sécurisée du nom de la commune
                $RefCommune = $data11['refcommune'];
                $stmt_commune = mysqli_prepare($linki, "SELECT commune FROM commune WHERE ref_com = ?");
                
                if($stmt_commune) {
                    mysqli_stmt_bind_param($stmt_commune, "i", $RefCommune);
                    mysqli_stmt_execute($stmt_commune);
                    $result_commune = mysqli_stmt_get_result($stmt_commune);
                    $row_commune = mysqli_fetch_assoc($result_commune);
            ?>
                    <tr>
                        <td bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($row_commune['commune']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['nbres']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['cons']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['cons1']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['cons2']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['mont1']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['mont2']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['puisct']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['totalht']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['tax']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data11['totalttc']); ?></em></td>
                    </tr>
            <?php
                    mysqli_stmt_close($stmt_commune);
                }
            }
            ?>
        </table>
<?php
    } else {
        echo "Erreur lors de l'exécution de la requête détaillée : " . mysqli_error($linki);
    }
    mysqli_stmt_close($stmt11);
} else {
    echo "Erreur de préparation de la requête détaillée : " . mysqli_error($linki);
}
?>

<?php
// RÉCAPITULATIF FACTURATION PAR VILLE
$sql2 = "SELECT 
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
    SUM(totalnet) AS totalnet, 
    RefLocalite,
    MAX(nserie) AS nserie,
    MAX(fannee) AS fannee
FROM $tv_facturation 
WHERE fannee = ? AND nserie = ? 
GROUP BY RefLocalite";

if($stmt2 = mysqli_prepare($linki, $sql2)) {
    mysqli_stmt_bind_param($stmt2, "ss", $annee1rp, $nserie1);
    
    if(mysqli_stmt_execute($stmt2)) {
        $req2 = mysqli_stmt_get_result($stmt2);
?>
        <H2><p align="center">RECAPITULATIF FACTURATION PAR VILLE <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p></H2>
        <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
            <tr bgcolor="#3071AA">
                <td width="15%" align="center"><strong><font color="#FFFFFF" size="4">VILLE</font></strong></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nb client</strong></font></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
                <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
                <td width="10%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
                <td width="10%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
                <td width="10%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
                <td width="9%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
                <td width="10%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
                <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant NET</strong></font></td>
            </tr>
            <?php
            while($data2 = mysqli_fetch_array($req2)) {
                // Récupération sécurisée du nom de la ville
                $RefLocalite = $data2['RefLocalite'];
                $stmt_ville = mysqli_prepare($linki, "SELECT ville FROM ville WHERE refville = ?");
                
                if($stmt_ville) {
                    mysqli_stmt_bind_param($stmt_ville, "i", $RefLocalite);
                    mysqli_stmt_execute($stmt_ville);
                    $result_ville = mysqli_stmt_get_result($stmt_ville);
                    $row_ville = mysqli_fetch_assoc($result_ville);
            ?>
                    <tr>
                        <td bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($row_ville['ville']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data2['nbres']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data2['cons']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data2['totalht']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data2['tax']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data2['totalttc']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><?php echo htmlspecialchars($data2['impayee']); ?></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data2['ortc']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data2['Pre']); ?></em></td>
                        <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data2['totalnet']); ?></em></td>
                    </tr>
            <?php
                    mysqli_stmt_close($stmt_ville);
                }
            }
            ?>
        </table>

        <?php
        // DÉTAIL DES CONSOMMATIONS PAR VILLE
        $sql22 = "SELECT 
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
            RefLocalite,
            MAX(nserie) AS nserie,
            MAX(fannee) AS fannee,
            MAX(Tarif) AS Tarif,
            MAX(st) AS st
        FROM $tv_facturation 
        WHERE fannee = ? AND nserie = ? 
        GROUP BY RefLocalite";

        if($stmt22 = mysqli_prepare($linki, $sql22)) {
            mysqli_stmt_bind_param($stmt22, "ss", $annee1rp, $nserie1);
            if(mysqli_stmt_execute($stmt22)) {
                $req22 = mysqli_stmt_get_result($stmt22);
        ?>
                <H2>
                    <p align="center">DETAILLE DES CONSOMMATIONS PAR VILLE <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p>
                </H2>
                <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
                    <tr bgcolor="#3071AA">
                        <td width="10%" align="center"><strong><font color="#FFFFFF" size="4">VILLE</font></strong></td>
                        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre</strong></font></td>
                        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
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
                    while($data22 = mysqli_fetch_array($req22)) {
                        $RefLocalite = $data22['RefLocalite'];
                        $stmt_ville2 = mysqli_prepare($linki, "SELECT ville FROM ville WHERE refville = ?");
                        if($stmt_ville2) {
                            mysqli_stmt_bind_param($stmt_ville2, "i", $RefLocalite);
                            mysqli_stmt_execute($stmt_ville2);
                            $result_ville2 = mysqli_stmt_get_result($stmt_ville2);
                            $row_ville2 = mysqli_fetch_assoc($result_ville2);
                    ?>
                            <tr>
                                <td bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($row_ville2['ville']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['nbres']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['cons']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['cons1']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['cons2']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['mont1']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['mont2']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['puisct']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['totalht']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['tax']); ?></em></td>
                                <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data22['totalttc']); ?></em></td>
                            </tr>
                    <?php
                            mysqli_stmt_close($stmt_ville2);
                        }
                    }
                    ?>
                </table>
        <?php
            }
            mysqli_stmt_close($stmt22);
        }
    }
    mysqli_stmt_close($stmt2);
}
?>
<?php
// TOTAL DES MOSQUÉES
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
    SUM(totalttc) AS totalttc
FROM $tv_facturation 
WHERE fannee = ? AND nserie = ? AND Tarif = 3";

if($stmt33i = mysqli_prepare($linki, $sql33i)) {
    mysqli_stmt_bind_param($stmt33i, "ss", $annee1rp, $nserie1);
    
    if(mysqli_stmt_execute($stmt33i)) {
        $req33i = mysqli_stmt_get_result($stmt33i);
?>
        <H2>
            <p align="center">TOTAL DES MOSQUEES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p>
        </H2>
        <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
            <tr bgcolor="#96d947">
                <td width="10%" align="center">&nbsp;</td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre</strong></font></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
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
            while($data33i = mysqli_fetch_array($req33i)) {
            ?>
                <tr>
                    <td bgcolor="#FFFFFF">&nbsp;</td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['nbres']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['cons']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['cons1']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['cons2']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['mont1']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['mont2']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['puisct']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['totalht']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['tax']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33i['totalttc']); ?></em></td>
                </tr>
            <?php
            }
            ?>
        </table>

        <?php
        // TOTAL DES AGENTS & RETRAITÉS
        $sql33A = "SELECT COUNT(*) AS nbres,
                  SUM(cons1) AS cons1,
                  SUM(cons2) AS cons2,
                  SUM(cons) AS cons,
                  SUM(mont1) AS mont1,
                  SUM(mont2) AS mont2,
                  SUM(puisct) AS puisct,
                  SUM(totalht) AS totalht,
                  SUM(tax) AS tax,
                  SUM(totalttc) AS totalttc
                  FROM $tv_facturation 
                  WHERE fannee = ? AND nserie = ? 
                  AND Tarif IN (6,7,8,9,11)";

        if($stmt33A = mysqli_prepare($linki, $sql33A)) {
            mysqli_stmt_bind_param($stmt33A, "ss", $annee1rp, $nserie1);
            
            if(mysqli_stmt_execute($stmt33A)) {
                $req33A = mysqli_stmt_get_result($stmt33A);
                ?>
                <H2>
                    <p align="center">TOTAL DES AGENTS & RETRAITES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p>
                </H2>
                <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
                    <tr bgcolor="#96d947">
                        <td width="10%" align="center">&nbsp;</td>
                        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre</strong></font></td>
                        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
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
                    while($data33A = mysqli_fetch_array($req33A)) {
                    ?>
                        <tr>
                            <td bgcolor="#FFFFFF">&nbsp;</td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['nbres']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['cons']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['cons1']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['cons2']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['mont1']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['mont2']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['puisct']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['totalht']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['tax']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33A['totalttc']); ?></em></td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
        <?php
            }
            mysqli_stmt_close($stmt33A);
        }
    }
    mysqli_stmt_close($stmt33i);
}

// TOTAL DES TRIPHASÉS
$sql33T = "SELECT COUNT(*) AS nbres,
           SUM(cons1) AS cons1,
           SUM(cons2) AS cons2,
           SUM(cons) AS cons,
           SUM(mont1) AS mont1,
           SUM(mont2) AS mont2,
           SUM(puisct) AS puisct,
           SUM(totalht) AS totalht,
           SUM(tax) AS tax,
           SUM(totalttc) AS totalttc
           FROM $tv_facturation 
           WHERE fannee = ? AND nserie = ? 
           AND Tarif IN (1,5,12)";

if($stmt33T = mysqli_prepare($linki, $sql33T)) {
    mysqli_stmt_bind_param($stmt33T, "ss", $annee1rp, $nserie1);
    
    if(mysqli_stmt_execute($stmt33T)) {
        $req33T = mysqli_stmt_get_result($stmt33T);
?>
        <H2>
            <p align="center">TOTAL DES TRIPHASES <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p>
        </H2>
        <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
            <tr bgcolor="#96d947">
                <td width="10%" align="center">&nbsp;</td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre</strong></font></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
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
            while($data33T = mysqli_fetch_array($req33T)) {
?>
                <tr>
                    <td bgcolor="#FFFFFF">&nbsp;</td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['nbres']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['cons']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['cons1']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['cons2']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['mont1']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['mont2']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['puisct']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['totalht']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['tax']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33T['totalttc']); ?></em></td>
                </tr>
<?php
            }
?>
        </table>
<?php
    }
}
?>
<?php
// TOTAL DES BASES TENSION
$sql33B = "SELECT COUNT(*) AS nbres,
           SUM(cons1) AS cons1,
           SUM(cons2) AS cons2,
           SUM(cons) AS cons,
           SUM(mont1) AS mont1,
           SUM(mont2) AS mont2,
           SUM(puisct) AS puisct,
           SUM(totalht) AS totalht,
           SUM(tax) AS tax,
           SUM(totalttc) AS totalttc
           FROM $tv_facturation 
           WHERE fannee = ? AND nserie = ? 
           AND Tarif IN (2,4)";

if($stmt33B = mysqli_prepare($linki, $sql33B)) {
    mysqli_stmt_bind_param($stmt33B, "ss", $annee1rp, $nserie1);
    
    if(mysqli_stmt_execute($stmt33B)) {
        $req33B = mysqli_stmt_get_result($stmt33B);
?>
        <H2>
            <p align="center">TOTAL DES BASES TENSION <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p>
        </H2>
        <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
            <tr bgcolor="#96d947">
                <td width="10%" align="center">&nbsp;</td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre</strong></font></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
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
            while($data33B = mysqli_fetch_array($req33B)) {
            ?>
                <tr>
                    <td bgcolor="#FFFFFF">&nbsp;</td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['nbres']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['cons']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['cons1']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['cons2']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['mont1']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['mont2']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['puisct']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['totalht']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['tax']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33B['totalttc']); ?></em></td>
                </tr>
            <?php
            }
            ?>
        </table>
<?php
    }
    mysqli_stmt_close($stmt33B);
}

// TOTAL DES MOYENS TENSION
$sql33M = "SELECT COUNT(*) AS nbres,
           SUM(cons1) AS cons1,
           SUM(cons2) AS cons2,
           SUM(cons) AS cons,
           SUM(mont1) AS mont1,
           SUM(mont2) AS mont2,
           SUM(puisct) AS puisct,
           SUM(totalht) AS totalht,
           SUM(tax) AS tax,
           SUM(totalttc) AS totalttc
           FROM $tv_facturation 
           WHERE fannee = ? AND nserie = ? 
           AND Tarif = 10";

if($stmt33M = mysqli_prepare($linki, $sql33M)) {
    mysqli_stmt_bind_param($stmt33M, "ss", $annee1rp, $nserie1);
    
    if(mysqli_stmt_execute($stmt33M)) {
        $req33M = mysqli_stmt_get_result($stmt33M);
?>
        <H2>
            <p align="center">TOTAL DES MOYENS TENSION <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p>
        </H2>
        <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
            <tr bgcolor="#96d947">
                <!-- En-têtes identiques au tableau précédent -->
                <td width="10%" align="center">&nbsp;</td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre</strong></font></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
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
            while($data33M = mysqli_fetch_array($req33M)) {
            ?>
                <tr>
                    <td bgcolor="#FFFFFF">&nbsp;</td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['nbres']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['cons']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['cons1']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['cons2']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['mont1']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['mont2']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['puisct']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['totalht']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['tax']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33M['totalttc']); ?></em></td>
                </tr>
            <?php
            }
            ?>
        </table>
<?php
    }
    mysqli_stmt_close($stmt33M);
}
?>
<?php
// FACTURATION TOTAL - Requête principale pour les totaux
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
WHERE fannee = ? AND nserie = ? and st!='S'";

if($stmt3 = mysqli_prepare($linki, $sql3)) {
    mysqli_stmt_bind_param($stmt3, "ss", $annee1rp, $nserie1);
    
    if(mysqli_stmt_execute($stmt3)) {
        $req3 = mysqli_stmt_get_result($stmt3);
?>
        <H2>
            <p align="center">FACTURATION TOTAL <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p>
        </H2>
        <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
            <tr bgcolor="#3071AA">
                <td width="10%" align="center">&nbsp;</td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nb client</strong></font></td>
                <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
                <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant THT</strong></font></td>
                <td width="11%" align="center"><strong><font color="#FFFFFF">TCA</font></strong></td>
                <td width="11%" align="center"><font color="#FFFFFF"><strong>Montant TTC</strong></font></td>
                <td width="12%" align="center"><font color="#FFFFFF"><strong>IMPAYEE</strong></font></td>
                <td width="10%" align="center"><strong><font color="#FFFFFF">ORTC</font></strong></td>
                <td width="9%" align="center"><strong><font color="#FFFFFF">D_Remise</font></strong></td>
                <td width="20%" align="center"><font color="#FFFFFF"><strong>Montant NET</strong></font></td>
            </tr>
            <?php
            while($data3 = mysqli_fetch_array($req3)) {
            ?>
                <tr>
                    <td bgcolor="#FFFFFF">&nbsp;</td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data3['nbres']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data3['cons']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data3['totalht']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data3['tax']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data3['totalttc']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><?php echo htmlspecialchars($data3['impayee']); ?></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data3['ortc']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data3['Pre']); ?></em></td>
                    <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data3['totalnet']); ?></em></td>
                </tr>
            <?php
            }
            ?>
        </table>

        <?php
        // DÉTAIL DES CONSOMMATIONS TOTAL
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
            SUM(totalttc) AS totalttc
        FROM $tv_facturation 
        WHERE fannee = ? AND nserie = ? and st!='S'";

        if($stmt33 = mysqli_prepare($linki, $sql33)) {
            mysqli_stmt_bind_param($stmt33, "ss", $annee1rp, $nserie1);
            
            if(mysqli_stmt_execute($stmt33)) {
                $req33 = mysqli_stmt_get_result($stmt33);
?>
                <H2>
                    <p align="center">DETAILLE DES CONSOMMATIONS TOTAL <?php echo htmlspecialchars($nserie1.'/'.$annee1rp); ?></p>
                </H2>
                <table width="100%" border="1" align="center" cellpadding="1" cellspacing="0" bgcolor="#CCCCCC">
                    <tr bgcolor="#3071AA">
                        <td width="10%" align="center">&nbsp;</td>
                        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>Nbre</strong></font></td>
                        <td width="9%" align="center"><font color="#FFFFFF" size="3"><strong>CONS</strong></font></td>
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
                    while($data33 = mysqli_fetch_array($req33)) {
                    ?>
                        <tr>
                            <td bgcolor="#FFFFFF">&nbsp;</td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['nbres']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['cons']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['cons1']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['cons2']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['mont1']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['mont2']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['puisct']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['totalht']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['tax']); ?></em></td>
                            <td align="center" bgcolor="#FFFFFF"><em><?php echo htmlspecialchars($data33['totalttc']); ?></em></td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
<?php
            }
            mysqli_stmt_close($stmt33);
        }
    }
    mysqli_stmt_close($stmt3);
}

// Fermeture de la connexion à la base de données
mysqli_close($linki);
?>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
        <td><div align="center"></div></td>
    </tr>
    <tr>
        <td height="21">&nbsp;</td>
    </tr>
    <tr>
        <td height="21"><?php include_once('pied.php'); ?></td>
    </tr>
</table>
</body>
</html>