<?php
require 'session.php';
require 'fonction.php';
require 'configuration.php';

// Vérification de la connexion
if (!$linki) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Fonction pour sécuriser les variables
function secure_input($data) {
    global $linki;
    return mysqli_real_escape_string($linki, trim($data));
}

// Sécurisation des variables
$annee = secure_input($annee);
$anneec = secure_input($anneec);
$nserie = secure_input($nserie);
$tv_facturation = secure_input($tv_facturation);
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rapport de facturation</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 5px; border: 1px solid #ccc; }
        .header { background-color: #3071AA; color: white; }
    </style>
</head>
<body>
<?php 
// Requête pour le récapitulatif par secteur
$sql = "SELECT COUNT(*) AS nbres, 
               SUM(cons1) AS cons1, 
               SUM(cons2) AS cons2, 
               SUM(cons) AS cons, 
               SUM(mont1) AS mont1,
               SUM(mont2) AS mont2,
               SUM(puisct) AS puisct, 
               SUM(totalht) AS totalht, 
               SUM(tax) AS tax, 
               SUM(totalttc) AS totalttc, 
               refcommune, nserie, fannee, Tarif, st 
        FROM $tv_facturation 
        WHERE fannee = '$annee' 
        AND nserie = '$nserie' 
        AND Tarif = 10 
        AND st = 'E' 
        GROUP BY refcommune";

$req = mysqli_query($linki, $sql);

if (!$req) {
    die("Erreur dans la requête : " . mysqli_error($linki));
}
?>
<h2 align="center">RECAPITULATIF FACTURATION DETAILLE MT PAR SECTEUR <?php echo htmlspecialchars($nserie.'/'.$anneec); ?></h2>
<table>
    <tr class="header">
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
    while ($data = mysqli_fetch_array($req)) {
        $RefCommune = secure_input($data['refcommune']);
        $sql3 = "SELECT commune FROM commune WHERE ref_com = '$RefCommune'";
        $result3 = mysqli_query($linki, $sql3);
        $row3 = mysqli_fetch_assoc($result3);
        $secteur = isset($row3['commune']) ? $row3['commune'] : 'N/A';
    ?>
        <tr>
            <td><em><?php echo htmlspecialchars($secteur); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['nbres']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['cons']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['cons1']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['cons2']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['mont1']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['mont2']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['puisct']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['totalht']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['tax']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data['totalttc']); ?></em></td>
        </tr>
    <?php
    }
    ?>
</table>

<?php
// Requête pour le récapitulatif par ville
$sql2 = "SELECT COUNT(*) AS nbres,
                SUM(cons1) AS cons1,
                SUM(cons2) AS cons2,
                SUM(cons) AS cons,
                SUM(mont1) AS mont1,
                SUM(mont2) AS mont2,
                SUM(puisct) AS puisct,
                SUM(totalht) AS totalht,
                SUM(tax) AS tax,
                SUM(totalttc) AS totalttc,
                RefLocalite
         FROM $tv_facturation
         WHERE fannee = '$annee'
         AND nserie = '$nserie'
         AND Tarif = 10
         AND st = 'E'
         GROUP BY RefLocalite";

$req2 = mysqli_query($linki, $sql2);

if (!$req2) {
    die("Erreur dans la requête : " . mysqli_error($linki));
}
?>
<h2 align="center">RECAPITULATIF FACTURATION DETAILLE PAR VILLE <?php echo htmlspecialchars($nserie.'/'.$anneec); ?></h2>
<table>
    <tr class="header">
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
    while ($data2 = mysqli_fetch_array($req2)) {
        $RefLocalite = secure_input($data2['RefLocalite']);
        $sql32 = "SELECT ville FROM ville WHERE refville = '$RefLocalite'";
        $result32 = mysqli_query($linki, $sql32);
        $row32 = mysqli_fetch_assoc($result32);
        $ville = isset($row32['ville']) ? $row32['ville'] : 'N/A';
    ?>
        <tr>
            <td><em><?php echo htmlspecialchars($ville); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['nbres']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['cons']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['cons1']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['cons2']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['mont1']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['mont2']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['puisct']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['totalht']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['tax']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data2['totalttc']); ?></em></td>
        </tr>
    <?php
    }
    ?>
</table>

<?php
// Requête pour le total général
$sql3 = "SELECT COUNT(*) AS nbres,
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
         WHERE fannee = '$anneec'
         AND nserie = '$nserie'
         AND Tarif = 10
         AND st = 'E'";

$req3 = mysqli_query($linki, $sql3);

if (!$req3) {
    die("Erreur dans la requête : " . mysqli_error($linki));
}
?>
<h2 align="center">FACTURATION DETAILLE MT TOTAL <?php echo htmlspecialchars($nserie.'/'.$anneec); ?></h2>
<table>
    <tr class="header">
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
    <?php
    while ($data3 = mysqli_fetch_array($req3)) {
    ?>
        <tr>
            <td>&nbsp;</td>
            <td align="center"><em><?php echo htmlspecialchars($data3['nbres']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['cons']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['cons1']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['cons2']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['mont1']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['mont2']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['puisct']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['totalht']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['tax']); ?></em></td>
            <td align="center"><em><?php echo htmlspecialchars($data3['totalttc']); ?></em></td>
        </tr>
    <?php
    }
    mysqli_close($linki);
    ?>
</table>
</body>
</html>