<?php
require 'fonction.php';

function generateLicence($client_name, $expiration_date) {
    global $linki;
    
    // Générer la nouvelle clé
    $baseString = $client_name . '|' . $expiration_date . '|' . time();
    $licence_key = md5($baseString);
    
    // Désactiver toutes les anciennes licences
    $sql = "UPDATE licences SET status = 'expired'";
    mysqli_query($linki, $sql);
    
    // Insérer la nouvelle licence
    $sql = "INSERT INTO licences (client_name, licence_key, expiration_date, status) 
            VALUES (?, ?, ?, 'active')";
    $stmt = mysqli_prepare($linki, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $client_name, $licence_key, $expiration_date);
    $db_success = mysqli_stmt_execute($stmt);
    
    // Mettre à jour cle.crt
    $file_success = file_put_contents('cle.crt', $licence_key);
    
    return $db_success && $file_success;
}

$message = '';
$licence_key = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['client_name']) && isset($_POST['expiration_date'])) {
        $client_name = trim($_POST['client_name']);
        $expiration_date = $_POST['expiration_date'];
        
        if (empty($client_name) || empty($expiration_date)) {
            $message = '<div class="alert alert-danger">Tous les champs sont requis</div>';
        } else {
            if (generateLicence($client_name, $expiration_date)) {
                $message = '<div class="alert alert-success">Licence générée et activée avec succès !</div>';
                // Récupérer la licence active
                $sql = "SELECT licence_key FROM licences WHERE status = 'active' LIMIT 1";
                $result = mysqli_query($linki, $sql);
                $row = mysqli_fetch_assoc($result);
                $licence_key = $row['licence_key'];
            } else {
                $message = '<div class="alert alert-danger">Erreur lors de la génération de la licence</div>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Licences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Gestion des Licences</h3>
                    </div>
                    <div class="card-body">
                        <?php echo $message; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="client_name" class="form-label">Nom du Client</label>
                                <input type="text" class="form-control" id="client_name" name="client_name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="expiration_date" class="form-label">Date d'Expiration</label>
                                <input type="date" class="form-control" id="expiration_date" name="expiration_date" 
                                       value="<?php echo date('Y-m-d', strtotime('+1 year')); ?>" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Générer/Renouveler la Licence</button>
                        </form>
                        
                        <?php if ($licence_key): ?>
                        <div class="mt-4">
                            <h4>Licence Active :</h4>
                            <div class="p-3 bg-light">
                                <?php echo htmlspecialchars($licence_key); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>