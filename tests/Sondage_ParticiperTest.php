<?php
use PHPUnit\Framework\TestCase;

require (__DIR__ . '\..\Controleur\Sondage_Participer.php');
class Sondage_ParticiperTest extends TestCase {

    public function testExemple () {
        $this->assertEquals(1,1);
    }

    public function testTousChampsValidesNORMAL() {
        //------------TEST 1------------\\
        //tous valides (true)
        $message = "Voici les erreurs :";
        $champs = array("SNom", "SPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
        "sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

        $_POST = array("SNom" => "Meunier", "SPrenom" => "Jean", "sDateNaissance" => "08/09/1999" ,
        "sAdresse" => "18, rue poitier", "sCodePostal" => "73440", "sVille" => "IUT City", "sTelephone" => "01 45 26 90 02",
        "sAliment1" => "23410", "sAliment2" => "20081", "sAliment3" => "7814", "sAliment4" => "21509","sAliment5" => "10059",
        "sAliment6" => "19655","sAliment7" => "20118", "sAliment8" => "25997","sAliment9" => "6104", "sAliment10" => "8025");

         $this->assertTrue(tousChampsValides($champs,$message));
    }

    public function testTousChampsValides1CHAMPVIDE() {
        //------------TEST 2------------\\
        //1 champ vide (false)
        $message = "Voici les erreurs :";
        $champs = array("SNom", "SPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
        "sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

        $_POST = array("SNom" => "Meunier", "SPrenom" => "Jean", "sDateNaissance" => "08/09/1999" ,
        "sAdresse" => "18, rue poitier", "sCodePostal" => "73440", "sVille" => "IUT City", "sTelephone" => "01 45 26 90 02",
        "sAliment1" => "23410", "sAliment2" => "20081", "sAliment3" => "7814", "sAliment4" => "21509","sAliment5" => "10059",
        "sAliment6" => "19655","sAliment7" => "20118", "sAliment8" => "25997","sAliment9" => "6104");

        $this->assertFalse(tousChampsValides($champs,$message));
    }

    public function testverifAlimentsDifferents(){
        $message = "Voici les erreurs :";
        $aliments = array("23410","20081","7814","21509","10059","19655","20118","25997","6104","8025");
        $this->assertTrue(verifAliments($aliments,$message));
    }

    public function testverif2AlimentsSimilaires(){
        $message = "Voici les erreurs :";
        $aliments = array("23410","20081","7814","21509","10059","19655","20118","7814","6104","8025");
        $this->assertFalse(verifAliments($aliments,$message));
    }

    public function testverifTousLesAlimentsSimilaires(){
        $message = "Voici les erreurs :";
        $aliments = array("20081","20081","20081","20081","20081","20081","20081","20081","20081","20081");
        $this->assertFalse(verifAliments($aliments,$message));
    }

    public function testverifPersonnePasDansBD(){
        $message = "Voici les erreurs :";
        $champs = array("Godin", "Noé", "04/04/2004", "41, rue de Poirier", "68 819", "FernandesVille", "+33 (0)7 87 35 65 54", 
        "9322", "13709", "25001", "13190", "13005", "16733", "21509", "25185", "21800", "12022");

        $this->assertTrue(verifPersonne($champs,$message));
    }

    public function testverifPersonneDansBD(){
        $message = "Voici les erreurs :";
        $champs = array("ROUX", "Isabelle", "05/10/1981", "68, rue de Poirier", "68 819", "FernandesVille", "+33 (0)7 87 35 65 54", 
        "9322", "13709", "25001", "13190", "13005", "16733", "21509", "25185", "21800", "12022");

        $this->assertFalse(verifPersonne($champs,$message));
    }

    public function testverifPersonneNomPrenomDateNaissanceDansBD(){
        $message = "Voici les erreurs :";
        $champs = array("ROUX", "Isabelle", "05/10/1981", "41, rue de Brette", "95 110", "Limoge", "+33 (0)7 52 62 89 19", 
        "23410","20081","7814","21509","10059","19655","20118","25997","6104","8025");

        $this->assertFalse(verifPersonne($champs,$message));
    }

    public function testverifPersonneNomPrenomMaisPasDateNaissanceDansBD(){
        $message = "Voici les erreurs :";
        $champs = array("ROUX", "Isabelle", "02/02/1980", "41, rue de Brette", "95 110", "Limoge", "+33 (0)7 52 62 89 19", 
        "23410","20081","7814","21509","10059","19655","20118","25997","6104","8025");

        $this->assertTrue(verifPersonne($champs,$message));
    }

}
?>