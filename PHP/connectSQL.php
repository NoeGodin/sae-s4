<?php 

	//informations de connexion à la base SQL
    $bd_serveur = "localhost";
    $bd_nom = "sondage";
    $bd_user = "root";
    $bd_mdp = "root";


	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}

    try {
        $connexion = new PDO("mysql:host=$bd_serveur;dbname=$bd_nom",$bd_user,$bd_mdp, array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'));
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Connected successfully"; 
    } catch(PDOException $e) {
        echo "Connection failed : " . $e->getMessage();
    }

?>