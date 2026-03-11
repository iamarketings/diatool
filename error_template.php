<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur Système</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            line-height: 1.6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .error-container {
            max-width: 600px;
            padding: 40px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .error-icon {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        
        .error-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #dc3545;
        }
        
        .error-message {
            font-size: 18px;
            margin-bottom: 30px;
            color: #6c757d;
        }
        
        .error-details {
            margin: 20px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 4px;
            text-align: left;
            font-family: monospace;
            font-size: 14px;
            color: #6c757d;
            display: none;
        }
        
        .error-details.show {
            display: block;
        }
        
        .error-btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #0d6efd;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .error-btn:hover {
            background-color: #0b5ed7;
        }
        
        .toggle-details {
            margin-top: 20px;
            color: #6c757d;
            text-decoration: underline;
            cursor: pointer;
            font-size: 14px;
            background: none;
            border: none;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">⚠️</div>
        <h1 class="error-title">Erreur de Connexion</h1>
        <p class="error-message">Nous ne pouvons pas établir une connexion avec notre base de données actuellement. Veuillez réessayer plus tard.</p>
        
        <div id="error-details" class="error-details">
            Erreur: No such file or directory<br>
            Fichier: /var/www/html/fonction.php<br>
            Ligne: 12
        </div>
        
        <a href="/" class="error-btn">Retour à l'accueil</a><br>
        <button class="toggle-details" onclick="toggleDetails()">Afficher les détails techniques</button>
    </div>

    <script>
        function toggleDetails() {
            const details = document.getElementById('error-details');
            details.classList.toggle('show');
            
            const button = document.querySelector('.toggle-details');
            if (details.classList.contains('show')) {
                button.textContent = 'Masquer les détails techniques';
            } else {
                button.textContent = 'Afficher les détails techniques';
            }
        }
    </script>
</body>
</html>