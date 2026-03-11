<?php
session_start();

// Inclure le fichier de connexion à la base de données
require_once '../database/db.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer l'email et le mot de passe depuis le formulaire
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Vérifier si l'email et le mot de passe ne sont pas vides
    if (empty($email) || empty($password)) {
        echo "Veuillez remplir tous les champs.";
        exit;
    }

    // Préparer la requête pour récupérer l'utilisateur avec cet email
    $query = "SELECT * FROM clienteda WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérifier si l'utilisateur existe
    if ($user) {
        // Vérifier si le mot de passe est correct
        if ($password == $user['pwd']) {
            // L'utilisateur est connecté, créer la session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];

            // Rediriger vers la page d'accueil ou tableau de bord
            header("Location: ../Views/FactureList.php");
            exit;
        } else {
            echo "Mot de passe incorrect.";
        }
    } else {
        echo "Aucun utilisateur trouvé avec cet email.";
    }
} else {
    // Si on n'est pas connecté, afficher le formulaire de connexion
    if (!isset($_SESSION['user_id'])) {
        require_once '../Views/Login.php'; // Le formulaire HTML de connexion
    } else {
        // Rediriger si déjà connecté
        header("Location: ../dashboard.php");
        exit;
    }
}

