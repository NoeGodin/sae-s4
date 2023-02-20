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
               <li><a href="Sondage_Accueil.php" title="Page d'accueil">Revenir à la page d'accueil</a></li>
               <li><a href="Sondage_Participer.php" title="Page pour participer au sondage">Participer au sondage</a>
               </li>
          </ul>
     </div>
</header>
<div id="Contenu_Page">
     <div id="Desc_Page">
          <p style="text-align: center;">Cette page classifie les aliments préférés des personnes ayant participé au sondage en fonction du nombre de mentions.</p>
          <?php
          $sql = "SELECT Count(*), A.alim_nom_fr
          FROM
          (
          select Prenom, Aliment1
          FROM resultats R
          union all
          select Prenom, Aliment2
          FROM resultats R
          union all
          select Prenom, Aliment3
          FROM resultats R
          union all
          select Prenom, Aliment4
          FROM resultats R
          union all
          select Prenom, Aliment5
          FROM resultats R
          union all
          select Prenom, Aliment6
          FROM resultats R
          union all
          select Prenom, Aliment7
          FROM resultats R
          union all
          select Prenom, Aliment8
          FROM resultats R
          union all
          select Prenom, Aliment9
          FROM resultats R
          union all
          select Prenom, Aliment10
          FROM resultats R
          ) R
          RIGHT JOIN aliments A ON R.Aliment1 = A.im_code
          GROUP BY  A.alim_nom_fr
          ORDER BY Count(*) DESC, A.alim_nom_fr ASC limit 10";
          $stmt = $connexion->prepare($sql);
          $stmt->execute();

          // Afficher les données
          $result = $stmt->fetchAll()
          ?>
          <div id="Tabresultat">
               <div class="Colresultat" style=border-bottom:solid black 1px;>
                    <p><span style=color:red;text-decoration:underline>Classement :</span></p>
                    <p>Aliment :</p>
                    <p>Nombre mentions :</p>
               </div>
          <?php
          $counter = 1;
          foreach ($result as $row) {
               echo '<div class="Colresultat">'
                         . '<p>' . '<span style=color:red;text-decoration:underline>' . $counter . '</span>' .'</p>'
                         . '<p>' . ' ' . $row['alim_nom_fr'] . '</p>' 
                         . '<p>' . ' ' . $row['Count(*)'] . '</p>'
                    . '</div>';
               $counter++;
          }
          ?>
          </div>
     </div>
</div>

<body>
</body>

</html>