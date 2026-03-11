<?php
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';
require 'configuration.php';

if(($_SESSION['u_niveau'] != 2)) {
    header("location:index.php?error=false");
    exit;
}

// Fonction pour convertir le numéro de série en nom de mois
function getMonthName($serie) {
    $months = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
    ];
    return isset($months[$serie]) ? $months[$serie] : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Facturation MT</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        .alert-custom {
            color: #842029;
            background-color: #f8d7da;
            border-color: #f5c2c7;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .date-info {
            font-size: 14px;
            color: #0d6efd;
            margin-top: 10px;
            font-weight: bold;
        }
        .form-container {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .panel-mt {
            margin-bottom: 20px;
        }
        .index-group {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<?php
require 'bienvenue.php';    // on appelle la page contenant la fonction

$sqlu = "SELECT * FROM $tbl_saisie where blogin='$id_nom'";
$resultu = mysqli_query($linki,$sqlu);
$bville = "";
$bquartier = "";

while ($rowu = mysqli_fetch_assoc($resultu)) {
    $bville=$rowu['bville'];
    $bquartier=$rowu['bquartier'];
} 

// Variables pour le suivi des factures
$mois_actuel = getMonthName($nserie);
$annee_actuelle = $anneec;
?>
<div class="panel panel-primary panel-mt">
    <div class="panel-heading">
        <h3 class="panel-title">Facturation MT</h3>
    </div>
    <div class="panel-body">
        <form action="paiement_apercu.php" method="post" name="form1" id="form2">
            <a href="impression_factMT.php" class="btn btn-sm btn-success">LISTE DES FACTURATIONS MT</a> |
            <a href="co_liste_factNoclientMT.php" class="btn btn-sm btn-success">LISTE DES MT NON FACTURÉ</a>
        </form>
    </div>
</div>

<div class="date-info">
    Période actuelle : <?php echo $mois_actuel . " " . $annee_actuelle; ?>
</div>

<?php
$sql = "SELECT count(*) as total FROM $tbl_contact where statut='6' and Tarif='10' and id NOT IN(SELECT id FROM $tbl_factsave where annee='$anneec' and nserie='$nserie')";

$resultat = mysqli_query($linki,$sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));  
$nb_total = mysqli_fetch_array($resultat);

if (($nb_total = $nb_total['total']) == 0) {
    echo '<div class="alert alert-info mt-3">Aucun client MT à facturer pour cette période</div>';  
} else {
    if (!isset($_GET['debut'])) $_GET['debut'] = 0; 
    $nb_affichage_par_page = 1;

    $sql = "SELECT * FROM $tbl_contact where statut='6' and Tarif='10' and id NOT IN(SELECT id FROM $tbl_factsave where annee='$anneec' and nserie='$nserie') ORDER BY id ASC LIMIT ".$nb_affichage_par_page." OFFSET ".$_GET['debut'];  
    $req = mysqli_query($linki,$sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));  

    while($data = mysqli_fetch_array($req)) { 
        $idcl = $data['id'];
?>
        <div class="container-fluid mt-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Information Client</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <td width="34%">ID_CLIENT</td>
                                    <td><strong><?php echo $data['id'];?></strong></td>
                                </tr>
                                <tr>
                                    <td>Police</td>
                                    <td><strong><?php echo $data['Police'];?></strong></td>
                                </tr>
                                <tr>
                                    <td>Coefficient TI</td>
                                    <td><?php echo $data['coefTi'];?></td>
                                </tr>
                                <tr>
                                    <td>Nom et Prénom <span class="text-danger">*</span></td>
                                    <td><?php echo $data['nomprenom'];?></td>
                                </tr>
                                <tr>
                                    <td>Ville</td>
                                    <td><strong><?php echo $data['ville'];?></strong></td>
                                </tr>
                                <tr>
                                    <td>Quartier</td>
                                    <td><strong><?php echo $data['quartier'];?></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <?php
                // Recherche du report 
                $sqlp = "SELECT * FROM $tbl_fact WHERE id='$idcl' and st='E' ORDER BY idf desc limit 0,1";  
                $resultp = mysqli_query($linki,$sqlp);
                $datap = mysqli_fetch_array($resultp);
                        
                // Affichage des facturations
                $sqfac = "SELECT * FROM $tbl_fact WHERE id='$idcl' and st='E' ORDER BY idf desc limit 0,1";
                $resultfac = mysqli_query($linki,$sqfac);
                $datindex = mysqli_fetch_array($resultfac);
                ?>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Saisie des Index</h5>
                            <form name="form2" method="post" action="co_facturationMT_save.php" class="form-container">
                                <div class="row index-group">
                                    <div class="col-md-6">
                                        <label>Index Jour Actuel</label>
                                        <input name="nf" type="text" class="form-control" id="nf" required />
                                        <small class="text-muted">S.I</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Index Nuit Actuel</label>
                                        <input name="nf2" type="text" class="form-control" id="nf2" required />
                                        <small class="text-muted">S.I</small>
                                    </div>
                                </div>

                                <div class="row index-group">
                                    <div class="col-md-6">
                                        <label>Nouveau Index Jour</label>
                                        <input name="n" type="text" class="form-control" id="n" 
                                            value="<?php echo (!isset($datindex['nf']) || empty($datindex['nf'])) ? '0' : $datindex['nf']; ?>" 
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label>Nouveau Index Nuit</label>
                                        <input name="n2" type="text" class="form-control" id="n2" 
                                            value="<?php echo (!isset($datindex['nf2']) || empty($datindex['nf2'])) ? '0' : $datindex['nf2']; ?>" 
                                            readonly />
                                    </div>
                                </div>

                                <div class="row index-group">
                                    <div class="col-md-6">
                                        <label>Ancien Index Jour</label>
                                        <input name="a" type="text" class="form-control" id="a" 
                                            value="<?php echo (!isset($datindex['n']) || empty($datindex['n'])) ? '0' : $datindex['n']; ?>" 
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label>Ancien Index Nuit</label>
                                        <input name="a2" type="text" class="form-control" id="a2" 
                                            value="<?php echo (!isset($datindex['n2']) || empty($datindex['n2'])) ? '0' : $datindex['n2']; ?>" 
                                            readonly />
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Impayé</label>
                                        <input name="impayee" type="text" class="form-control" id="impayee" 
                                            value="<?php echo (!isset($datap['report']) || empty($datap['report'])) ? '0' : $datap['report']; ?>" 
                                            readonly />
                                        <small class="text-muted">KMF</small>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-end">
                                        <button type="submit" name="button" id="button" class="btn btn-primary">
                                            Enregistrer
                                        </button>
                                    </div>
                                </div>

                                <!-- Champs cachés -->
                                <input type="hidden" name="coefTi" value="<?php echo $data['coefTi']; ?>" />
                                <input type="hidden" name="idf" value="<?php echo $datap['idf']; ?>" />
                                <input type="hidden" name="Tarif" value="<?php echo $data['Tarif']; ?>" />
                                <input type="hidden" name="amperage" value="<?php echo $data['amperage']; ?>" />
                                <input type="hidden" name="chtaxe" value="<?php echo $data['chtaxe']; ?>" />
                                <input type="hidden" name="Police" value="<?php echo $data['Police']; ?>" />
                                <input type="hidden" name="id" value="<?php echo $data['id']; ?>" />
                                <input type="hidden" name="st" value="E" />
                                <input type="hidden" name="id_nom" value="<?php echo $id_nom; ?>" />
                                <input type="hidden" name="libelle" value="Facture" />
                                <input type="hidden" name="bstatut" value="saisie" />
                                <input type="hidden" name="bnom" value="<?php echo $data['nomprenom']; ?>" />
                                <input type="hidden" name="bquartier" value="<?php echo $data['quartier']; ?>" />
                                <input type="hidden" name="tmt" value="<?php echo $data['tmt']; ?>" />
                                <input type="hidden" name="id_user" value="<?php echo $id_user; ?>" />
                            </form>

                            <?php
                            // Vérification des factures manquantes
                            $last_bill_sql = "SELECT * FROM $tbl_factsave WHERE id='$idcl' ORDER BY nserie DESC LIMIT 1";
                            $last_bill_result = mysqli_query($linki, $last_bill_sql);
                            $last_bill = mysqli_fetch_array($last_bill_result);
                            
                            if($last_bill) {
                                $dernier_mois = getMonthName($last_bill['nserie']);
                                $mois_manquants = $nserie - $last_bill['nserie'];
                                if($mois_manquants > 0) {
                                    ?>
                                    <div class="alert-custom mt-3">
                                        Dernière facture : <?php echo $dernier_mois . " " . $annee_actuelle; ?><br>
                                        Factures manquantes : <?php echo $mois_manquants; ?> mois
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    mysqli_free_result($req); 
    echo '<div class="mt-3">'.barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 10).'</div>';  
}  
mysqli_free_result($resultat);  
mysqli_close($linki);  
?>

<footer class="mt-4">
    <?php include_once('pied.php'); ?>
</footer>

<script>
$(document).ready(function() {
    // Validation numérique pour les champs Index
    $('#nf, #nf2').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Validation du formulaire
    $('form[name="form2"]').on('submit', function(e) {
        if(!$('#nf').val() || !$('#nf2').val()) {
            alert('Veuillez saisir les index jour et nuit');
            e.preventDefault();
            return false;
        }
        
        // Validation des index
        const nf = parseInt($('#nf').val());
        const n = parseInt($('#n').val());
        const nf2 = parseInt($('#nf2').val());
        const n2 = parseInt($('#n2').val());
        
        if(nf < n || nf2 < n2) {
            alert('L\'index actuel ne peut pas être inférieur à l\'index précédent');
            e.preventDefault();
            return false;
        }
    });
});
</script>

</body>
</html>