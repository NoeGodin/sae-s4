<?php 

require("connectSQL.php");

function ConstructionRequeteSQL($champs)
{
    $valeurs = array();
    for ($i = 0; $i < count($champs); $i++) {
        $var = htmlspecialchars($_POST[$champs[$i]]);
        $valeurs[$i] = $var;
    }

    $VALUES = '"' . $valeurs[0] . '"';
    for ($i = 1; $i < count($valeurs); $i++) {
        $VALUES = $VALUES . ',"' . $valeurs[$i] . '"';
    }

    return "INSERT into resultats (Nom, Prenom, Naissance, Adresse, CodePostal, Ville, Tel, Aliment1, Aliment2, Aliment3, Aliment4, Aliment5, Aliment6, Aliment7, Aliment8, Aliment9, Aliment10) VALUES (" . $VALUES . ")";
}

function ajoutDansBD($champs, $connexion) {
    $requete = ConstructionRequeteSQL($champs);
    $resultat = $connexion->prepare($requete);
    $bool = $resultat->execute();
}

?>