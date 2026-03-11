<?php
// Inclure la connexion à la base de données
require_once '../database/db.php';

// Activer les exceptions PDO pour la gestion des erreurs
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Vérifier si l'ID de la facture est passé dans l'URL et est un entier valide
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $factureId = (int)$_GET['id'];

    try {
        // Récupérer les détails de la facture
        $query = "SELECT * FROM billing WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $factureId, PDO::PARAM_INT);
        $stmt->execute();
        
        // Récupérer les données de la facture
        $facture = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($facture) {
            // Afficher les détails de la facture
            ?>
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Détails de la Facture</title>
                <style>
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-bottom: 20px;
                    }
                    table, th, td {
                        border: 1px solid #000;
                    }
                    th, td {
                        padding: 8px;
                        text-align: left;
                    }
                    th {
                        background-color: #f2f2f2;
                    }
                </style>
            </head>
            <body>
                <h1>Détails de la Facture #<?php echo htmlspecialchars($facture['nfacture'], ENT_QUOTES, 'UTF-8'); ?></h1>

                <table>
                    <tr>
                        <th>Numéro de Facture</th>
                        <td><?php echo htmlspecialchars($facture['nfacture'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <th>Montant Total TTC</th>
                        <td><?php echo number_format($facture['totalttc'], 2); ?> €</td>
                    </tr>
                    <tr>
                        <th>Statut</th>
                        <td><?php echo ucfirst(htmlspecialchars($facture['etat'], ENT_QUOTES, 'UTF-8')); ?></td>
                    </tr>
                    <tr>
                        <th>Date d'Émission</th>
                        <td><?php echo date('d/m/Y', strtotime($facture['date'])); ?></td>
                    </tr>
                    <tr>
                        <th>Date Limite de Paiement</th>
                        <td><?php echo date('d/m/Y', strtotime($facture['datelimite'])); ?></td>
                    </tr>
                    <tr>
                        <th>Consommation 1</th>
                        <td><?php echo htmlspecialchars($facture['cons'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <th>Consommation 2</th>
                        <td><?php echo htmlspecialchars($facture['cons1'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <th>Consommation 3</th>
                        <td><?php echo htmlspecialchars($facture['cons2'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <th>Montant 1</th>
                        <td><?php echo number_format($facture['mont1'], 2); ?> €</td>
                    </tr>
                    <tr>
                        <th>Montant 2</th>
                        <td><?php echo number_format($facture['mont2'], 2); ?> €</td>
                    </tr>
                    <tr>
                        <th>Total HT</th>
                        <td><?php echo number_format($facture['totalht'], 2); ?> €</td>
                    </tr>
                    <tr>
                        <th>Taxe</th>
                        <td><?php echo number_format($facture['tax'], 2); ?> €</td>
                    </tr>
                </table>

                <a href="FactureList.php">Retour à la liste des factures</a>
            </body>
            </html>
            <?php
        } else {
            echo "<p>La facture demandée n'existe pas.</p>";
        }
    } catch (PDOException $e) {
        // Gérer les erreurs de base de données
        echo "<p>Une erreur s'est produite lors de la récupération des détails de la facture.</p>";
        error_log("Erreur PDO : " . $e->getMessage()); // Log de l'erreur
    }
} else {
    // Si aucun ID n'est passé ou s'il est invalide, rediriger vers la liste des factures
    header('Location: FactureList.php');
    exit;
}
?>