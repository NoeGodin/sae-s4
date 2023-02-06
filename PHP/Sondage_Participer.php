<?php

require('fonctions.php');
require("../TPL/Sondage_Participer.tpl");

$message ="";
$url = "Sondage_Accueil.php";

$champs = array("SNomUtilisateur", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
"sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

require("connectSQL.php");

if (tousChampsValides($champs)) {
    $message = "nom et mdp set";
    echo "tousChampsValides true";
    //redirect($url);
    ajouterSondageDansBD($champs);
}
else {
    echo "au revoir";
}

function champValide($champ) {
    return (isset($_POST[$champ]) and $_POST[$champ] != "");
}

function tousChampsValides($champs) {
    foreach ($champs as $valeur) {
        if (!champValide($valeur)) {
            echo "tousChampsValides false";
            return false;
        }
    }
    return true;
}

function ajouterSondageDansBD($champs) {
    require("connectSQL.php");
    $valeurs = array();
    for ($i = 0; $i < count($champs); $i++) {
        $var = htmlspecialchars($_POST[$champs[$i]]);
        // var_dump($var);
        $valeurs[$i] = $var;
        // var_dump($valeurs);
    }

    $VALUES = '"' . $valeurs[0] .'"';
    for ($i = 1; $i < count($valeurs); $i++){
        $VALUES = $VALUES . ',"' . $valeurs[$i] . '"' ;   
    }

    $requete = "INSERT into sondage (Administre, Nom, Prenom, Naissance, Adresse, Code Postal, Ville, Tel, Aliment1, Aliment2, Aliment3, Aliment4, Aliment5, Aliment6, Aliment7, Aliment8, Aliment9, Aliment10) 
    VALUES (" . $VALUES . ")";
    echo $requete;
    $resultat = $connexion->query($requete);
    var_dump($resultat);
}

?>