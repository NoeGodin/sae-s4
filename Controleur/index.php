<?php

$controle = isset($_GET['controle']) ? $_GET['controle'] : "Sondage_Accueil";

require($controle . ".php");

?>