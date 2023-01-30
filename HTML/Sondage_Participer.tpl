<!DOCTYPE HTML>
<html lang="fr">

<head>
    <title>Page pour participer au sondage</title>
    <meta charset="UTF-8" />
    <meta name="author" content="RNA" />
    <meta name="viewport" content="width=device-width, height=device-height" />
    <meta name="description"
        content="Page permettant aux visiteurs de participer au sondage recueillant les aliments favoris des répondants">
    <!-- Notre CSS -->
    <link rel="stylesheet" type="text/css" href="../CSS/commun.css" />
    <!-- Notre JavaScript -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
     <script defer src="../js/Background.js"></script>
</head>
<header>
    <div id="Bandeau_Superieur">
        <p>Veuillez remplir ce formulaire pour participer au sondage</p>
    </div>

    <div id="Navbar">
        <ul>
            <li><a href="../PHP/Sondage_Accueil.php" title="Page d'accueil">Revenir à la page d'accueil</a></li>
            <li><a href="Sondage_Resultats.html" title="Page pour consulter les résultats du sondage">Consulter les
                    résultats du sondage</a></li>
        </ul>
    </div>
</header>
<div id="Contenu_Page">
    <form id="formulaire" action="../PHP/Sondage_Participer.php" method="post">
        <div id="conteneurForm">
            <div id="champs">
                <label for="SNomUtilisateur">Nom d'utilisateur :</label>
                <input class="champ" id="SNomUtilisateur" name="SNomUtilisateur" type="text" placeholder="ArmandoFan123" />
                <label for="sDateNaissance">Date de naissance :</label>
                <input class="champ" id="sDateNaissance" name="sDateNaissance" type="text" placeholder="04/04/2003"
                    onfocus="(this.type='date')" onfocusout="(this.type='text')" />
                <label for="sAdresse">Adresse :</label>
                <input class="champ" id="sAdresse" name="sAdresse" type="text" placeholder="41, avenue Raphaël" />
                <label for="sCodePostal">Code postal :</label>
                <input class="champ" id="sCodePostal" name="sCodePostal" type="number" placeholder="75002" />
                <label for="sVille">Ville :</label>
                <input class="champ" id="sVille" name="sVille" type="text" placeholder="Paris" />
                <label for="sTelephone">Numéro de téléphone :</label>
                <input class="champ" id="sTelephone" name="sTelephone" type="tel" placeholder="+33 1 23 45 67 89" />
                <button type="submit" id="btnsubmit">Envoyer</button>
            </div>
            <div id="aliments">
                <label for="sAliment1">Aliment favoris n°1 :</label>
                <input class="champ" id="sAliment1" name="sAliment1" type="number" placeholder="25431" />
                <label for="sAliment1">Aliment favoris n°2 :</label>
                <input class="champ" id="sAliment2" name="sAliment2" type="number" placeholder="20045" />
                <label for="sAliment1">Aliment favoris n°3 :</label>
                <input class="champ" id="sAliment3" name="sAliment3" type="number" placeholder="12705" />
                <label for="sAliment1">Aliment favoris n°4 :</label>
                <input class="champ" id="sAliment4" name="sAliment4" type="number" placeholder="20214" />
                <label for="sAliment1">Aliment favoris n°5 :</label>
                <input class="champ" id="sAliment5" name="sAliment5" type="number" placeholder="26046" />
                <label for="sAliment1">Aliment favoris n°6 :</label>
                <input class="champ" id="sAliment6" name="sAliment6" type="number" placeholder="21524" />
                <label for="sAliment1">Aliment favoris n°7 :</label>
                <input class="champ" id="sAliment7" name="sAliment7" type="number" placeholder="10081" />
                <label for="sAliment1">Aliment favoris n°8 :</label>
                <input class="champ" id="sAliment8" name="sAliment8" type="number" placeholder="23802" />
                <label for="sAliment1">Aliment favoris n°9 :</label>
                <input class="champ" id="sAliment9" name="sAliment9" type="number" placeholder="7354" />
                <label for="sAliment1">Aliment favoris n°10 :</label>
                <input class="champ" id="sAliment10" name="sAliment10" type="number" placeholder="9811" />
            </div>
        </div>
    </form>
    <?php if (! empty($message)) { ?>
    <p id="message">
        <?php echo $message; ?>
    </p>
    <?php } ?>
</div>

<body>
</body>

</html>