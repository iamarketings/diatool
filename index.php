<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D-IA Tools - Aïd Al Fitr Moubarak</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Amiri', serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
            transition: background 1.5s ease;
        }
        
        /* Animation simple */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Thème Aïd Al Fitr - Arrière-plan simple */
        .aid-theme {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            position: relative;
        }
        
        /* Thèmes pour les jours normaux */
        .default-theme {
            background: linear-gradient(135deg, #4682B4, #5F9EA0);
            background-size: 200% 200%;
            animation: gradientBG 10s ease infinite;
        }
        
        .container {
            width: 100%;
            max-width: 450px;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
            position: relative;
            z-index: 2;
            animation: fadeIn 1.5s ease-out;
            margin-bottom: 30px; /* Espace pour le footer */
        }
        
        .header {
            margin-bottom: 25px;
        }
        
        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .logo-container img {
            width: 100px;
            height: auto;
            margin-bottom: 5px;
            animation: enhancedBounce 3s ease infinite;
        }
        
        @keyframes enhancedBounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            40% {
                transform: translateY(-10px) rotate(1deg);
            }
            60% {
                transform: translateY(-5px) rotate(-0.5deg);
            }
        }
        
        .slogan {
            font-size: 14px;
            color: #1a237e;
            margin-bottom: 10px;
        }
        
        h1 {
            color: #1a237e;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .arabic-text {
            font-size: 32px;
            color: #27ae60;
            margin-bottom: 15px;
            animation: glow 2s infinite alternate;
        }
        
        @keyframes glow {
            from {
                text-shadow: 0 0 5px #2ecc71, 0 0 10px #2ecc71;
            }
            to {
                text-shadow: 0 0 15px #2ecc71, 0 0 20px #2ecc71;
            }
        }
        
        form {
            display: flex;
            flex-direction: column;
        }
        
        .input-group {
            margin-bottom: 20px;
            position: relative;
            width: 100%;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #27ae60;
            transition: all 0.3s ease;
        }
        
        .input-group:focus-within i {
            color: #2ecc71;
            transform: translateY(-50%) scale(1.1);
        }
        
        .input-group input {
            width: 100%;
            padding: 12px 40px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .input-group input:focus {
            border-color: #1e3c72;
            outline: none;
            box-shadow: 0 0 8px rgba(42, 82, 152, 0.5);
            transform: translateY(-2px);
        }
        
        button {
            background: linear-gradient(90deg,
            #27ae60 0%,
            #2ecc71 50%,
            #27ae60 100%
            );
            background-size: 200% auto;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
            margin-top: 10px;
            animation: enhancedShine 3s linear infinite;
        }
        
        @keyframes enhancedShine {
            0% { background-position: -100% center; }
            100% { background-position: 200% center; }
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }
        
        button i {
            margin-right: 8px;
        }
        
        .alert {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
            background: rgba(255,255,255,0.1);
            border: 1px solid #27ae60;
            color: #1a237e;
            text-align: center;
            animation: greenShine 2s infinite;
        }
        
        @keyframes greenShine {
            0% { box-shadow: 0 0 5px rgba(39, 174, 96, 0.3); }
            50% { box-shadow: 0 0 20px rgba(39, 174, 96, 0.5); }
            100% { box-shadow: 0 0 5px rgba(39, 174, 96, 0.3); }
        }
        
        .footer {
            margin-top: 50px;
            color: #fff;
            font-size: 14px;
            opacity: 0.7;
            width: 100%;
            text-align: center;
            padding: 15px 0;
            position: fixed;
            bottom: 0;
            left: 0;
            background-color: rgba(26, 35, 126, 0.8);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 1;
        }
        
        /* Éléments décoratifs pour l'Aïd */
        .decoration {
            position: absolute;
            pointer-events: none;
        }
        
        .confetti {
            position: absolute;
            width: 15px;
            height: 15px;
            background-color: #f39c12;
            animation: confettiFall 5s linear infinite;
        }
        
        @keyframes confettiFall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }
        
        .balloon {
            position: absolute;
            width: 30px;
            height: 40px;
            background-color: #3498db;
            border-radius: 50% 50% 50% 50% / 40% 40% 60% 60%;
            box-shadow: inset -5px -5px 0 rgba(0,0,0,0.1);
            animation: balloonFloat 20s linear infinite;
        }
        
        .balloon:after {
            content: '';
            position: absolute;
            width: 2px;
            height: 50px;
            background: rgba(0,0,0,0.2);
            bottom: -50px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        @keyframes balloonFloat {
            0% {
                transform: translateY(100vh) translateX(-100vw);
            }
            100% {
                transform: translateY(-30vh) translateX(100vw);
            }
        }
        
        .star {
            position: absolute;
            width: 0;
            height: 0;
            border-right: 10px solid transparent;
            border-bottom: 7px solid #2ecc71;
            border-left: 10px solid transparent;
            transform: rotate(35deg);
            animation: starTwinkle 3s infinite alternate;
        }
        
        .star:before {
            border-bottom: 8px solid #2ecc71;
            border-left: 3px solid transparent;
            border-right: 3px solid transparent;
            position: absolute;
            height: 0;
            width: 0;
            top: -5px;
            left: -6px;
            transform: rotate(-35deg);
            content: '';
        }
        
        .star:after {
            position: absolute;
            width: 0;
            height: 0;
            border-right: 10px solid transparent;
            border-bottom: 7px solid #2ecc71;
            border-left: 10px solid transparent;
            transform: rotate(-70deg);
            content: '';
            top: 0;
            left: -10px;
        }
        
        @keyframes starTwinkle {
            0%, 100% {
                opacity: 1;
                transform: scale(1) rotate(35deg);
            }
            50% {
                opacity: 0.5;
                transform: scale(0.9) rotate(35deg);
            }
        }
        
        .lantern {
            position: absolute;
            width: 30px;
            height: 50px;
            background: rgba(46, 204, 113, 0.8);
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(46, 204, 113, 0.8);
            animation: swing 3s ease-in-out infinite;
        }
        
        .lantern:before {
            content: '';
            position: absolute;
            top: -10px;
            left: 10px;
            width: 10px;
            height: 10px;
            background: #27ae60;
            border-radius: 50%;
        }
        
        @keyframes swing {
            0%, 100% {
                transform: rotate(3deg);
            }
            50% {
                transform: rotate(-3deg);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Sparkle styles */
        .sparkle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: radial-gradient(circle, #2ecc71 30%, transparent);
            animation: sparkle 2s ease-in-out infinite;
        }
        
        @keyframes sparkle {
            0%, 100% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Conteneur principal -->
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img src="/images/logo.png" alt="D-IA Tools Logo">
                <p class="slogan">Système de gestion intégré</p>
            </div>
            <h1 id="greeting-title">Aïd Al Fitr Moubarak</h1>
            <div class="arabic-text" id="arabic-greeting">عيد الفطر مبارك</div>
            <p id="welcome-message">Que cette fête vous apporte joie, bonheur et bénédictions</p>
        </div>
        
        <form name="form1" id="login-form" action="identification.php" method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" id="m1" name="m1" placeholder="Nom d'utilisateur" required>
            </div>
            
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="m2" name="m2" placeholder="Mot de passe" required>
            </div>
            
            <button type="submit">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
            
            <?php if (isset($_GET["a"])) : ?>
                <div class="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    Votre login ou le mot de passe est erroné.
                </div>
            <?php endif; ?>
        </form>
    </div>
    
    <div class="footer">
        <p>Copyright CB SARL © ® 2025, IA Marketings.</p>
    </div>
    
    <!-- Éléments décoratifs pour l'Aïd -->
    <div id="decorations-container"></div>
    
    <!-- Scripts nécessaires -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/validator.js"></script>
    <script>
        
        // Fonction pour déterminer si la page doit afficher le thème Aïd ou normal
        function determineTheme() {
            const now = new Date();
            const today = new Date();
            
            // Date de l'Aïd (dès maintenant jusqu'au 6 avril)
            const now = new Date(2025, 2, 30); // 30 mars 2025 (aujourd'hui)
            const aidStartDate = new Date(now); // Commence aujourd'hui
            
            const aidEndDate = new Date(now);
            aidEndDate.setDate(aidEndDate.getDate() + 7); // Jusqu'au 6 avril (une semaine)
            
            // Vérifier si nous sommes dans la période de l'Aïd
            const isAidPeriod = (now >= aidStartDate && now <= aidEndDate);
            
            // Appliquer le thème approprié
            const body = document.querySelector('body');
            const greetingTitle = document.getElementById('greeting-title');
            const arabicGreeting = document.getElementById('arabic-greeting');
            const welcomeMessage = document.getElementById('welcome-message');
            const decorationsContainer = document.getElementById('decorations-container');

            
            if (isAidPeriod) {
                // Thème Aïd Al Fitr
                body.className = 'aid-theme';
                greetingTitle.textContent = 'Aïd Al Fitr Moubarak';
                arabicGreeting.textContent = 'عيد الفطر مبارك';
                welcomeMessage.textContent = 'Que cette fête vous apporte joie, bonheur et bénédictions';
                
                // Ajouter des décorations festives
                createAidDecorations();
            } else {
                // Thème normal
                body.className = 'default-theme';
                greetingTitle.textContent = 'D-IA Tools';
                arabicGreeting.style.display = 'none'; // Cacher le texte arabe
                welcomeMessage.textContent = 'Bienvenue sur notre plateforme de gestion intégrée';
                
                // Supprimer les décorations
                decorationsContainer.innerHTML = '';
            }
        }
        
        // Fonction pour créer des décorations pour l'Aïd
        function createAidDecorations() {
            const decorationsContainer = document.getElementById('decorations-container');
            decorationsContainer.innerHTML = ''; // Nettoyer d'abord
            
            // Créer des confettis
            for (let i = 0; i < 30; i++) {
                createConfetti();
            }
            
            // Créer des ballons
            for (let i = 0; i < 5; i++) {
                createBalloon();
            }
            
            // Créer des étoiles
            for (let i = 0; i < 15; i++) {
                createStar();
            }
            
            // Créer des lanternes
            for (let i = 0; i < 4; i++) {
                createLantern(i);
            }
        }
        
        // Fonctions pour créer des éléments décoratifs
        function createConfetti() {
            const confetti = document.createElement('div');
            confetti.className = 'confetti decoration';
            
            // Position aléatoire
            confetti.style.left = Math.random() * 100 + 'vw';
            confetti.style.top = -Math.random() * 20 + 'vh';
            
            // Couleurs aléatoires
            const colors = ['#2ecc71', '#27ae60', '#3498db', '#f1c40f', '#e74c3c'];
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            
            // Formes aléatoires
            const shapes = ['square', 'circle', 'triangle'];
            const shape = shapes[Math.floor(Math.random() * shapes.length)];
            
            if (shape === 'circle') {
                confetti.style.borderRadius = '50%';
            } else if (shape === 'triangle') {
                confetti.style.width = '0';
                confetti.style.height = '0';
                confetti.style.backgroundColor = 'transparent';
                confetti.style.borderLeft = '7px solid transparent';
                confetti.style.borderRight = '7px solid transparent';
                confetti.style.borderBottom = '15px solid ' + colors[Math.floor(Math.random() * colors.length)];
            }
            
            // Animation aléatoire
            confetti.style.animationDuration = (Math.random() * 3 + 2) + 's';
            confetti.style.animationDelay = Math.random() * 5 + 's';
            
            document.getElementById('decorations-container').appendChild(confetti);
            
            // Supprimer après l'animation
            setTimeout(() => {
                if (confetti.parentNode) {
                    confetti.parentNode.removeChild(confetti);
                }
                createConfetti(); // Créer un nouveau pour un effet continu
            }, (parseInt(confetti.style.animationDuration) + parseInt(confetti.style.animationDelay)) * 1000);
        }
        
        function createBalloon(index) {
            const balloon = document.createElement('div');
            balloon.className = 'balloon decoration';
            
            // Position et couleurs aléatoires
            balloon.style.left = Math.random() * 100 + 'vw';
            balloon.style.bottom = -Math.random() * 20 - 10 + 'vh';
            
            const colors = ['#2ecc71', '#3498db', '#e74c3c', '#f1c40f', '#9b59b6'];
            balloon.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            
            // Animation aléatoire
            balloon.style.animationDuration = (Math.random() * 10 + 15) + 's';
            balloon.style.animationDelay = Math.random() * 5 + 's';
            
            document.getElementById('decorations-container').appendChild(balloon);
            
            // Recréer après l'animation
            setTimeout(() => {
                if (balloon.parentNode) {
                    balloon.parentNode.removeChild(balloon);
                }
                createBalloon(); // Créer un nouveau
            }, (parseInt(balloon.style.animationDuration) + parseInt(balloon.style.animationDelay)) * 1000);
        }
        
        function createStar() {
            const star = document.createElement('div');
            star.className = 'star decoration';
            
            // Position aléatoire
            star.style.top = Math.random() * 100 + 'vh';
            star.style.left = Math.random() * 100 + 'vw';
            
            // Taille aléatoire
            const size = Math.random() * 0.5 + 0.5;
            star.style.transform = `scale(${size}) rotate(35deg)`;
            
            // Animation aléatoire
            star.style.animationDuration = (Math.random() * 2 + 1) + 's';
            star.style.animationDelay = Math.random() * 2 + 's';
            
            document.getElementById('decorations-container').appendChild(star);
        }
        
        function createLantern(index) {
            const lantern = document.createElement('div');
            lantern.className = 'lantern decoration';
            
            // Positions prédéfinies
            const positions = [
                { top: '20%', left: '15%' },
                { top: '25%', right: '20%' },
                { bottom: '25%', left: '10%' },
                { bottom: '30%', right: '15%' }
            ];
            
            // Appliquer la position
            Object.assign(lantern.style, positions[index % positions.length]);
            
            // Animation
            lantern.style.animationDelay = index * 0.5 + 's';
            
            document.getElementById('decorations-container').appendChild(lantern);
        }
        
        // Créer des étincelles dans le conteneur
        function createSparkle() {
            const container = document.querySelector('.container');
            const sparkle = document.createElement('div');
            sparkle.className = 'sparkle';
            sparkle.style.left = Math.random() * 100 + '%';
            sparkle.style.top = Math.random() * 100 + '%';
            container.appendChild(sparkle);

            setTimeout(() => sparkle.remove(), 2000);
        }
        
        // Initialiser le thème approprié
        determineTheme();
        
        // Vérifier le thème toutes les heures (au cas où la page reste ouverte longtemps)
        setInterval(determineTheme, 3600000);
        
        // Ajouter des étincelles dans le conteneur
        setInterval(createSparkle, 500);
        
        // Configuration du validateur de formulaire
        if (typeof Validator !== 'undefined') {
            var frmvalidator = new Validator("form1");
            frmvalidator.EnableOnPageErrorDisplay();
            frmvalidator.EnableMsgsTogether();
            frmvalidator.addValidation("m1", "req", "SVP enregistre le libelle");
            frmvalidator.addValidation("m2", "req", " SVP enregistre la validite");
        }
    </script>
</body>
</html>