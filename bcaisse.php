<?php
require("session.php"); 

if(($_SESSION['u_niveau'] != 6) && ($_SESSION['u_niveau'] != 7)) {
    header("location:index.php?error=false");
    exit;
}

// Fonction de pagination conservée à l'identique pour maintenir la compatibilité
function barre_navigation($nb_total, $nb_affichage_par_page, $debut, $nb_liens_dans_la_barre) { 
    $barre = ''; 
    if ($_SERVER['QUERY_STRING'] == "") { 
        $query = $_SERVER['PHP_SELF'].'?debut='; 
    } else { 
        $tableau = explode("debut=", $_SERVER['QUERY_STRING']); 
        $nb_element = count($tableau); 
        if ($nb_element == 1) { 
            $query = $_SERVER['PHP_SELF'].'?'.$_SERVER['QUERY_STRING'].'&debut='; 
        } else { 
            if ($tableau[0] == "") { 
                $query = $_SERVER['PHP_SELF'].'?debut='; 
            } else { 
                $query = $_SERVER['PHP_SELF'].'?'.$tableau[0].'debut='; 
            } 
        } 
    } 

    $page_active = floor(($debut/$nb_affichage_par_page)+1); 
    $nb_pages_total = ceil($nb_total/$nb_affichage_par_page); 

    if ($nb_liens_dans_la_barre%2==0) { 
        $cpt_deb1 = $page_active - ($nb_liens_dans_la_barre/2)+1; 
        $cpt_fin1 = $page_active + ($nb_liens_dans_la_barre/2); 
    } else { 
        $cpt_deb1 = $page_active - floor(($nb_liens_dans_la_barre/2)); 
        $cpt_fin1 = $page_active + floor(($nb_liens_dans_la_barre/2)); 
    } 

    if ($cpt_deb1 <= 1) { 
        $cpt_deb = 1; 
        $cpt_fin = $nb_liens_dans_la_barre; 
    } elseif ($cpt_deb1>1 && $cpt_fin1<$nb_pages_total) { 
        $cpt_deb = $cpt_deb1; 
        $cpt_fin = $cpt_fin1; 
    } else { 
        $cpt_deb = ($nb_pages_total-$nb_liens_dans_la_barre)+1; 
        $cpt_fin = $nb_pages_total; 
    } 

    if ($nb_pages_total <= $nb_liens_dans_la_barre) { 
        $cpt_deb=1; 
        $cpt_fin=$nb_pages_total; 
    } 

    if ($cpt_deb != 1) { 
        $cible = $query.(0); 
        $lien = '<a href="'.$cible.'" class="btn btn-sm btn-outline-primary">&lt;&lt;</a>&nbsp;'; 
    } else { 
        $lien=''; 
    } 
    $barre .= $lien; 

    for ($cpt = $cpt_deb; $cpt <= $cpt_fin; $cpt++) { 
        if ($cpt == $page_active) { 
            if ($cpt == $nb_pages_total) { 
                $barre .= '<span class="btn btn-sm btn-primary">'.$cpt.'</span>'; 
            } else { 
                $barre .= '<span class="btn btn-sm btn-primary">'.$cpt.'</span>&nbsp;'; 
            } 
        } else { 
            if ($cpt == $cpt_fin) { 
                $barre .= "<a href='".$query.(($cpt-1)*$nb_affichage_par_page)."' class='btn btn-sm btn-outline-primary'>"; 
                $barre .= $cpt."</a>"; 
            } else { 
                $barre .= "<a href='".$query.(($cpt-1)*$nb_affichage_par_page)."' class='btn btn-sm btn-outline-primary'>"; 
                $barre .= $cpt."</a>&nbsp;"; 
            } 
        } 
    } 

    $fin = ($nb_total - ($nb_total % $nb_affichage_par_page)); 
    if (($nb_total % $nb_affichage_par_page) == 0) { 
        $fin = $fin - $nb_affichage_par_page; 
    } 

    if ($cpt_fin != $nb_pages_total) { 
        $cible = $query.$fin; 
        $lien = '&nbsp;<a href="'.$cible.'" class="btn btn-sm btn-outline-primary">&gt;&gt;</a>'; 
    } else { 
        $lien=''; 
    } 
    $barre .= $lien; 

    return $barre;   
}  
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title><?php include("titre.php"); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
</head>
<?php require("bienvenue.php"); ?>
<body class="bg-light">
<div class="container-fluid mt-4">
    <div class="row g-4">
        <!-- Section 1: Choix de la date -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">ETAPE 1 : Choisir la date</h3>
                </div>
                <div class="card-body">
                    <form name="testform" id="testform" method="post" action="bcaisse_tmp_save.php">
                        <div class="mb-4">
                            <label class="form-label">Login</label>
                            <input name="blogin" type="hidden" id="blogin" value="<?php echo htmlspecialchars($id_nom); ?>">
                            <p class="form-control-static"><?php echo htmlspecialchars($id_nom); ?></p>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Date</label>
                            <input type="text" class="form-control" id="datePicker" name="date" required>
                        </div>

                        <input name="verification" type="hidden" id="verification" 
                               value="<?php 
                                    $sqfac = "SELECT * FROM $tbl_date";
                                    $resultfac = mysqli_query($linki, $sqfac);
                                    $verification = mysqli_fetch_array($resultfac);
                                    echo htmlspecialchars($verification['date']); 
                                ?>" />

                        <div class="text-end">
                            <button type="submit" name="Submit2" class="btn btn-primary px-4">
                                Enregistrement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-1"></div>

        <!-- Section 2: Confirmation de la date -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title mb-0">ETAPE 2 : Confirmer la date</h3>
                </div>
                <div class="card-body">
                    <?php 
                    $sqlCtmp = "SELECT * FROM $tbl_caisse_tmp";
                    $resultCtmp = mysqli_query($linki, $sqlCtmp);
                    $dataCtmp = mysqli_fetch_array($resultCtmp);
                    $datecaisseT = $dataCtmp['datecaisseT'];
                    ?>

                    <form name="form2" method="post" action="bcaisse_save.php">
                        <div class="mb-4">
                            <label class="form-label">Login</label>
                            <input name="blogin" type="hidden" class="form-control" 
                                   value="<?php echo htmlspecialchars($id_nom); ?>" readonly>
                            <p class="form-control-static"><?php echo htmlspecialchars($id_nom); ?></p>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Date confirmation</label>
                            <input name="date" type="hidden" class="form-control" 
                                   value="<?php echo htmlspecialchars($datecaisseT); ?>" readonly>
                            <p class="form-control-static fs-5">
                                <?php echo htmlspecialchars($datecaisseT); ?>
                            </p>
                        </div>

                        <input name="verification" type="hidden" id="verification" 
                               value="<?php echo htmlspecialchars($verification['date']); ?>" />

                        <div class="text-end">
                            <button type="submit" name="Submit" class="btn btn-success px-4">
                                CONFIRMATION
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
  <!-- Section tableau des résultats -->
