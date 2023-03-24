<?php

require('fonctions.php');
require(__DIR__ . '/../Modele/connectSQL.php');

$champs = array("sNom", "sPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
"sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

//Recupération de la liste d'Aliments
$aliments = "";
require(__DIR__ . '/../Modele/getAliments.php');
foreach ($rows as $row) {
    $aliments = $aliments . "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
}

$message = "Formulaire invalide !\n";

//Si le formulaire a été envoyé
if(count($_POST) != 0) {
    checkForm($champs);
}


function checkForm($champs) {
    global $message;
    if (tousChampsValides($champs)) {
        require("../Modele/ajouterSondageDansBD.php");
        ajoutDansBD($champs, $connexion);
        echo " <div id='message'>Votre participation a été prise en compte !</div>";
    }
    else {
        echo "<div id='message'>".$message."</div>";
    }
}

function champValide($champ) {
    global $message;
    if (isset($_POST[$champ]) and $_POST[$champ] != "") {
        return true;
    }
    $message.="\n - Vous avez le champ ".substr($champ,1)." vide !";
    return false;
}

function tousChampsValides($champs) {
    global $message;
    foreach ($champs as $valeur) {
        if (!champValide($valeur) || !verifChamps($champs)) {
            return false;
        }
    }
    return true;
}

function verifChamps($champs) {
    global $message;
    for ($i = 0;$i<count($champs);$i++) {
        $champs[$i]=$_POST[$champs[$i]];
    }
    return verifAliments(array_slice($champs, 7)) && verifTypes(array_slice($champs, 0, 7)) && verifPersonne(array_slice($champs, 0, 3));
}

function verifAliments($aliments) {
    global $message;
    if (count($aliments) === count(array_flip($aliments))) {
        return true;
    }
    $message.="\n - Vous avez choisi plusieurs fois le même aliment !";
    return false;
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
    global $message;
    require(__DIR__ . '/../Modele/verifPersonneExistante.php');
    if ($nbLignes==0) {
        return true;
    }
    $message.="\n - Vous avez déjà participé à ce sondage !";
    return false;
}

require(__DIR__ . '/../Vue/TPL/Sondage_Participer.tpl');

?>