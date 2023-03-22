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
        if (!champValide($valeur)) {
            return false;
        }
    }
    return true;
}


require(__DIR__ . '/../Vue/TPL/Sondage_Participer.tpl');

?>