<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'fonction.php';

// Vérification de la licence active en base
$sql = "SELECT * FROM licences WHERE status = 'active' AND expiration_date >= CURRENT_DATE ORDER BY id DESC LIMIT 1";
$req_licence = mysqli_query($linki, $sql);
$licence = mysqli_fetch_array($req_licence);

// Mise à jour de la valeur dans la table caisse
if($licence && isset($licence['licence_key'])) {
    $update_sql = "UPDATE $tbl_caisse SET valbsc = ? WHERE 1";
    $stmt = mysqli_prepare($linki, $update_sql);
    mysqli_stmt_bind_param($stmt, "s", $licence['licence_key']);
    mysqli_stmt_execute($stmt);
}
?>