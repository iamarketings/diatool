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

<?php
// Au début du fichier, après les includes
if(isset($_GET['error'])) {
    $error = $_GET['error'];
    echo '<div class="alert alert-danger">';
    
    switch($error) {
        case 'index_incorrect':
            echo 'Erreur : L\'index actuel ne peut pas être inférieur à l\'index précédent.';
            break;
        case 'amperage_manquant':
            echo 'Erreur : L\'ampérage n\'est pas défini.';
            break;
        case 'facture_existante':
            echo 'Erreur : Une facture existe déjà pour ce client dans cette période.';
            break;
        default:
            echo 'Une erreur s\'est produite lors de l\'enregistrement.';
    }
    
    echo '</div>';
}
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Document sans titre</title>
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
</style>
</head>
<?php
Require 'bienvenue.php';    // on appelle la page contenant la fonction

$sqlu = "SELECT * FROM $tbl_saisie where blogin='$id_nom'";
$resultu = mysqli_query($linki,$sqlu);
$bville = "";
$bquartier = "";
while ($rowu = mysqli_fetch_assoc($resultu)) {
   $bville=$rowu['bville'];
   $bquartier=$rowu['bquartier'];
}  

// Variables pour le suivi des factures
$serie_recherche = $nserie;
$serie_originale = $nserie;
$max_recherche = 3; // Limite de recherche en arrière
$compteur = 0;

// Stocker le mois actuel
$mois_actuel = getMonthName($nserie);
$annee_actuelle = $anneec;
?>
<body>
<table width="100%" border="0">
 <tr>
   <td width="42%"><a href="co_facturation_listeFac.php" class="btn btn-sm btn-success"> LISTE DES FACTURATIONS BT </a> | <a href="co_facturation_listeNoFac.php" class="btn btn-sm btn-success"> LISTE DES BT NON FACTURE </a></td>
   <td width="13%"><?php echo $bville ?></td>
   <td width="16%"><?php echo $bquartier ?></td>
   <td width="29%">
     <form name="form1" method="post" action="co_facturationuser.php">
       <input name="mr1" type="text" id="mr1" size="30">
       <input type="submit" name="Cherchez" id="Cherchez" class="btn btn-sm btn-default" value="Chercher par ID">
     </form>
   </td>
 </tr>
</table>

<div class="date-info">
   Période actuelle : <?php echo $mois_actuel . " " . $annee_actuelle; ?>
</div>

<?php
$sql = "SELECT count(*) FROM $tbl_contact where ville='$bville' and quartier='$bquartier' and statut='6' and (Tarif='2' or Tarif='3' or Tarif='4' or Tarif='6' or Tarif='7' or Tarif='8' or Tarif='9' or Tarif='11') and id NOT IN(SELECT id FROM $tbl_factsave where annee='$anneec' and nserie='$nserie')";
$resultat = mysqli_query($linki,$sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));  

