<?php
// Inclure la connexion à la base de données
require_once '../database/db.php';

// Vérifier si l'ID de la facture est passé dans l'URL
if (isset($_GET['id'])) {
    $factureId = (int)$_GET['id'];

    // Récupérer les informations de la facture
    $query = "SELECT * FROM billing WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $factureId, PDO::PARAM_INT);
    $stmt->execute();

    // Récupérer la facture
    $facture = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($facture) {
        // Récupérer l'historique des paiements pour cette facture
        $queryPaiements = "SELECT * FROM paiements WHERE idf = :facture_id";
        $stmtPaiements = $pdo->prepare($queryPaiements);
        $stmtPaiements->bindParam(':facture_id', $factureId, PDO::PARAM_INT);
        $stmtPaiements->execute();
        
        $paiements = $stmtPaiements->fetchAll(PDO::FETCH_ASSOC);
        
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Historique des Paiements - Facture #<?php echo $facture['nfacture']; ?></title>
        </head>
        <body>
            <h1>Historique des Paiements pour la Facture #<?php echo $facture['nfacture']; ?></h1>
            
            <table border="1">
                <thead>
                    <tr>
                        <th>Numéro de Facture</th>
                        <th>Montant Payé</th>
                        <th>Date du Paiement</th>
                        <th>Moyen de Paiement</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (count($paiements) > 0) {
                        foreach ($paiements as $paiement) {
                            echo "<tr>";
                            echo "<td>" . $facture['nfacture'] . "</td>";
                            echo "<td>" . number_format($paiement['montant'], 2) . " €</td>";
                            echo "<td>" . date('d/m/Y', strtotime($paiement['date_paiement'])) . "</td>";
                            echo "<td>" . ucfirst($paiement['moyen_paiement']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>Aucun paiement trouvé pour cette facture.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <a href="FactureList.php">Retour à la liste des factures</a>
        </body>
        </html>
        <?php
    } else {
        echo "<p>La facture demandée n'existe pas.</p>";
    }
} else {
    // Si aucun ID n'est passé, rediriger vers la liste des factures
    header('Location: FactureList.php');
    exit;
}
?>
