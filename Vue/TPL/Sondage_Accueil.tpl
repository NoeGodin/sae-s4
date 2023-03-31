<!DOCTYPE HTML>
<html lang="fr">
   <head>
      <title>Page d'accueil du sondage</title>
      <meta charset="UTF-8"/>
      <meta name ="author" content="RNA"/>
      <meta name="viewport" content="width=device-width, height=device-height" />
      <meta name="description" content="Page permettant aux visiteurs de consulter / participer au sondage recueillant les aliments favoris des répondants">
	  <!-- Notre CSS -->
      <link rel="stylesheet" type="text/css" href="../Vue/CSS/commun.css"/>
	  <!-- Notre JavaScript -->
       <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
       <script defer src="../Vue/JS/Background.js"></script>
   </head>
   <header>
     
     <div id="Bandeau_Superieur">
          <p id="titre">Bienvenue sur la page Sondage !</p>
     </div>


     <div id="Navbar">
        <ul>
            <li><a href="../Controleur/index.php?controle=Participer" title="Page pour participer au sondage">Participer au sondage</a></li>
            <li><a href="../Controleur/index.php?controle=Resultats" title="Page pour consulter les résultats du sondage">Consulter les résultats du sondage</a></li>
        </ul>
     </div>
   </header>
   <body>

     <div id="Contenu_Page">
          <div id="Desc_Page">
               <p>Cette partie du site est consacrée aux sondages</p>
               <p>Vous trouverez un sondage permettant de voter pour vos 10 aliments préférés en cliquant sur l'onglet : <span style=text-decoration:underline><a href="../Controleur/index.php?controle=Participer" title="Page pour participer au sondage">"Participer au sondage".</a></span></p>
               <p>Vous pouvez également consulter les résultats de ce même sondage en cliquant sur l'onglet <span style=text-decoration:underline><a href="../Controleur/index.php?controle=Resultats" title="Page pour consulter les résultats du sondage">"Consulter les résultats du sondage".</a></span></p>
               <p>Si vous souhaitez aller sur notre page d'accueil du Grand Guéret, cliquez ici ! <span style=text-decoration:underline><a href="../../site/html/PagePrincipale.html" title="Page principale du Grand Guéret"> Retour au site principal ! </a></span></p>
          </div>
     </div>
     
   </body>
</html>