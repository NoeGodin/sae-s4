<?php

require('fonctions.php');

require("../TPL/Sondage_Participer.tpl");

$url = "Sondage_Accueil.php";

$champs = array("SNom", "SPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
"sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

require("connectSQL.php");

function checkForm($champs) {
    if (tousChampsValides($champs)) {
        ajouterSondageDansBD($champs);
        echo " <div id='message'>Votre participation a été prise en compte !</div>";
    }
    else {
        echo "<div id='message'>Champs invalides</div>";
    }
}

function champValide($champ) {
    return (isset($_POST[$champ]) and $_POST[$champ] != "");
}

function tousChampsValides($champs) {
    foreach ($champs as $valeur) {
        if (!champValide($valeur)) {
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
        $valeurs[$i] = $var;
    }

    $VALUES = '"' . $valeurs[0] .'"';
    for ($i = 1; $i < count($valeurs); $i++){
        $VALUES = $VALUES . ',"' . $valeurs[$i] . '"' ;   
    }

    $requete = "INSERT into resultats (Nom, Prenom, Naissance, Adresse, CodePostal, Ville, Tel, Aliment1, Aliment2, Aliment3, Aliment4, Aliment5, Aliment6, Aliment7, Aliment8, Aliment9, Aliment10) 
    VALUES (" . $VALUES . ")";
    
    $resultat = $connexion->prepare($requete);
    $bool = $resultat->execute();
}

?>