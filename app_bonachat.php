<?php
require 'session.php';
require 'fonction.php';
require 'fc-affichage.php';
require_once('calendar/classes/tc_calendar.php');

if($_SESSION['u_niveau'] != 40) {
    header("location:index.php?error=false");
    exit;
}
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php include 'titre.php' ?></title>
<script language="javascript" src="calendar/calendar.js"></script>
<script language="JavaScript" src="js/validator.js" type="text/javascript" xml:space="preserve"></script>
<link href="calendar/calendar.css" rel="stylesheet" type="text/css" />
<script type="text/javascript">
function AjaxFunction()
{
var httpxml;
try
  {
  httpxml=new XMLHttpRequest();
  }
catch (e)
  {
  try
    {
    httpxml=new ActiveXObject("Msxml2.XMLHTTP");
    }
  catch (e)
    {
    try
      {
      httpxml=new ActiveXObject("Microsoft.XMLHTTP");
      }
    catch (e)
      {
      alert("Your browser does not support AJAX!");
      return false;
      }
    }
  }
function stateck() 
    {
    if(httpxml.readyState==4)
      {
        var myarray = JSON.parse(httpxml.responseText);
        // On utilise maintenant s2 au lieu de subcat
        for(j=document.testform.s2.options.length-1;j>=0;j--)
        {
            document.testform.s2.remove(j);
        }

        for (i=0;i<myarray.data.length;i++)
        {
            var optn = document.createElement("OPTION");
            optn.text = myarray.data[i].service;
            optn.value = myarray.data[i].idser;
            document.testform.s2.options.add(optn);
        } 
      }
    }
    var url="rh_fonction_direction.php";
    var idrh=document.getElementById('s1').value;
    url=url+"?idrh="+idrh;
    url=url+"&sid="+Math.random();
    httpxml.onreadystatechange=stateck;
    httpxml.open("GET",url,true);
    httpxml.send(null);
  }
</script>
</head>
<?php
require 'bienvenue.php';
$sqldate = "SELECT * FROM $tbl_app_caisse";
$resultldate = mysqli_query($linki, $sqldate);
$datecaisse = mysqli_fetch_array($resultldate);
?>
<body>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title">Ordre de service (Bon d'Achat)</h3>
    </div>
    <div class="panel-body">
        <form action="app_bonachat_save.php" method="post" name="testform" id="form1">
            <table width="100%" border="0" cellpadding="3" cellspacing="1" bgcolor="#FFFFFF">
                <tr>
                    <td width="11%">&nbsp;</td>
                    <td width="1%">&nbsp;</td>
                    <td width="35%">&nbsp;</td>
                    <td width="1%">&nbsp;</td>
                    <td width="12%">&nbsp;</td>
                    <td width="40%">
                        <input name="id_nom" type="hidden" id="id_nom" value="<?php echo isset($id_nom) ? $id_nom : ''; ?>" />
                    </td>
                </tr>
                <tr>
                    <td><strong><font size="2">Date</font></strong></td>
                    <td>&nbsp;</td>
                    <td>
                        <?php
                        $myCalendar = new tc_calendar("date_dem", true);
                        $myCalendar->setIcon("calendar/images/iconCalendar.gif");
                        $myCalendar->setDate(date('d'), date('m'), date('Y'));
                        $myCalendar->setPath("calendar/");
                        $myCalendar->setYearInterval(2012, 2030);
                        $myCalendar->dateAllow('2012-01-01', '2030-12-31');
                        $myCalendar->writeScript();
                        ?>
                    </td>
                    <td>&nbsp;</td>
                    <td><strong><font size="2">Direction</font></strong></td>
                    <td>
                        <select name="direction" id='s1' onchange="AjaxFunction();">
                            <option value=''>Choisissez une direction</option>
                            <?php
                            $sql = "SELECT * FROM $tb_rhdirection";
                            $result = mysqli_query($linki, $sql);
                            while($row = mysqli_fetch_assoc($result)){
                                echo "<option value='".$row['idrh']."'>".$row['direction']."</option>";
                            }
                            mysqli_free_result($result);
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><strong><font size="2">Nom du demandeur</font></strong></td>
                    <td>&nbsp;</td>
                    <td>
                        <input name="nomprenom" type="text" id="nomprenom" size="40" />
                    </td>
                    <td>&nbsp;</td>
                    <td><strong><font size="2">Service</font></strong></td>
                    <td>
                        <select name="s2" id="s2">
                            <option value="">Sélectionnez d'abord une direction</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><strong><font size="2">Fournisseur</font></strong></td>
                    <td>&nbsp;</td>
                    <td>
                        <select name="fournisseur" id="fournisseur">
                            <?php
                            $sqlS = "SELECT * FROM $tb_comptf ORDER BY Societef ASC";
                            $resultS = mysqli_query($linki, $sqlS);
                            while ($rowS = mysqli_fetch_assoc($resultS)) {
                                echo '<option>'.htmlspecialchars($rowS['Societef']).'</option>';
                            }
                            mysqli_free_result($resultS);
                            ?>
                        </select>
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>
                        <input type="submit" name="Submit" value="Enregistrer" class="btn btn-sm btn-primary"/>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<!-- Le reste du code reste identique -->
