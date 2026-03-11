<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['u_login']) || empty($_SESSION['u_login'])) {
    header("location:index.php?error=false");
    exit;
}

if(!isset($_SESSION['SID']) || empty($_SESSION['SID'])) {
    header("location:index.php?error=false");
    exit;
}

if($_SESSION['APP']!='111fc469d902d74a481bae7b217f4e58') {
    header("location:index.php?error=false");
    exit;
}

require 'session_start.php';

$jt=md5(md5($_SESSION['u_login']));
$sid1=$_SESSION['SID'];

// Récupération du niveau utilisateur
$sql_user = "SELECT u_niveau FROM utilisateur WHERE u_login = ?";
$stmt = mysqli_prepare($linki, $sql_user);
mysqli_stmt_bind_param($stmt, "s", $_SESSION['u_login']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user_data = mysqli_fetch_assoc($result);

$_SESSION['u_niveau'] = $user_data['u_niveau'];

// Vérification de la licence
$sql_licence = "SELECT * FROM licences WHERE status = 'active' AND expiration_date >= CURRENT_DATE LIMIT 1";
$req_licence = mysqli_query($linki, $sql_licence);

if(!$req_licence || mysqli_num_rows($req_licence) == 0) {
    header("location:licence.php?error=invalid");
    exit;
}
?>