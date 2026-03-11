<?php
require 'session.php';
require_once('calendar/classes/tc_calendar.php');
require 'fc-affichage.php';
require 'fonction.php';
require 'configuration.php';
?>
<?php
if(($_SESSION['u_niveau'] != 2)) {
    header("location:index.php?error=false");
    exit;
}
?>
<html>
<head>
    <title><?php include("titre.php"); ?></title>
    <meta name="viewport" content="width=device-width, minimum-scale=0.25"/>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="calendar/calendar.css" rel="stylesheet" type="text/css" />
    
    <style type="text/css">
        body {
            position: relative;
            min-height: 100vh;
        }
        .main-content {
            padding-bottom: 60px; /* Hauteur du footer */
        }
        .centrevaleur {
            text-align: center;
        }
        .container-fluid {
            padding: 15px;
        }
        .table-responsive {
            margin-bottom: 2rem;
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
        .form-select, .form-control, .btn {
            position: relative;
            z-index: 10;
        }
        .card {
            position: relative;
            z-index: 5;
            margin-bottom: 20px;
        }
        .search-container {
            margin-bottom: 20px;
        }
        #dataTable {
            background-color: white;
        }
    </style>

    <script language="JavaScript" src="js/validator.js" type="text/javascript" xml:space="preserve"></script>
    <script type="text/javascript">
        function AjaxFunction() {
            var httpxml;
            try {
                httpxml = new XMLHttpRequest();
            } catch (e) {
                try {
                    httpxml = new ActiveXObject("Msxml2.XMLHTTP");
                } catch (e) {
                    try {
                        httpxml = new ActiveXObject("Microsoft.XMLHTTP");
                    } catch (e) {
                        alert("Votre navigateur ne supporte pas AJAX!");
                        return false;
                    }
                }
            }

            function stateck() {
                if(httpxml.readyState == 4) {
                    var myarray = JSON.parse(httpxml.responseText);
                    var selectQuartier = document.testform.quartier;
                    selectQuartier.innerHTML = '';
                    
                    var defaultOption = document.createElement("OPTION");
                    defaultOption.text = "Sélectionnez un quartier";
                    defaultOption.value = "";
                    selectQuartier.add(defaultOption);
                    
                    myarray.data.forEach(function(item) {
                        var option = document.createElement("OPTION");
                        option.text = item.quartier;
                        option.value = item.id_quartier;
                        selectQuartier.add(option);
                    });
                }
            }

            var url = "fonction_dvq.php";
            var refville = document.getElementById('s1').value;
            url = url + "?refville=" + refville + "&sid=" + Math.random();
            httpxml.onreadystatechange = stateck;
            httpxml.open("GET", url, true);
            httpxml.send(null);
        }

        function filterTable() {
            var input = document.getElementById("searchInput");
            var filter = input.value.toUpperCase();
            var table = document.getElementById("dataTable");
            var tr = table.getElementsByTagName("tr");

            for (var i = 1; i < tr.length; i++) {
                var td = tr[i].getElementsByTagName("td");
                var found = false;
                for (var j = 0; j < td.length; j++) {
                    if (td[j]) {
                        var txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                tr[i].style.display = found ? "" : "none";
            }
        }
    </script>
</head>

<body>
<div class="main-content">
    <?php Require("bienvenue.php"); ?>

    <div class="container-fluid py-4">
        <?php if(isset($_SESSION['message'])) { ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php } ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Impression par Ville et Quartier</h5>
                    </div>
                    <div class="card-body">
                        <form action="impression_fact.php" method="post" name="testform" id="testform" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Ville</label>
                                <select name="refville" id="s1" class="form-select" onchange="AjaxFunction();">
                                    <option value="">Choisissez une ville</option>
                                    <?php
                                    $sql = "SELECT * FROM ville"; 
                                    $result = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));
                                    while($row = mysqli_fetch_array($result)) {
                                        echo "<option value='".htmlspecialchars($row['refville'])."'>".htmlspecialchars($row['ville'])."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Quartier</label>
                                <select name="quartier" id="s2" class="form-select"></select>
                            </div>
                            
                            <div class="col-md-4">
                                <button type="submit" name="Submit4" class="btn btn-primary w-100">
                                    <i class="fas fa-print"></i> Imprimer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Recherche</h5>
                    </div>
                    <div class="card-body">
                        <form name="form1" method="post" action="imp_chercher.php" class="row g-3">
                            <div class="col-md-8">
                                <input name="mr1" type="text" id="mr1" class="form-control" 
                                       placeholder="ID, Ville, Quartier, Nom...">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" name="Cherchez" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i> Chercher
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php
        $sql = "SELECT count(*) FROM $tbl_fact WHERE fannee='$anneec' and nserie='$nserie' and st='E'";  
        $resultat = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));  
        $nb_total = mysqli_fetch_array($resultat);

        if (($nb_total = $nb_total[0]) == 0) {  
            echo '<div class="alert alert-info">Aucune réponse trouvée</div>';  
        }  
        else { 
            if (!isset($_GET['debut'])) $_GET['debut'] = 0; 
            
            $nb_affichage_par_page = 50; 
            
            $sql = "SELECT MAX(f.bstatut) as bstatut, c.quartier, MAX(c.ville) as ville, 
                    MAX(f.impression) as impression, COUNT(*) AS nbch 
                    FROM $tbl_contact c, $tbl_fact f 
                    WHERE c.id=f.id 
                    AND fannee='$anneec' 
                    AND f.nserie='$nserie' 
                    AND st='E' 
                    AND c.statut='6' 
                    GROUP BY c.quartier 
                    LIMIT ".$_GET['debut'].",".$nb_affichage_par_page;

            $req = mysqli_query($linki, $sql) or die('Erreur SQL !<br />'.$sql.'<br />'.mysqli_error($linki));
        ?>

        <div class="search-container">
            <input type="text" id="searchInput" class="form-control" 
                   onkeyup="filterTable()" placeholder="Filtrer les résultats...">
        </div>

        <div class="table-responsive">
            <table id="dataTable" class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center">Ville</th>
                        <th class="text-center">Quartier</th>
                        <th class="text-center">Suivi des impressions (MT & AUTRES)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($data = mysqli_fetch_array($req)) { ?>
                        <tr class="<?php echo $data['bstatut'] == 'imprimé' ? 'table-warning' : ''; ?>">
                            <td class="text-center"><?php echo htmlspecialchars($data['ville']); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($data['quartier']); ?></td>
                            <td class="text-center">
                                <span class="badge bg-info"><?php echo htmlspecialchars($data['impression']); ?></span>
                                <span class="badge bg-secondary">(<?php echo $data['nbch']; ?>)</span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="pagination-container">
            <?php
            mysqli_free_result($req); 
            echo '<div class="gras">'.barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 10).'</div>';
            }  
            mysqli_free_result($resultat);  
            ?>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="container-fluid mt-5">
    <div class="row">
        <div class="col-12 text-center">
            <?php include_once('pied.php'); ?>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="calendar/calendar.js"></script>

</body>
</html>