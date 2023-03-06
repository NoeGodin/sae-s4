<?php

require("../Modele/connectSQL.php");

require("../Modele/getResultat.php");
$counter = 1;
$colonneResultat = "";
foreach ($result as $row) {
      $colonneResultat = $colonneResultat .'<div class="Colresultat">'
               . '<p>' . '<span style=color:red;text-decoration:underline>' . $counter . '</span>' .'</p>'
               . '<p>' . ' ' . $row['alim_nom_fr'] . '</p>' 
               . '<p>' . ' ' . $row['Count(*)'] . '</p>'
          . '</div>';
     $counter++;
}

require("../Vue/TPL/Sondage_Resultats.tpl");

?>