$nb_total = mysqli_fetch_array($resultat);  
if (($nb_total = $nb_total[0]) == 0) {  
   echo '</br>';
   echo 'Veuillez choisir la Ville et le quartier pour debuter la saisie des factures';  
} else { 
   if (!isset($_GET['debut'])) $_GET['debut'] = 0; 
   $nb_affichage_par_page = 1; 

   $sql = "SELECT *, amperage, chtaxe FROM $tbl_contact where ville='$bville' and quartier='$bquartier' and statut='6' and (Tarif='2' or Tarif='3' or Tarif='4' or Tarif='6' or Tarif='7' or Tarif='8' or Tarif='9' or Tarif='11') and id NOT IN(SELECT id FROM $tbl_factsave where annee='$anneec' and nserie='$nserie') ORDER BY id ASC LIMIT ".$nb_affichage_par_page." OFFSET ".$_GET['debut'];  
   $req = mysqli_query($linki,$sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));  

   while($data = mysqli_fetch_array($req)) {
       $idcl = $data['id'];
       
       // Recherche du dernier mois facturé
       $last_bill_sql = "SELECT * FROM $tbl_factsave WHERE id='$idcl' ORDER BY nserie DESC LIMIT 1";
       $last_bill_result = mysqli_query($linki, $last_bill_sql);
       $last_bill = mysqli_fetch_array($last_bill_result);
       
       if($last_bill) {
           $dernier_mois = getMonthName($last_bill['nserie']);
           $mois_manquants = $nserie - $last_bill['nserie'];
       }
?>
       <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" bgcolor="#CCCCCC">
           <tr bgcolor="#3071AA">
               <td width="47%" align="center">&nbsp;</td>
               <td width="53%" align="center">&nbsp;</td>
           </tr>
           <tr>
               <td align="center" bgcolor="#FFFFFF">
                   <table width="100%" height="201" border="0" cellpadding="3" cellspacing="1" bgcolor="#FFFFFF">
                       <tr>
                           <td width="34%">ID_CLIENT</td>
                           <td width="2%">&nbsp;</td>
                           <td width="64%"><strong><?php echo $data['id'];?></strong></td>
                       </tr>
                       <tr>
                           <td>Police </td>
                           <td>&nbsp;</td>
                           <td><strong><?php echo $data['Police'];?></strong></td>
                       </tr>
                       <tr>
                           <td><strong><font color="#000000" size="2">Reference géographique</font></strong></td>
                           <td>&nbsp;</td>
                           <td>&nbsp;</td>
                       </tr>
                       <tr>
                           <td>Coefficient TI</td>
                           <td>&nbsp;</td>
                           <td><?php echo $data['coefTi'];?></td>
                       </tr>
                       <tr>
                           <td><strong><font size="2">Nom et Prénom <font size="2"><font color="#FF0000"> *</font></font></font></strong></td>
                           <td>&nbsp;</td>
                           <td><?php echo $data['nomprenom'];?></td>
                       </tr>
                       <tr>
                           <td><strong><font size="2">Ville</font></strong></td>
                           <td>&nbsp;</td>
                           <td><strong><?php echo $data['ville'];?></strong></td>
                       </tr>
                       <tr>
                           <td><strong><font size="2"><font size="2">Quartier</font></font></strong></td>
                           <td>&nbsp;</td>
                           <td><strong><?php echo $data['quartier'];?></strong></td>
                       </tr>
                   </table>
               </td>
               <td align="center" bgcolor="#FFFFFF">
                   <form name="form2" method="post" action="co_facturation_save.php">
                       <table width="100%" height="201" border="0" cellpadding="3" cellspacing="1" bgcolor="#FFFFFF">
                           <tr>
                               <td width="23%"> Index Actuel</td>
                               <td width="2%">&nbsp;</td>
                               <td width="25%"><strong>
                                   <input class="form-control" name="nf" type="text" id="nf" size="20" />
                               </strong></td>
                               <td width="50%">S.I</td>
                           </tr>
                           <?php
                           //recherche du report 
                           $sqlp = "SELECT * FROM $tbl_fact WHERE id='$idcl' and st='E' ORDER BY idf desc limit 0,1";  
                           $resultp=mysqli_query($linki,$sqlp);
                           $datap=mysqli_fetch_array($resultp);
                                   
                           //affichage des facturations
                           $sqfac="SELECT * FROM $tbl_fact WHERE id='$idcl' and st='E' ORDER BY idf desc limit 0,1";
                           $resultfac=mysqli_query($linki,$sqfac);
                           $datindex=mysqli_fetch_array($resultfac);
                           ?>
                           <tr>
                               <td>Nouveau Index</td>
                               <td>&nbsp;</td>
                               <td><strong>
                                   <input name="n" type="text" class="form-control" id="n" value="<?php
                               if(!isset($datindex['nf'])|| empty($datindex['nf'])){ echo 0;} else { echo $datindex['nf'];} ?>" size="20" readonly />
                               </strong></td>
                               <td>S.I</td>
                           </tr>
                           <tr>
                               <td>Ancien Index</td>
                               <td>&nbsp;</td>
                               <td><strong>
                                   <input name="a" type="text" class="form-control" id="a" value="<?php
                               if(!isset($datindex['n'])|| empty($datindex['n'])){ echo 0;} else { echo $datindex['n'];} ?>" size="20" readonly />
                               </strong></td>
                               <td>S.I</td>
                           </tr>
                           <tr>
                               <td>Impayé</td>
                               <td>&nbsp;</td>
                               <td><strong>
                                   <input name="impayee" type="text" class="form-control" id="impayee" value="<?php
                               if(!isset($datap['report'])|| empty($datap['report'])){ echo 0;} else { echo $datap['report'];} ?>" size="20" readonly />
                               </strong></td>
                               <td>KMF</td>
                           </tr>
                           <tr>
                               <td>&nbsp;</td>
                               <td>&nbsp;</td>
                               <td><input type="submit" name="button" id="button" class="btn btn-primary" value="Enregistrer"></td>
                               <td>&nbsp;</td>
                           </tr>
                           <tr>
                               <td colspan="4">
                                   <input type="hidden" name="idf" value="<?php echo $datap['idf']; ?>" />
                                   <input type="hidden" name="Tarif" value="<?php echo $data['Tarif']; ?>" />
                                   <input type="hidden" name="amperage" value="<?php echo $data['amperage']; ?>" />
                                   <input type="hidden" name="chtaxe" value="<?php echo $data['chtaxe']; ?>" />
                                   <input type="hidden" name="Police" value="<?php echo $data['Police']; ?>" />
                                   <input type="hidden" name="coefTi" value="<?php echo $data['coefTi'];?>" />
                                   <input type="hidden" name="id" value="<?php echo $data['id']; ?>" />
                                   <input type="hidden" name="st" value="E" />
                                   <input type="hidden" name="id_nom" value="<?php echo $id_nom; ?>" />
                                   <input type="hidden" name="libelle" value="Facture" />
                                   <input type="hidden" name="bstatut" value="saisie" />
                                   <input type="hidden" name="bnom" value="<?php echo $data['nomprenom']; ?>" />
                                   <input type="hidden" name="bquartier" value="<?php echo $data['quartier']; ?>" />
                                   <input type="hidden" name="id_user" value="<?php echo $id_user; ?>" />
                                   <input type="hidden" name="bville" value="<?php echo $data['ville']; ?>" />
                               </td>
                           </tr>
                       </table>
                       <?php if($last_bill && $mois_manquants > 0): ?>
                       <div class="alert-custom">
                           Dernière facture : <?php echo $dernier_mois . " " . $annee_actuelle; ?><br>
                           Factures manquantes : <?php echo $mois_manquants; ?> mois
                       </div>
                       <?php endif; ?>
                   </form>
               </td>
           </tr>
       </table>
<?php
   }
   echo barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 10);
}
?>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
   <tr>
       <td height="21"><?php include_once('pied.php'); ?></td>
   </tr>
</table>

<script>
$(document).ready(function() {
   // Validation numérique pour le champ Index Actuel
   $('#nf').on('input', function() {
       this.value = this.value.replace(/[^0-9]/g, '');
   });

   // Validation du formulaire
   $('form[name="form2"]').on('submit', function(e) {
       if(!$('#nf').val()) {
           alert('Veuillez saisir l\'index actuel');
           e.preventDefault();
           return false;
       }
   });
});
</script>

</body>
</html>