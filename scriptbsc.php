<?php
$fichier="cle.crt";
$valbsc = "";
if($fp=fopen("$fichier","r")) {
    while($ligne=fgets($fp,7000)) {
        $valbsc=substr($ligne,32,32);
    }
    fclose($fp);
}
?>