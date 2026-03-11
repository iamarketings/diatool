<?php
function dump($ignore)
{
    require 'fonction.php';
    global $linki;

    if (!isset($linki)) {
        $linki = mysqli_connect($host, $user, $pass) or die(mysqli_error($linki));
        mysqli_select_db($linki, $db) or die(mysqli_error($linki));
    }

    // Vérification et création du dossier principal de backup
    $backup_root = 'backup';
    if (!file_exists($backup_root)) {
        if (!mkdir($backup_root, 0755, true)) {
            die("Impossible de créer le dossier principal de backup");
        }
    }

    // Création du dossier du jour
    $datedossier = 'Day_' . date("d_m_Y");
    $backup_dir = $backup_root . '/' . $datedossier;
    
    if (!file_exists($backup_dir)) {
        if (!mkdir($backup_dir, 0755, true)) {
            die("Impossible de créer le dossier $backup_dir");
        }
    }

    // Vérification des permissions
    if (!is_writable($backup_dir)) {
        die("Le dossier $backup_dir n'est pas accessible en écriture");
    }
      
    $sql = "SHOW TABLES FROM $db WHERE Tables_in_$db='paiement' or Tables_in_$db='billing' or Tables_in_$db='clienteda'";
    $tables = mysqli_query($linki, $sql) or die(mysqli_error($linki));
      
    for ($i = 0; $i < $ignore; $i++) {
        $donnees = mysqli_fetch_array($tables);
    }
      
    while ($donnees = mysqli_fetch_array($tables)) {
        $table = $donnees[0];
        $sql = 'SHOW CREATE TABLE ' . $table;
        $res = mysqli_query($linki, $sql) or die(mysqli_error($linki) . $sql);
        
        if ($res) {
            $backup_file = $backup_dir . '/' . $table . '.sql.gz';  

            // Tentative d'ouverture du fichier avec gestion d'erreur
            $fp = @gzopen($backup_file, 'w');
            if ($fp === false) {
                die("Impossible d'ouvrir le fichier $backup_file en écriture");
            }

            $tableau = mysqli_fetch_array($res);
            $tableau[1] .= ";\n";
            $insertions = $tableau[1];
            
            if (gzwrite($fp, $insertions) === false) {
                die("Erreur lors de l'écriture dans $backup_file");
            }

            $req_table = mysqli_query($linki, 'SELECT * FROM ' . $table) or die(mysqli_error($linki));
            $nbr_champs = mysqli_num_fields($req_table);
            
            while ($ligne = mysqli_fetch_array($req_table)) {
                $insertions = 'INSERT INTO ' . $table . ' VALUES (';
                for ($i = 0; $i < $nbr_champs; $i++) {
                    $insertions .= '\'' . mysqli_real_escape_string($linki, $ligne[$i]) . '\', ';
                }
                $insertions = substr($insertions, 0, -2);
                $insertions .= ");\n";
                
                if (gzwrite($fp, $insertions) === false) {
                    die("Erreur lors de l'écriture des données dans $backup_file");
                }
            }
            
            mysqli_free_result($res);
            gzclose($fp);
        }
    }  
    return true;
}

// Désactiver l'affichage des erreurs en production
error_reporting(0);
ini_set('display_errors', 0);

try {
    $dump = dump(0);
    if ($dump) {
        // Le backup a réussi
        error_log("Backup réussi : " . date("Y-m-d H:i:s"));
    }
} catch (Exception $e) {
    // Log l'erreur mais ne l'affiche pas à l'utilisateur
    error_log("Erreur durant le backup : " . $e->getMessage());
    // Vous pouvez rediriger vers une page d'erreur si nécessaire
    // header("Location: error.php");
}
?>