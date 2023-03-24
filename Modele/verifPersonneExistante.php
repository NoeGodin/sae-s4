<?php 

require("connectSQL.php");

$requete = "SELECT * from resultats WHERE Nom='" . $champs[0] . "' and Prenom='" . $champs[1] . "' and Naissance='" . $champs[2] . "';";
$resultat = $connexion->prepare($requete);
$resultat->execute();
$nbLignes = $resultat->fetchColumn(); 

?>