<?php
session_start();

if (!isset($_SESSION['user_id'])):
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client - Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen">
    <div class="flex h-full">
        <div class="w-5/12 bg-green-600">
            <!-- Zone verte à gauche -->
        </div>
        <div class="w-7/12 flex items-center justify-center">
            <div class="max-w-md w-full px-5">
                <h1 class="text-2xl font-bold mb-2">Se connecter</h1>
                <p class="text-gray-500 mb-6">Voyez ce qui se passe avec votre entreprise</p>
                
                <form action="../Controllers/Login.php" method="POST">
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" id="email" placeholder="john@example.com" required>
                    </div>
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" id="password" required>
                    </div>
                    <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition duration-200">Connexion</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php
else:
    header("Location: ../dashboard.php");
    exit;
endif;
?>
