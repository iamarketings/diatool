<?php

echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
session_start();

require_once 'database/db.php';
include 'Views/Header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Inclure la sidebar -->
        <?php include 'Views/Sidebar.php'; ?>

        <div class="col p-4">
            <?php
            // Récupérer la page depuis l'URL
            $page = isset($_GET['page']) ? $_GET['page'] : 'factureList';

            // Router vers la bonne vue
            switch ($page) {
                case 'factureList':
                    include 'Views/FactureList.php';
                    break;
                case 'factureDetails':
                    include 'Views/FactureDetails.php';
                    break;
                case 'paymentHistorique':
                    include 'Views/PaymentHistorique.php';
                    break;
                case 'reclamations':
                    include 'Views/Reclamations.php';
                    break;
                case 'reclamationForm':
                    include 'Views/ReclamationForm.php';
                    break;
                default:
                    echo "<h1>Page non trouvée</h1>";
                    break;
            }
            ?>
        </div>
    </div>
</div>
