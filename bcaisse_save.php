<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'fonction.php';
// require 'xbackup_caisse.php'; // Commenté pour éviter les erreurs de backup

// Vérification de l'existence des variables POST
if (!isset($_POST['date']) || !isset($_POST['blogin']) || !isset($_POST['verification'])) {
    die("Données manquantes dans le formulaire");
}

// Nettoyage et validation des entrées
$date = mysqli_real_escape_string($linki, $_POST['date']);
$blogin = mysqli_real_escape_string($linki, $_POST['blogin']);
$verification = mysqli_real_escape_string($linki, $_POST['verification']);

// Vérification que $CONTRATN et $CONSULTANT sont définis
if (!isset($CONTRATN) || !isset($CONSULTANT)) {
    die("Variables de configuration manquantes");
}

// Génération du hash
$valbsc = md5($date);
$valbsc .= md5($CONTRATN.(date("Y", strtotime($date))).$CONSULTANT);
$valbsc = md5(date("y/m/d H:i:s")).$valbsc.md5($valbsc);

// Conversion et validation des dates
$dfin = strtotime($date);
$debut = strtotime($verification);

if ($dfin === false || $debut === false) {
    die("Format de date invalide");
}

// Comparaison des dates
if ($dfin <= $debut) {
//    header("location: bcaisse.php?error=date");
//    exit;
}

echo $date;

// Vérification de l'existence dans la table
$valeur_existant = "SELECT COUNT(*) AS nb FROM $tbl_caisse";
$sqLvaleur = mysqli_query($linki, $valeur_existant);

if (!$sqLvaleur) {
    die("Erreur lors de la vérification : " . mysqli_error($linki));
}

$nb = mysqli_fetch_assoc($sqLvaleur);

if ($nb['nb'] == 1) {
    // Mise à jour des données existantes
    $sqlp = "UPDATE $tbl_caisse SET datecaisse=?, blogin=?, valbsc=?";
    $stmt = mysqli_prepare($linki, $sqlp);


    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $date, $blogin, $valbsc);
        $resultp = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        
        if (!$resultp) {
            die("Erreur lors de la mise à jour de la caisse : " . mysqli_error($linki));
        }
        
        // Mise à jour de la table date
        $sqlp2 = "UPDATE $tbl_date SET date=?";
        $stmt2 = mysqli_prepare($linki, $sqlp2);
        
        if ($stmt2) {
            mysqli_stmt_bind_param($stmt2, "s", $date);
            $resultp2 = mysqli_stmt_execute($stmt2);
            mysqli_stmt_close($stmt2);
            
            if (!$resultp2) {
                die("Erreur lors de la mise à jour de la date : " . mysqli_error($linki));
            }
        }
    }
} else {
    // Insertion de nouvelles données
    $sqlp = "INSERT INTO $tbl_caisse (blogin, datecaisse, valbsc) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($linki, $sqlp);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $blogin, $date, $valbsc);
        $r = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        
        if (!$r) {
            die("Erreur lors de l'insertion dans la caisse : " . mysqli_error($linki));
        }
        
        // Insertion dans la table date
        $sqldate = "INSERT INTO $tbl_date (date) VALUES (?)";
        $stmt2 = mysqli_prepare($linki, $sqldate);
        
        if ($stmt2) {
            mysqli_stmt_bind_param($stmt2, "s", $date);
            $rdate = mysqli_stmt_execute($stmt2);
            mysqli_stmt_close($stmt2);
            
            if (!$rdate) {
                die("Erreur lors de l'insertion de la date : " . mysqli_error($linki));
            }
        }
    }
}

mysqli_close($linki);
header("location: bcaisse.php?success=true");
exit;
?>