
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
    <link rel="stylesheet" type="text/css" href="../Vue/CSS/commun.css" />
    <link rel="stylesheet" type="text/css" href="../Vue/CSS/Sondage_Participer.css" />
    <!-- Notre JavaScript -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script defer src="../Vue/JS/Background.js"></script>
    <script defer src="../Vue/JS/InputVerif.js"></script>
</head>
<header>
    <div id="Bandeau_Superieur">
        <p id="titre">Veuillez remplir ce formulaire pour participer au sondage</p>
    </div>

    <div id="Navbar">
        <ul>
            <li><a href="../Controleur/" title="Page d'accueil">Revenir à la page d'accueil</a></li>
            <li><a href="../Controleur/index.php?controle=Resultats" title="Page pour consulter les résultats du sondage">Consulter les
                    résultats du sondage</a></li>
        </ul>
    </div>
</header>

<body>
    <div id="Contenu_Page">
        <form id="formulaire" method="post">
            <div id="conteneurForm">
                <div id="champs">
                    <label for="sNomUtilisateur">Nom :</label>
                    <input class="champ" id="sNom" name="sNom" type="text" placeholder="Brette"/>
                    <label for="sNom">Prénom :</label>
                    <input class="champ" id="sPrenom" name="sPrenom" type="text" placeholder="Fan de"/>
                    <label for="sDateNaissance">Date de naissance :</label>
                    <input class="champ" id="sDateNaissance" name="sDateNaissance" type="text" placeholder="04/04/2003"
                        onfocus="(this.type='date')" onfocusout="(this.type='text')"/>
                    <label for="sAdresse">Adresse :</label>
                    <input class="champ" id="sAdresse" name="sAdresse" type="text" placeholder="41, avenue Raphaël"/>
                    <label for="sCodePostal">Code postal :</label>
                    <input class="champ" id="sCodePostal" name="sCodePostal" type="text" placeholder="75002"/>
                    <label for="sVille">Ville :</label>
                    <input class="champ" id="sVille" name="sVille" type="text" placeholder="Paris"/>
                    <label for="sTelephone">Numéro de téléphone :</label>
                    <input class="champ" id="sTelephone" name="sTelephone" type="tel" placeholder="+33 1 23 45 67 89"/>
                    <div id="buttons">
                        <button type="submit" id="btnsubmit">Envoyer</button>
                        <input type="reset">
                    </div>
                    <br><br><br><br>
                            <?php echo "<font color=\"#FF0000\"> $message </font>"; ?>
                    </p>
                </div>
                <div id="aliments">
                    <label for="sAliment1">Aliment favori n°1 :</label>
                    <select class="champ" id=sAliment1 name="sAliment1">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment2">Aliment favori n°2 :</label>
                    <select class="champ" id=sAliment2 name="sAliment2">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment3">Aliment favori n°3 :</label>
                    <select class="champ" id=sAliment3  name="sAliment3">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment4">Aliment favori n°4 :</label>
                    <select class="champ" id=sAliment4  name="sAliment4">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment5">Aliment favori n°5 :</label>
                    <select class="champ" id=sAliment5  name="sAliment5">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment6">Aliment favori n°6 :</label>
                    <select class="champ" id=sAliment6  name="sAliment6">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment7">Aliment favori n°7 :</label>
                    <select class="champ" id=sAliment7  name="sAliment7">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment8">Aliment favori n°8 :</label>
                    <select class="champ" id=sAliment8  name="sAliment8">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment9">Aliment favori n°9 :</label>
                    <select class="champ" id=sAliment9  name="sAliment9">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                    <label for="sAliment10">Aliment favori n°10 :</label>
                    <select class="champ" id=sAliment10  name="sAliment10">
                        <?php
                            echo $aliments;
                        ?>
                    </select>
                </div>
            </div>
        </form>
    </div>
</body> 

</html>