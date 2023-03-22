<?php

require(__DIR__ . '/../Modele/connectSQL.php');

require(__DIR__ . '/../Modele/getResultat.php');
function getHTMLResultats($result)
{
     $counter = 1;
     $colonneResultat = "";
     foreach ($result as $row) {
          $colonneResultat = $colonneResultat . '<div class="Colresultat">'
               . '<p>' . '<span style=color:red;text-decoration:underline>' . $counter . '</span>' . '</p>'
               . '<p>' . ' ' . $row['alim_nom_fr'] . '</p>'
               . '<p>' . ' ' . $row['Count(*)'] . '</p>'
               . '</div>';
          $counter++;
     }
     return $colonneResultat;
}
$colonneResultat = getHTMLResultats($result);
require(__DIR__ . '/../Vue/TPL/Sondage_Resultats.tpl');

?>