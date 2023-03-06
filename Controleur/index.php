<?php

$controle = isset($_GET['controle']) ? $_GET['controle'] : "Accueil";

require("Sondage_" . $controle . ".php");

?>