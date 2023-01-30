<?php 
require "connectSQL.php";
?>
<!DOCTYPE HTML>
<html lang="fr">
   <head>
      <title>Page d'accueil du sondage</title>
      <meta charset="UTF-8"/>
      <meta name ="author" content="RNA"/>
      <meta name="viewport" content="width=device-width, height=device-height" />
      <meta name="description" content="Page permettant aux visiteurs de consulter / participer au sondage recueillant les aliments favoris des répondants">
	  <!-- Notre CSS -->
      <link rel="stylesheet" type="text/css" href="../CSS/commun.css"/>
	  <!-- Notre JavaScript -->
       <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
       <script defer src="../js/Background.js"></script>
   </head>
   <header>
     <div id="Bandeau_Superieur">
          <p>Bienvenue sur la page Sondage !</p>
     </div>

     <div id="Navbar">
        <ul>
            <li><a href="../HTML/Sondage_Participer.html" title="Page pour participer au sondage">Participer au sondage</a></li>
            <li><a href="../HTML/Sondage_Resultats.html" title="Page pour consulter les résultats du sondage">Consulter les résultats du sondage</a></li>
        </ul>
     </div>
   </header>
   <body>
     <div id="Contenu_Page">
          <div id="Desc_Page">
               <p>blablabla qui on est</p>
               <p>blabla ce que contient les deux pages</p>
               <p>blablabla</p>
          </div>
     </div>
          <select id=browsers >
               <?php
                    $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                    foreach ($connexion->query($sql) as $row) {
                         echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                    }
               ?>
          </select>
   </body>
</html>