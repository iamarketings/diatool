<?php
require 'session.php';
require 'fc-affichage.php';
require 'fonction.php';

if(($_SESSION['u_niveau'] != 7)) {
    header("location:index.php?error=false");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php include("titre.php"); ?></title>
    <meta name="viewport" content="width=device-width, minimum-scale=0.25"/>
    <script language="JavaScript" src="js/validator.js" type="text/javascript" xml:space="preserve"></script>
</head>
<?php require("bienvenue.php"); ?>
<body>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title">Modifier un utilisateur</h3>
    </div>
    <div class="panel-body">
        <?php
        $id = substr($_REQUEST["id"], 32);
        $sql3 = "SELECT * FROM $tbl_utilisateur WHERE id_u='$id'";
        $result3 = mysqli_query($linki, $sql3);
        $rows3 = mysqli_fetch_array($result3);
        ?>
        
        <form name="form1" method="post" action="utilisateur_updates.php" class="form-horizontal">
            <div class="form-group">
                <label class="col-sm-2 control-label">Nom</label>
                <div class="col-sm-4">
                    <input name="mnom" type="text" id="mnom" value="<?php echo trim($rows3['u_nom']); ?>" class="form-control" required>
                </div>
                
                <label class="col-sm-2 control-label">Niveau</label>
                <div class="col-sm-4">
                    <select name="mniveau" id="mniveau" class="form-control">
                        <option value="<?php echo $rows3['u_niveau']; ?>" selected><?php echo $rows3['type']; ?></option>
                        <?php require 'fonction_niveau_choix.php'; ?>    
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Prénom</label>
                <div class="col-sm-4">
                    <input name="mprenom" type="text" id="mprenom" value="<?php echo trim($rows3['u_prenom']); ?>" class="form-control" required>
                </div>
                
                <label class="col-sm-2 control-label">Statut</label>
                <div class="col-sm-4">
                    <select name="mstatut" id="mstatut" class="form-control">
                        <option value="<?php echo $rows3['statut']; ?>" selected><?php echo $rows3['statut']; ?></option>
                        <option>Operationnel</option>
                        <option>Fermer</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Email</label>
                <div class="col-sm-4">
                    <input name="memail" type="email" id="memail" value="<?php echo trim($rows3['u_email']); ?>" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Titre</label>
                <div class="col-sm-4">
                    <input name="mtitre" type="text" id="mtitre" value="<?php echo trim($rows3['titre']); ?>" class="form-control">
                </div>
                
                <label class="col-sm-2 control-label">Agence</label>
                <div class="col-sm-4">
                    <select name="agence" id="agence" class="form-control">
                        <option value="<?php echo $rows3['agence']; ?>" selected><?php echo $rows3['agence']; ?></option>
                        <?php
                        $sql2 = "SELECT a_nom FROM $tbl_agence ORDER BY a_nom ASC";
                        $result2 = mysqli_query($linki, $sql2);
                        while ($row2 = mysqli_fetch_assoc($result2)) {
                            echo '<option value="'.trim($row2['a_nom']).'">'.trim($row2['a_nom']).'</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">Mobile</label>
                <div class="col-sm-4">
                    <input name="mmobile" type="text" id="mmobile" value="<?php echo trim($rows3['mobile']); ?>" class="form-control">
                </div>
            </div>

            <!-- Champs cachés -->
            <input type="hidden" name="idp" value="<?php echo $rows3['id_u']; ?>">
            <input type="hidden" name="id_nom" value="<?php echo $rows3['id_nom']; ?>">

            <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                    <button type="submit" class="btn btn-primary">Valider les modifications</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include_once('pied.php'); ?>
</body>
</html>