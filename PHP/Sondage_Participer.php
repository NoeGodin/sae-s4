<?php

require('fonctions.php');
$message ="";
$url = "../PHP/Sondage_Accueil.php";

$champs = array("SNomUtilisateur", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
"sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

require("../HTML/Sondage_Participer.tpl");

if (tousChampsValides($champs)) {
    $message = "nom et mdp set";
    //redirect($url);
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
    echo "tousChampsValides true";
    return true;
}
    
?>