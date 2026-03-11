<table width="100%" border="0">
 <tr>
   <td width="19%">
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">Activité par date</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_date.php" method="post" name="form3" id="form3">
           <?php
           $myCalendar = new tc_calendar("date", true, false);
           $myCalendar->setIcon("calendar/images/iconCalendar.gif");
           $myCalendar->setPath("calendar/");
           $myCalendar->setYearInterval($annee1, $annee2 + 1);
           $myCalendar->dateAllow($date1,$date2 + 1);
           $myCalendar->setDateFormat('j F Y');
           $myCalendar->setAlignment('left', 'bottom');
           $myCalendar->writeScript();
           ?>
           <input type="submit" name="valider3" id="valider3" value="Valider" />
         </form>
       </div>
     </div>
   </td>
   
   <td width="26%">
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">Activité par mois</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_mois.php" method="post" name="form1" id="form1">
           Mois : 
           <select name="mois" size="1" id="mois">
             <?php
             $mois = array(
               1=>'Janvier', 2=>'Février', 3=>'Mars', 4=>'Avril',
               5=>'Mai', 6=>'Juin', 7=>'Juillet', 8=>'Août',
               9=>'Septembre', 10=>'Octobre', 11=>'Novembre', 12=>'Décembre'
             );
             foreach($mois as $num => $nom) {
               echo "<option value=\"$num\">$nom</option>";
             }
             ?>
           </select>
           
           <select name="annee" size="1" id="annee">
             <?php
             $sql81 = "SELECT DISTINCT annee FROM annee ORDER BY annee ASC";
             $result81 = mysqli_query($linki,$sql81);
             if($result81) {
               while ($row81 = mysqli_fetch_assoc($result81)) {
                 echo '<option value="'.htmlspecialchars($row81['annee']).'">'.htmlspecialchars($row81['annee']).'</option>';
               }
             }
             ?>
           </select>
           <input type="submit" name="valider4" value="Valider" />
         </form>
       </div>
     </div>
   </td>

   <td width="22%">
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">Activité par secteur sans Gaz</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_datesecteur.php" method="post" name="form6" id="form6">
           <?php
           $myCalendar = new tc_calendar("dated", true, false);
           $myCalendar->setIcon("calendar/images/iconCalendar.gif"); 
           $myCalendar->setPath("calendar/");
           $myCalendar->setYearInterval($annee1, $annee2 + 1);
           $myCalendar->dateAllow($date1,$date2 + 1);
           $myCalendar->setDateFormat('j F Y');
           $myCalendar->setAlignment('left', 'bottom');
           $myCalendar->writeScript();
           ?>
           <input type="submit" name="valider6" value="Valider" />
         </form>
       </div>
     </div>
   </td>

   <td width="29%">
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">Activité par Date & Agent</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_agent.php" method="post" name="form2" id="form2">
           <?php
           $myCalendar = new tc_calendar("datec", true, false);
           $myCalendar->setIcon("calendar/images/iconCalendar.gif");
           $myCalendar->setPath("calendar/");
           $myCalendar->setYearInterval($annee1, $annee2 + 1); 
           $myCalendar->dateAllow($date1,$date2 + 1);
           $myCalendar->setDateFormat('j F Y');
           $myCalendar->setAlignment('left', 'bottom');
           $myCalendar->writeScript();
           ?>

           <select name="agent" id="agent">
             <?php
             $sql8 = "SELECT DISTINCT id_nom FROM $tbl_paiement ORDER BY id_nom ASC";
             $result8 = mysqli_query($linki,$sql8);
             if($result8) {
               while ($row8 = mysqli_fetch_assoc($result8)) {
                 echo '<option value="'.htmlspecialchars($row8['id_nom']).'">'.htmlspecialchars($row8['id_nom']).'</option>';
               }
             }
             ?>
           </select>
           <input type="submit" name="valider5" value="Valider" />
         </form>
       </div>
     </div>
   </td>
 </tr>

 <!-- Deuxième ligne -->
 <tr>
   <td>
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">Activité par date & agent</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_dateagent.php" method="post" name="form4" id="form4">
           <?php
           $myCalendar = new tc_calendar("dateA", true, false);
           $myCalendar->setIcon("calendar/images/iconCalendar.gif");
           $myCalendar->setPath("calendar/");
           $myCalendar->setYearInterval($annee1, $annee2 + 1);
           $myCalendar->dateAllow($date1,$date2 + 1);
           $myCalendar->setDateFormat('j F Y');
           $myCalendar->setAlignment('left', 'bottom');
           $myCalendar->writeScript();
           ?>
           <input type="submit" name="valider" value="Valider" />
         </form>
       </div>
     </div>
   </td>

   <td>
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">Recouvrement ORTC</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_mois_ortc.php" method="post" name="form8" id="form8">
           Mois : 
           <select name="mois" size="1" id="mois">
             <?php
             foreach($mois as $num => $nom) {
               echo "<option value=\"$num\">$nom</option>";
             }
             ?>
           </select>
           
           <select name="annee" size="1" id="annee">
             <?php
             $sql81 = "SELECT DISTINCT annee FROM annee ORDER BY annee ASC";
             $result81 = mysqli_query($linki,$sql81);
             if($result81) {
               while ($row81 = mysqli_fetch_assoc($result81)) {
                 echo '<option value="'.htmlspecialchars($row81['annee']).'">'.htmlspecialchars($row81['annee']).'</option>';
               }
             }
             ?>
           </select>
           <input type="submit" name="valider8" value="Valider" />
         </form>
       </div>
     </div>
   </td>

   <td>
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">Détail par Date</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_dateautre.php" method="post" name="form7" id="form7">
           <?php
           $myCalendar = new tc_calendar("datef", true, false);
           $myCalendar->setIcon("calendar/images/iconCalendar.gif");
           $myCalendar->setPath("calendar/");
           $myCalendar->setYearInterval($annee1, $annee2 + 1);
           $myCalendar->dateAllow($date1,$date2 + 1);
           $myCalendar->setDateFormat('j F Y');
           $myCalendar->setAlignment('left', 'bottom');
           $myCalendar->writeScript();
           ?>
           <input type="submit" name="valider7" value="Valider" />
         </form>
       </div>
     </div>
   </td>

   <td>
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">Liste des ventes par date & agent</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_listedateagent.php" method="post" name="form5" id="form5">
           <?php
           $myCalendar = new tc_calendar("dateB", true, false);
           $myCalendar->setIcon("calendar/images/iconCalendar.gif");
           $myCalendar->setPath("calendar/");
           $myCalendar->setYearInterval($annee1, $annee2 + 1);
           $myCalendar->dateAllow($date1,$date2 + 1);
           $myCalendar->setDateFormat('j F Y');
           $myCalendar->setAlignment('left', 'bottom');
           $myCalendar->writeScript();
           ?>
           
           <select name="agentv" id="agentv">
             <?php
             $sql8 = "SELECT DISTINCT id_nom FROM $tbl_paiement ORDER BY id_nom ASC";
             $result8 = mysqli_query($linki,$sql8);
             if($result8) {
               while ($row8 = mysqli_fetch_assoc($result8)) {
                 echo '<option value="'.htmlspecialchars($row8['id_nom']).'">'.htmlspecialchars($row8['id_nom']).'</option>';
               }
             }
             ?>
           </select>
           <input type="submit" name="valider2" value="Valider" />
         </form>
       </div>
     </div>
   </td>
 </tr>

 <!-- Troisième ligne -->
 <tr>
   <td>
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">ORTC / TAX- ANNEE</h3>
       </div>
       <div class="panel-body">
         <form action="rapport_annee_ortc_tax.php" method="post" name="form10" id="form10">
           <select name="annee" size="1" id="annee">
             <?php
             $sql81 = "SELECT DISTINCT annee FROM annee ORDER BY annee ASC";
             $result81 = mysqli_query($linki,$sql81);
             if($result81) {
               while ($row81 = mysqli_fetch_assoc($result81)) {
                 echo '<option value="'.htmlspecialchars($row81['annee']).'">'.htmlspecialchars($row81['annee']).'</option>';
               }
             }
             ?>
           </select>
           <input type="submit" name="valider10" value="Valider" />
         </form>
       </div>
     </div>
   </td>

   <td>
     <div class="panel panel-primary">
       <div class="panel-heading">
         <h3 class="panel-title">ORTC / TAX - MOIS</h3>  
       </div>
       <div class="panel-body">
         <form action="rapport_mois_ortc_tax.php" method="post" name="form9" id="form9">
           Mois : 
           <select name="mois" size="1" id="mois">
             <?php
             foreach($mois as $num => $nom) {
               echo "<option value=\"$num\">$nom</option>";
             }
             ?>  
           </select>
           
           <select name="annee" size="1" id="annee">
             <?php
             $sql81 = "SELECT DISTINCT annee FROM annee ORDER BY annee ASC";
             $result81 = mysqli_query($linki,$sql81);
             if($result81) {
               while ($row81 = mysqli_fetch_assoc($result81)) {
                 echo '<option value="'.htmlspecialchars($row81['annee']).'">'.htmlspecialchars($row81['annee']).'</option>';
               }
             }
             ?>
           </select>
           <input type="submit" name="valider9" value="Valider" />
         </form>
       </div>
     </div>
   </td>
 </tr>
</table>

<!-- Archives -->
<div class="panel panel-warning">
 <div class="panel-heading">
   <h3 class="panel-title">ARCHIVES DES RAPPORTS</h3>
 </div>
 <div class="panel-body">
   <a href="z_rapport.php" class="btn btn-sm btn-warning">LES ARCHIVES</a>
 </div>
</div>