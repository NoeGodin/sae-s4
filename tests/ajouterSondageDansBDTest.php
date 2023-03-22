<?php
use PHPUnit\Framework\TestCase;
$champs = ['SNom', 'SPrenom', 'sNaissance', 'sAdresse', 'sCodePostal', 'sVille', 'sTel', 'sAliment1', 'sAliment2', 'sAliment3', 'sAliment4', 'sAliment5', 'sAliment6', 'sAliment7', 'sAliment8', 'sAliment9', 'sAliment10'];
$_POST = [
     'SNom' => 'Godin',
     'SPrenom' => 'Noé',
     'sNaissance' => '04/04/2003',
     'sAdresse' => '143 avenue de Versailles',
     'sCodePostal' => '75016',
     'sVille' => 'Paris',
     'sTel' => '6666666666',
     'sAliment1' => '10289',
     'sAliment2' => '27391',
     'sAliment3' => '12032',
     'sAliment4' => '15393',
     'sAliment5' => '21032',
     'sAliment6' => '13029',
     'sAliment7' => '9034',
     'sAliment8' => '20192',
     'sAliment9' => '19293',
     'sAliment10' => '17203'
 ];
require (__DIR__ . '\..\Modele\ajouterSondageDansBD.php');

class ajouterSondageDansBDTest extends TestCase {

     public function testConstructionRequeteSQL() {
          $champs = ['SNom', 'SPrenom', 'sNaissance', 'sAdresse', 'sCodePostal', 'sVille', 'sTel', 'sAliment1', 'sAliment2', 'sAliment3', 'sAliment4', 'sAliment5', 'sAliment6', 'sAliment7', 'sAliment8', 'sAliment9', 'sAliment10'];
          $_POST = [
              'SNom' => 'Godin',
              'SPrenom' => 'Noé',
              'sNaissance' => '04/04/2003',
              'sAdresse' => '143 avenue de Versailles',
              'sCodePostal' => '75016',
              'sVille' => 'Paris',
              'sTel' => '6666666666',
              'sAliment1' => '10289',
              'sAliment2' => '27391',
              'sAliment3' => '12032',
              'sAliment4' => '15393',
              'sAliment5' => '21032',
              'sAliment6' => '13029',
              'sAliment7' => '9034',
              'sAliment8' => '20192',
              'sAliment9' => '19293',
              'sAliment10' => '17203'
          ];

          $requete = ConstructionRequeteSQL($champs);
  
          $requeteAttendue = 'INSERT into resultats (Nom, Prenom, Naissance, Adresse, CodePostal, Ville, Tel, Aliment1, Aliment2, Aliment3, Aliment4, Aliment5, Aliment6, Aliment7, Aliment8, Aliment9, Aliment10) VALUES ("Godin","Noé","04/04/2003","143 avenue de Versailles","75016","Paris","6666666666","10289","27391","12032","15393","21032","13029","9034","20192","19293","17203")';
  

  
          $this->assertEquals($requeteAttendue, $requete);
      }
}
?>