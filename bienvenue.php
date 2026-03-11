<!DOCTYPE html>
<html lang="fr">
<head>
    <title>D-IA Tool</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Liens CSS existants -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,400italic,700italic,600italic,300italic' rel='stylesheet' type='text/css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        /* Animation de lumières scintillantes */
        @keyframes twinkle {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Animation de l'effet brillant */
        @keyframes shine {
            0% { background-position: -100% center; }
            100% { background-position: 200% center; }
        }

        /* Animation de l'arrière-plan */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animation de rebond */
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .navbar {
            background: linear-gradient(-45deg,
            #1a237e,  /* Bleu nuit */
            #283593,  /* Bleu royal */
            #2E3192,  /* Bleu impérial */
            #4A437F   /* Bleu-violet */
            ) !important;
            background-size: 400% 400% !important;
            animation: gradientBG 15s ease infinite;
            padding: 1rem;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1000;
        }

        /* Effet de paillettes dans la navbar */
        .navbar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle, transparent 20%, transparent 20%) 0 0,
            radial-gradient(circle, rgba(207, 181, 59, 0.1) 20%, transparent 20%) 8px 8px;
            background-size: 16px 16px;
            animation: twinkle 4s ease-in-out infinite;
            pointer-events: none;
        }

        .navbar-brand {
            position: relative;
            color: #CFB53B !important;
            font-weight: 700;
            font-size: 1.4rem;
            text-shadow: 0 0 10px rgba(207, 181, 59, 0.5);
            background: linear-gradient(to right, #CFB53B, #E3C65D, #CFB53B);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
            background-size: 200% auto;
            animation: shine 3s linear infinite;
        }

        .navbar-brand i {
            display: inline-block;
            animation: bounce 2s ease infinite;
            color: #CFB53B;
        }

        /* Effet de brillance sur les liens */
        .navbar-nav .nav-link {
            color: white !important;
            padding: 0.5rem 1rem;
            margin: 0 0.3rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                    120deg,
                    transparent,
                    rgba(255, 255, 255, 0.2),
                    transparent
            );
            transition: 0.5s;
        }

        .navbar-nav .nav-link:hover::before {
            left: 100%;
        }

        .navbar-nav .nav-link:hover {
            color: #CFB53B !important;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .navbar-nav .nav-link i {
            color: #CFB53B;
            transition: transform 0.3s ease;
        }

        .navbar-nav .nav-link:hover i {
            transform: rotate(15deg);
        }

        /* Texte utilisateur avec effet brillant */
        .navbar-text {
            position: relative;
            padding: 0.5rem 1rem;
            color: #CFB53B !important;
            font-weight: 500;
            text-shadow: 0 0 5px rgba(207, 181, 59, 0.3);
            border-left: 2px solid rgba(207, 181, 59, 0.3);
        }

        /* Effet de lumière autour du texte utilisateur */
        .navbar-text::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center,
            rgba(207, 181, 59, 0.1) 0%,
            transparent 70%);
            animation: twinkle 2s ease-in-out infinite;
            pointer-events: none;
        }

        /* Style du toggler responsive */
        .navbar-toggler {
            border: 2px solid #CFB53B;
            padding: 0.4rem 0.8rem;
            transition: all 0.3s ease;
        }

        .navbar-toggler:hover {
            background: rgba(207, 181, 59, 0.1);
            transform: scale(1.05);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(207, 181, 59, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        @media (max-width: 992px) {
            .navbar-nav {
                padding: 1rem 0;
                background: rgba(26, 35, 126, 0.95);
                border-radius: 8px;
                margin: 1rem 0;
            }

            .navbar-nav .nav-link {
                margin: 0.2rem 1rem;
            }

            .navbar-text {
                border-left: none;
                border-top: 2px solid rgba(207, 181, 59, 0.3);
                margin-top: 1rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/welcome.php">
            <img src="/images/logo-nouvel-an.png" alt="D-IA Tools Logo" height="28"> D-IA Tools
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <?php include "menu.php"; ?>
            </ul>
        </div>
        <div class="navbar-text ms-0">
            <?php require 'fonctionidentif.php';?>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
