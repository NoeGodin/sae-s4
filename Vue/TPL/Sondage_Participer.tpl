<?php
require "connectSQL.php";
?>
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
    <link rel="stylesheet" type="text/css" href="../CSS/Sondage_Participer.css" />
    <!-- Notre JavaScript -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script defer src="../js/Background.js"></script>
    <script defer src="../js/CheckSondage.js"></script>
</head>
<header>
    <div id="Bandeau_Superieur">
        <p>Veuillez remplir ce formulaire pour participer au sondage</p>
    </div>

    <div id="Navbar">
        <ul>
            <li><a href="../PHP/Sondage_Accueil.php" title="Page d'accueil">Revenir à la page d'accueil</a></li>
            <li><a href="../PHP/Sondage_Resultats.php" title="Page pour consulter les résultats du sondage">Consulter les
                    résultats du sondage</a></li>
        </ul>
    </div>
</header>

<body>
    <div id="Contenu_Page">
        <form id="formulaire" action="../PHP/lancerCheckForm.php" method="post">
            <div id="conteneurForm">
                <div id="champs">
                    <label for="SNomUtilisateur">Nom :</label>
                    <input class="champ" id="SNom" name="SNom" type="text" placeholder="Brette" value="1"/>
                    <label for="SNom">Prénom :</label>
                    <input class="champ" id="SPrenom" name="SPrenom" type="text" placeholder="Fan de" value="1"/>
                    <label for="sDateNaissance">Date de naissance :</label>
                    <input class="champ" id="sDateNaissance" name="sDateNaissance" type="text" placeholder="04/04/2003"
                        onfocus="(this.type='date')" onfocusout="(this.type='text')"  value="1"/>
                    <label for="sAdresse">Adresse :</label>
                    <input class="champ" id="sAdresse" name="sAdresse" type="text" placeholder="41, avenue Raphaël"  value="1"/>
                    <label for="sCodePostal">Code postal :</label>
                    <input class="champ" id="sCodePostal" name="sCodePostal" type="number" placeholder="75002"  value="1"/>
                    <label for="sVille">Ville :</label>
                    <input class="champ" id="sVille" name="sVille" type="text" placeholder="Paris"  value="1"/>
                    <label for="sTelephone">Numéro de téléphone :</label>
                    <input class="champ" id="sTelephone" name="sTelephone" type="tel" placeholder="+33 1 23 45 67 89"  value="1"/>
                    <button type="submit" id="btnsubmit">Envoyer</button>
                </div>
                <div id="aliments">
                    <label for="sAliment1">Aliment favori n°1 :</label>
                    <select id=sAliment1 name="sAliment1">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment2">Aliment favori n°2 :</label>
                    <select id=sAliment2 name="sAliment2">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment3">Aliment favori n°3 :</label>
                    <select id=sAliment3  name="sAliment3">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment4">Aliment favori n°4 :</label>
                    <select id=sAliment4  name="sAliment4">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment5">Aliment favori n°5 :</label>
                    <select id=sAliment5  name="sAliment5">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment6">Aliment favori n°6 :</label>
                    <select id=sAliment6  name="sAliment6">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment7">Aliment favori n°7 :</label>
                    <select id=sAliment7  name="sAliment7">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment8">Aliment favori n°8 :</label>
                    <select id=sAliment8  name="sAliment8">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment9">Aliment favori n°9 :</label>
                    <select id=sAliment9  name="sAliment9">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                    <label for="sAliment10">Aliment favori n°10 :</label>
                    <select id=sAliment10  name="sAliment10">
                        <?php
                            $sql="select alim_nom_fr, im_code from aliments order by alim_nom_fr ASC";
                            foreach ($connexion->query($sql) as $row) {
                                echo "<option value=".$row["im_code"].">".$row["alim_nom_fr"];
                            }
                        ?>
                    </select>
                </div>
            </div>
        </form>
    </div>
</body> 

</html>