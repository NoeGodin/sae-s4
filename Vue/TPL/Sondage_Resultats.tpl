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
     <link rel="stylesheet" type="text/css" href="../Vue/CSS/commun.css" />
     <!-- Notre JavaScript -->
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
     <script defer src="../Vue/JS/Background.js"></script>
</head>
<header>
     <div id="Bandeau_Superieur">
          <p>Résultats du sondage</p>
     </div>

     <div id="Navbar">
          <ul>
               <li><a href="../Controleur/" title="Page d'accueil">Revenir à la page d'accueil</a></li>
               <li><a href="../Controleur/index.php?controle=Participer" title="Page pour participer au sondage">Participer au sondage</a>
               </li>
          </ul>
     </div>
</header>
<body>
     <div id="Contenu_Page">
          <div id="Desc_Page">
               <p style="text-align: center;">Cette page classifie les aliments préférés des personnes ayant participé au sondage en fonction du nombre de mentions.</p>
               
               <div id="Tabresultat">
                    <div class="Colresultat" style=border-bottom:solid black 1px;>
                         <p><span style=color:rgb(149,227,255);text-decoration:underline>Classement :</span></p>
                         <p>Aliment :</p>
                         <p><span style=color:rgb(149,227,255);text-decoration:underline> Nombre mentions :</p>
                    </div>
               <?php
                    echo $colonneResultat;
               ?>
               </div>
          </div>
     </div>

</body>

</html>