<?php

require('fonctions.php');
require(__DIR__ . '/../Modele/connectSQL.php');

$champs = array("SNom", "SPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
"sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

//Recupération de la liste d'Aliments
$aliments = "";
require(__DIR__ . '/../Modele/getAliments.php');
foreach ($rows as $row) {
    $aliments = $aliments . "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
}

//Si le formulaire a été envoyé
if(count($_POST) != 0) {
    checkForm($champs);
}


function checkForm($champs) {
    if (tousChampsValides($champs)) {
        require("../Modele/ajouterSondageDansBD.php");
        ajoutDansBD($champs, $connexion);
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
        if (!champValide($valeur) || !verifChamps($champs)) {
            return false;
        }
    }
    return true;
}

function verifChamps($champs) {
    for ($i = 0;$i<count($champs);$i++) {
        $champs[$i]=$_POST[$champs[$i]];
    }
    return verifAliments(array_slice($champs, 7)) && verifTypes(array_slice($champs, 0, 7)) && verifPersonne(array_slice($champs, 0, 3));
}

function verifAliments($aliments) {
    return true;
    return count($aliments) === count(array_flip($aliments));
}

function verifTypes($champs) {
    return true;
    for ($i=0;$i<count($champs);$i++) {
        if (preg_match('~\d~', $champs[$i])) {
            return false;
        }
    }
    
    return false;
}

function verifPersonne($champs) {
    require("../Modele/verifPersonneExistante.php");
    return $nbLignes==0;
}

require(__DIR__ . '/../Vue/TPL/Sondage_Participer.tpl');

?>