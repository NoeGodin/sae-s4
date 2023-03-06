<?php

$sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
$rows = $connexion->query($sql);

?>