<div class="row mt-4">
    <div class="col-12">
        <?php
        require 'fonction.php';
        
        $sql = "SELECT count(*) FROM $tbl_caisse";
        $resultat = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));
        
        $nb_total = mysqli_fetch_array($resultat);
        if (($nb_total = $nb_total[0]) == 0) {
            echo '<div class="alert alert-info">Aucune réponse trouvée</div>';
        } else {
            if (!isset($_GET['debut'])) $_GET['debut'] = 0;
            $nb_affichage_par_page = 10;
            
            $sql = "SELECT * FROM $tbl_caisse ORDER BY idcaisse DESC LIMIT ".$nb_affichage_par_page." OFFSET ".$_GET['debut'];
            $req = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));
        ?>
        
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th class="text-center" width="10%">N°</th>
                            <th class="text-center" width="35%">LOGIN</th>
                            <th class="text-center" width="35%">DATE</th>
                            <th class="text-center" width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($data = mysqli_fetch_array($req)) { ?>
                        <tr>
                            <td class="text-center"><?php echo htmlspecialchars($data['idcaisse']); ?></td>
                            <td class="text-center fw-bold"><?php echo htmlspecialchars($data['blogin']); ?></td>
                            <td class="text-center fw-bold"><?php echo htmlspecialchars($data['datecaisse']); ?></td>
                            <td class="text-center">
                                <a href="bcaisse_res.php" class="btn btn-danger btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Retour
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            <?php echo barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 10); ?>
        </div>
        <?php
        }
        mysqli_free_result($resultat);
        mysqli_close($linki);
        ?>
    </div>
</div>

</div><!-- Fin container-fluid -->

<?php include_once('pied.php'); ?>

<!-- Scripts de configuration -->
<script>
// Configuration du datepicker
flatpickr("#datePicker", {
    locale: "fr",
    dateFormat: "d/m/Y",
    minDate: "today",
    maxDate: new Date().fp_incr(30),
    defaultDate: "today"
});

// Validation du formulaire
$(document).ready(function() {
    $("#testform").validate({
        rules: {
            date: {
                required: true,
                date: true
            }
        },
        messages: {
            date: {
                required: "Veuillez sélectionner une date",
                date: "Format de date invalide"
            }
        },
        errorClass: "is-invalid",
        validClass: "is-valid",
        errorElement: "div",
        errorPlacement: function(error, element) {
            error.addClass("invalid-feedback");
            error.insertAfter(element);
        }
    });
});

// Fonction AJAX modernisée
function AjaxFunction() {
    const refville = document.getElementById('s1').value;
    const url = `fonction_dvq.php?refville=${refville}&sid=${Math.random()}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            const select = document.testform.quartier;
            select.options.length = 0;
            
            data.data.forEach(item => {
                const option = new Option(item.quartier, item.id_quartier);
                select.add(option);
            });
        })
        .catch(error => console.error('Erreur:', error));
}
</script>

</body>
</html>