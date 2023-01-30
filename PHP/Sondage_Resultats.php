<?php
require "connectSQL.php";
?>
<!DOCTYPE HTML>
<html lang="fr">

<head>
     <title>Page pour consulter les résultats du sondage</title>
     <meta charset="UTF-8" />
     <meta name="author" content="RNA" />
     <meta name="viewport" content="width=device-width, height=device-height" />
     <meta name="description"
          content="Page permettant aux visiteurs de consulter le sondage recueillant les aliments favoris des répondants">
     <!-- Notre CSS -->
     <link rel="stylesheet" type="text/css" href="../CSS/commun.css" />
     <!-- Notre JavaScript -->
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
     <script defer src="../js/Background.js"></script>
</head>
<header>
     <div id="Bandeau_Superieur">
          <p>Résultats du sondage</p>
     </div>

     <div id="Navbar">
          <ul>
               <li><a href="../PHP/Sondage_Accueil.php" title="Page d'accueil">Revenir à la page d'accueil</a></li>
               <li><a href="Sondage_Participer.html" title="Page pour participer au sondage">Participer au sondage</a>
               </li>
          </ul>
     </div>
</header>
<div id="Contenu_Page">
     <div id="Desc_Page">
          <?php
          $sql = "SELECT * FROM resultats";
          $stmt = $connexion->prepare($sql);
          $stmt->execute();

          // Afficher les données
          $result = $stmt->fetchAll();
          foreach ($result as $row) {
               echo '<p>' . $row['Nom'] . ' ' . $row['Prénom'] . ' ' . $row['Adresse'] . '</p>';
          }

          ?>
     </div>
</div>

<body>
</body>

</html>