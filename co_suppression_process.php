<?php
require 'session.php';
require 'fonction.php';

// Vérification du niveau de privilège
if (!isset($_SESSION['privileges']) || $_SESSION['privileges'] <= 6) {
    header('Location: index.php');
    exit();
}

// Récupération des données
$idf = $_POST['idf'];
$id = $_POST['id'];
$st = $_POST['st'];

// Vérification que la facture existe
$sql_check = "SELECT * FROM $tbl_fact WHERE idf='$idf' AND id='$id' AND st='E'";
$result_check = mysqli_query($linki, $sql_check);
if (mysqli_num_rows($result_check) == 0) {
    echo "<script>alert('Facture introuvable ou déjà supprimée');
          window.location.href='co_facture_user.php?id=" . $id . "';</script>";
    exit();
}

// Mise à jour du statut de la facture à 'S' pour Supprimé
$sql_update = "UPDATE $tbl_fact SET st='S' WHERE idf='$idf' AND id='$id'";
if (mysqli_query($linki, $sql_update)) {
    echo "<script>alert('Facture supprimée avec succès');
          window.location.href='co_facture_user.php?id=" . $id . "';</script>";
} else {
    echo "<script>alert('Erreur lors de la suppression de la facture');
          window.location.href='co_facture_user.php?id=" . $id . "';</script>";
}
?>