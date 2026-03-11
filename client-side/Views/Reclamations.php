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

// Récupérer toutes les réclamations
$query = "SELECT * FROM reclamation ORDER BY date_reclamation DESC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$reclamations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client - Réclamations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Sidebar styles */
        .sidebar {
            background-color: #f8f9fa;
            height: 100vh;
            position: fixed;
            width: 250px;
            transition: width 0.3s;
        }

        .sidebar:hover {
            width: 260px;
        }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            padding: 15px;
            color: #333;
            text-decoration: none;
            transition: background-color 0.3s, color 0.3s;
        }

        .sidebar-nav-item i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .sidebar-nav-item:hover {
            background-color: #e9ecef;
            color: #007bff;
        }

        .sidebar-nav-item.active {
            background-color: #349B61;
            color: white;
            border-radius: 5px;
        }

        .sidebar-nav-item.active i {
            color: white;
        }

        .sidebar h1 {
            font-size: 1.5rem;
            color: #007bff;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 sidebar p-0">
            <div class="p-4">
                <h1 class="fs-4 fw-bold">LOGO</h1>
            </div>
            <nav class="px-3 py-2">
                <a href="FactureList.php" class="sidebar-nav-item">
                    <i class="bi bi-file-text"></i>
                    <span>Factures</span>
                </a>
                <a href="PaymentHistorique.php" class="sidebar-nav-item">
                    <i class="bi bi-credit-card"></i>
                    <span>Paiements</span>
                </a>
                <a href="Reclamations.php" class="sidebar-nav-item active">
                    <i class="bi bi-exclamation-triangle"></i>
                    <span>Réclamations</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 offset-lg-2 bg-light p-4">
            <div class="mb-4">
                <h1 class="fs-4 fw-bold">Espace client</h1>
            </div>
            <!-- Stats Cards -->
            <?php include 'dashboard.php'; ?>

            <!-- Search and Button -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="position-relative flex-grow-1 me-3">
                    <i class="bi bi-search position-absolute search-icon"></i>
                    <input type="text" class="form-control search-input" placeholder="Rechercher...">
                </div>
                <button class="btn btn-success d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#reclamationFormModal">
                    <i class="bi bi-plus-circle me-2"></i>
                    Réclamer
                </button>
            </div>

            <!-- Réclamations List -->
            <div class="bg-white rounded-lg p-4 shadow-sm">
                <h3 class="fs-5 fw-medium mb-4">Réclamation</h3>
                <div class="scrollable-list">
                    <?php if ($reclamations): ?>
                        <?php foreach ($reclamations as $reclamation): ?>
                            <div class="facture-item reclamation-item" data-id="<?php echo $reclamation['id']; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <div class="small text-secondary">Ref : <?php echo $reclamation['id']; ?></div>
                                        <div class="fw-medium mt-1"><?php echo htmlspecialchars($reclamation['sujet']); ?></div>
                                        <div class="small text-secondary"><?php echo date('d/m/Y', strtotime($reclamation['date_reclamation'])); ?></div>
                                        <div class="small text-secondary mt-2 text-truncate" style="max-width: 400px;">
                                            <?php echo htmlspecialchars($reclamation['description']); ?>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <?php if ($reclamation['statut'] === 'En attente'): ?>
                                            <i class="bi bi-exclamation-circle text-warning me-1"></i>
                                            <span class="status-badge badge-warning">En attente</span>
                                        <?php elseif ($reclamation['statut'] === 'Résolue'): ?>
                                            <i class="bi bi-check-circle text-success me-1"></i>
                                            <span class="status-badge badge-success">Résolu</span>
                                        <?php else: ?>
                                            <i class="bi bi-clock text-primary me-1"></i>
                                            <span class="status-badge badge-secondary"><?php echo htmlspecialchars($reclamation['statut']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-info">Aucune réclamation trouvée.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Données des réclamations
const reclamationsData = <?php echo json_encode($reclamations); ?>;

// Fonction pour obtenir une réclamation par ID
function getReclamationById(id) {
    return reclamationsData.find(r => r.id === id);
}

// Fonction pour afficher les détails dans le modal
function showReclamationDetails(id) {
    const reclamation = getReclamationById(id);
    if (!reclamation) return;

    // Remplir les informations du modal
    document.getElementById('modal-reference').textContent = reclamation.id;
    document.getElementById('modal-titre').textContent = reclamation.sujet;
    document.getElementById('modal-date').textContent = new Date(reclamation.date_reclamation).toLocaleDateString();
    document.getElementById('modal-description').textContent = reclamation.description;

    // Afficher le badge de statut approprié
    const statusContainer = document.getElementById('modal-status-container');
    statusContainer.innerHTML = '';
    let statusIcon = document.createElement('i');
    statusIcon.classList.add('bi', 'me-2');
    let statusBadge = document.createElement('span');
    statusBadge.classList.add('status-badge');

    if (reclamation.statut === 'En attente') {
        statusIcon.classList.add('bi-exclamation-circle', 'text-warning');
        statusBadge.classList.add('badge-warning');
        statusBadge.textContent = 'En attente';
    } else if (reclamation.statut === 'Résolue') {
        statusIcon.classList.add('bi-check-circle', 'text-success');
        statusBadge.classList.add('badge-success');
        statusBadge.textContent = 'Résolu';
    } else {
        statusIcon.classList.add('bi-clock', 'text-primary');
        statusBadge.classList.add('badge-secondary');
        statusBadge.textContent = reclamation.statut;
    }

    statusContainer.appendChild(statusIcon);
    statusContainer.appendChild(statusBadge);

    // Afficher le modal
    const reclamationModal = new bootstrap.Modal(document.getElementById('reclamationModal'));
    reclamationModal.show();
}

// Ajouter des écouteurs d'événements pour tous les éléments de réclamation
document.addEventListener('DOMContentLoaded', () => {
    // Ajouter des écouteurs aux réclamations
    const reclamationItems = document.querySelectorAll('.reclamation-item');
    reclamationItems.forEach(item => {
        item.addEventListener('click', () => {
            const reclamationId = item.getAttribute('data-id');
            showReclamationDetails(reclamationId);
        });
    });

    // Fonctionnalité de recherche
    const searchInput = document.querySelector('.search-input');
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        const reclamationItems = document.querySelectorAll('.reclamation-item');
        reclamationItems.forEach(item => {
            const reclamationId = item.getAttribute('data-id');
            const reclamation = getReclamationById(reclamationId);
            if (!reclamation) return;
            const shouldShow =
                reclamation.id.toLowerCase().includes(searchTerm) ||
                reclamation.sujet.toLowerCase().includes(searchTerm) ||
                reclamation.description.toLowerCase().includes(searchTerm);
            item.style.display = shouldShow ? 'block' : 'none';
        });
    });
});
</script>
</body>
</html>