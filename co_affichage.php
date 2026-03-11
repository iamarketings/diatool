<?php
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php include "titre.php" ?> - Liste des clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            position: relative;
            min-height: 100vh;
        }
        .top-menu {
            position: relative;
            z-index: 1030;
        }
        .main-content {
            padding-top: 20px;
        }
        .search-panel {
            margin-bottom: 2rem;
        }
        .table-container {
            margin-top: 2rem;
        }
        .client-table th {
            background-color: #0d6efd;
            color: white;
            font-weight: 500;
        }
        .search-form {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
            padding: 1rem;
        }
        .error-message {
            display: none;
            color: red;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }
        .form-group {
            flex: 1;
        }
        .card-body * {
            font-size: 14px;
        }
        .pagination-container {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px 0;
        }
        .gras {
            width: 100%;
            text-align: center;
        }
        .gras span, .gras a {
            padding: 8px 12px;
            margin: 0 4px;
            border: 1px solid #ddd;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
        }
        .gras a:hover {
            background-color: #f0f0f0;
            border-color: #bbb;
        }
        .gras span {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .btn-action {
            white-space: nowrap;
        }
    </style>
</head>

<body class="bg-light">
    <div class="top-menu">
        <?php Require("bienvenue.php"); ?>
    </div>

    <div class="main-content">
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="card search-panel">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">Recherche par ID Client</h5>
                        </div>
                        <div class="card-body">
                            <form action="re_chercherid.php" method="get" class="search-form" onsubmit="return validateForm('mr2')">
                                <div class="form-group">
                                    <input type="text" name="mr2" id="mr2" class="form-control" placeholder="Entrez l'ID client">
                                    <div id="error-mr2" class="error-message">Veuillez saisir un ID client</div>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card search-panel">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">Recherche détaillée</h5>
                        </div>
                        <div class="card-body">
                            <form action="imp_chercher.php" method="get" class="search-form" onsubmit="return validateForm('mr1')">
                                <div class="form-group">
                                    <input type="text" name="mr1" id="mr1" class="form-control" placeholder="Rechercher par nom, ville, quartier...">
                                    <div id="error-mr1" class="error-message">Veuillez saisir un terme de recherche</div>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card search-panel">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">Historique Client</h5>
                        </div>
                        <div class="card-body">
                            <form action="co_facture_user.php" method="get" class="search-form" onsubmit="return validateForm('history-id')">
                                <div class="form-group">
                                    <input type="text" name="id" id="history-id" class="form-control" placeholder="ID Client">
                                    <div id="error-history-id" class="error-message">Veuillez saisir un ID client</div>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-history"></i> Consulter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card search-panel">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="card-title mb-0">Archives</h5>
                        </div>
                        <div class="card-body">
                            <form action="z_co_facture_user.php" method="get" class="search-form" onsubmit="return validateForm('archive-id')">
                                <div class="form-group">
                                    <select name="annee" class="form-select mb-2">
                                        <?php
                                        $sql81 = "SELECT * FROM z_annee ORDER BY annee ASC";
                                        $result81 = mysqli_query($linki, $sql81);
                                        if ($result81) {
                                            while ($row81 = mysqli_fetch_assoc($result81)) {
                                                echo '<option value="' . htmlspecialchars($row81['annee']) . '">' . 
                                                    htmlspecialchars($row81['annee']) . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                    <input type="text" name="id" id="archive-id" class="form-control" placeholder="ID Client">
                                    <div id="error-archive-id" class="error-message">Veuillez saisir un ID client</div>
                                </div>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-archive"></i> Consulter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <a href="client_document_chercher.php" class="btn btn-secondary">
                        <i class="fas fa-file-alt"></i> Rechercher un document
                    </a>
                </div>
            </div>

            <div class="table-container">
                <?php
                require 'configuration.php';
                $sql = "SELECT count(*) FROM $tbl_contact WHERE statut='6'";
                $resultat = mysqli_query($linki, $sql);
                $nb_total = mysqli_fetch_array($resultat)[0];

                if ($nb_total == 0) {
                    echo '<div class="alert alert-info">Aucun résultat trouvé</div>';
                } else {
                    if (!isset($_GET['debut'])) $_GET['debut'] = 0;
                    $nb_affichage_par_page = 50;
                    $sql = "SELECT * FROM $tbl_contact WHERE statut='6' ORDER BY nomprenom ASC LIMIT ".$nb_affichage_par_page." OFFSET ".$_GET['debut'];
                    $req = mysqli_query($linki, $sql);
                ?>
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Liste des clients</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped client-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Police</th>
                                        <th>Nom et Prénom</th>
                                        <th>Téléphone</th>
                                        <th>Ville</th>
                                        <th>Quartier</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($data = mysqli_fetch_array($req)) { ?>
                                        <tr>
                                            <td>
                                                <a href="co_affichage_user.php?id=<?php echo md5(microtime()).$data['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <?php echo htmlspecialchars($data['id']); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars($data['Police']); ?></td>
                                            <td><?php echo htmlspecialchars($data['nomprenom']); ?></td>
                                            <td><?php echo htmlspecialchars($data['tel']); ?></td>
                                            <td><?php echo htmlspecialchars($data['ville']); ?></td>
                                            <td><?php echo htmlspecialchars($data['quartier']); ?></td>
                                            <td class="text-center">
                                                <a href="co_affichage_user.php?id=<?php echo md5(microtime()).$data['id']; ?>" 
                                                   class="btn btn-sm btn-success btn-action">
                                                    <i class="fas fa-eye"></i> Aperçu
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-container">
                            <?php echo barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 10); ?>
                        </div>
                    </div>
                </div>
                <?php
                }
                mysqli_free_result($req);
                mysqli_free_result($resultat);
                mysqli_close($linki);
                ?>
            </div>
        </div>
    </div>

    <script>
        function validateForm(inputId) {
            const input = document.getElementById(inputId);
            const errorDiv = document.getElementById('error-' + inputId);

            if (!input.value.trim()) {
                errorDiv.style.display = 'block';
                input.focus();
                return false;
            }

            errorDiv.style.display = 'none';
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input[type="text"]');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const errorDiv = document.getElementById('error-' + this.id);
                    if (errorDiv) {
                        errorDiv.style.display = 'none';
                    }
                });
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>