<?php
// Inclure la connexion à la base de données
require_once '../database/db.php';

// Activer les exceptions PDO pour la gestion des erreurs
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Initialisation du message de confirmation et des erreurs
$confirmationMessage = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $sujet = trim($_POST['sujet']);
    $description = trim($_POST['description']);

    // Validation des champs
    if (empty($sujet)) {
        $errors['sujet'] = 'Le sujet est obligatoire.';
    } elseif (strlen($sujet) > 100) {
        $errors['sujet'] = 'Le sujet ne doit pas dépasser 100 caractères.';
    }

    if (empty($description)) {
        $errors['description'] = 'La description est obligatoire.';
    } elseif (strlen($description) > 500) {
        $errors['description'] = 'La description ne doit pas dépasser 500 caractères.';
    }

    // Si aucune erreur, procéder à l'insertion
    if (empty($errors)) {
        try {
            // Préparer la requête SQL pour insérer la réclamation
            $query = "INSERT INTO reclamation (sujet, description) VALUES (:sujet, :description)";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':sujet', $sujet);
            $stmt->bindParam(':description', $description);

            // Exécuter la requête
            if ($stmt->execute()) {
                $confirmationMessage = 'Réclamation soumise avec succès.';
                // Réinitialiser les champs du formulaire après une soumission réussie
                $sujet = '';
                $description = '';
            }
        } catch (PDOException $e) {
            $confirmationMessage = 'Une erreur est survenue lors de la soumission de la réclamation.';
            error_log("Erreur PDO : " . $e->getMessage()); // Log de l'erreur
        }
    }
}
?>

<!-- Modal pour le formulaire de réclamation -->
<div class="modal fade" id="reclamationFormModal" tabindex="-1" aria-labelledby="reclamationFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reclamationFormModalLabel">Soumettre une réclamation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Affichage du message de confirmation -->
                <?php if (!empty($confirmationMessage)): ?>
                    <div class="alert alert-info"><?php echo htmlspecialchars($confirmationMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <!-- Formulaire de réclamation -->
                <form action="Reclamations.php" method="POST">
                    <div class="mb-3">
                        <label for="sujet" class="form-label">Sujet de la réclamation :</label>
                        <input type="text" id="sujet" name="sujet" class="form-control" value="<?php echo htmlspecialchars($sujet, ENT_QUOTES, 'UTF-8'); ?>" required>
                        <?php if (!empty($errors['sujet'])): ?>
                            <div class="text-danger"><?php echo htmlspecialchars($errors['sujet'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description du problème :</label>
                        <textarea id="description" name="description" rows="4" class="form-control" required><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        <?php if (!empty($errors['description'])): ?>
                            <div class="text-danger"><?php echo htmlspecialchars($errors['description'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary">Soumettre la réclamation</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script pour fermer le modal après une soumission réussie -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const confirmationMessage = "<?php echo $confirmationMessage; ?>";
        if (confirmationMessage.includes('succès')) {
            const modal = new bootstrap.Modal(document.getElementById('reclamationFormModal'));
            modal.hide();
        }
    });
</script>