<?php
$sql = "SELECT count(*) as total FROM $tbl_appbonachat WHERE statut='Traitement'";
$resultat = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));
$row = mysqli_fetch_assoc($resultat);
$nb_total = $row['total'];

if ($nb_total == 0) {
    echo 'Aucune reponse trouvee';
} else {
    if (!isset($_GET['debut'])) $_GET['debut'] = 0;
    $nb_affichage_par_page = 10;

    $sql = "SELECT * FROM $tbl_appbonachat WHERE statut='Traitement' ORDER BY id_dem DESC LIMIT ".$nb_affichage_par_page." OFFSET ".$_GET['debut'];
    $req = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));
?>
    <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" bgcolor="#CCCCCC">
        <tr bgcolor="#FFFFFF">
            <td width="64" align="center" bgcolor="#3071AA"><font color="#FFFFFF" size="4"><strong>N°</strong></font></td>
            <td width="266" align="center" bgcolor="#3071AA"><font color="#FFFFFF">Date</font></td>
            <td width="313" align="center" bgcolor="#3071AA"><font color="#FFFFFF">Fournisseur</font></td>
            <td width="192" align="center" bgcolor="#3071AA"><font color="#FFFFFF">Direction</font></td>
            <td width="162" align="center" bgcolor="#3071AA"><font color="#FFFFFF">Service</font></td>
            <td width="163" align="center" bgcolor="#3071AA">&nbsp;</td>
            <td width="163" align="center" bgcolor="#3071AA">&nbsp;</td>
        </tr>
        <?php while($data = mysqli_fetch_array($req)) { ?>
        <tr>
            <td align="center" bgcolor="#FFFFFF"><div align="left"><?php echo htmlspecialchars($data['id_dem']); ?></div></td>
            <td align="center" bgcolor="#FFFFFF"><div align="left"><em><?php echo htmlspecialchars($data['date_dem']); ?></em></div></td>
            <td align="center" bgcolor="#FFFFFF"><div align="left"><em><?php echo htmlspecialchars($data['fournisseur']); ?></em></div></td>
            <td align="center" bgcolor="#FFFFFF"><div align="left"><em><?php echo htmlspecialchars($data['direction']); ?></em></div></td>
            <td style="background-color:#FFF;"><div align="left"><em><?php echo htmlspecialchars($data['service']); ?></em></div></td>
            <td style="background-color:#FFF;">
                <a href="app_bonachat_produit.php?id=<?php echo md5(microtime()).$data['id_dem']; ?>" 
                   class="btn btn-xs btn-success">Ajouter des produits</a>
            </td>
            <td style="background-color:#FFF;">
                <a href="app_bonachat_archive.php?ID=<?php echo md5(microtime()).$data['id_dem']; ?>" 
                   onClick="return confirm('Etes-vous sûr de vouloir Archiver')" 
                   class="btn btn-xs btn-danger">Archiver</a>
            </td>
        </tr>
        <?php
        }
        mysqli_free_result($req);
        echo '<span class="gras">'.barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 10).'</span>';
    }
    mysqli_free_result($resultat);
    mysqli_free_result($resultldate);
    ?>
    </table>

    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td><div align="center"></div></td>
        </tr>
        <tr>
            <td height="21">&nbsp;</td>
        </tr>
        <tr>
            <td height="21"><?php include_once('pied.php'); ?></td>
        </tr>
    </table>
</body>
</html>
<script language="JavaScript" type="text/javascript" xml:space="preserve">
var frmvalidator = new Validator("form1");
frmvalidator.EnableOnPageErrorDisplaySingleBox();
frmvalidator.EnableMsgsTogether();
frmvalidator.addValidation("nomprenom","req","nomprenom");
frmvalidator.addValidation("direction","req","direction");
</script>