<?php
use PHPUnit\Framework\TestCase;

require (__DIR__ . '\..\Controleur\Sondage_Participer.php');
class Sondage_ParticiperTest extends TestCase {


    public function testTousChampsValides1CHAMPVIDE() {
        //------------TEST 2------------\\
        //1 champ vide (false)

        $champs = array("sNom", "sPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
"sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");
        
        $_POST = array("sNom" => "Meunier", "sPrenom" => "Jean", "sDateNaissance" => "08/09/1999" ,
        "sAdresse" => "18, rue poitier", "sCodePostal" => "73440", "sVille" => "IUT City", "sTelephone" => "01 45 26 90 02",
        "sAliment1" => "23410", "sAliment2" => "20081", "sAliment3" => "7814", "sAliment4" => "21509","sAliment5" => "10059",
        "sAliment6" => "19655","sAliment7" => "20118", "sAliment8" => "25997","sAliment9" => "6104");

        $this->assertFalse(tousChampsValides($champs));
    }

    public function testTousChampsValidesNORMAL() {
        //------------TEST 1------------\\
        //tous valides (true)

        $champs = array("sNom", "sPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
"sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

        $_POST = array("sNom" => "Meunier", "sPrenom" => "Jean", "sDateNaissance" => "08/09/1999" ,
        "sAdresse" => "18, rue poitier", "sCodePostal" => "73440", "sVille" => "IUT City", "sTelephone" => "01 45 26 90 02",
        "sAliment1" => "23410", "sAliment2" => "20081", "sAliment3" => "7814", "sAliment4" => "21509","sAliment5" => "10059",
        "sAliment6" => "19655","sAliment7" => "20118", "sAliment8" => "25997","sAliment9" => "6104", "sAliment10" => "8025");

         $this->assertTrue(tousChampsValides($champs));
    }

    public function testverifAlimentsDifferents(){
        $aliments = array("23410","20081","7814","21509","10059","19655","20118","25997","6104","8025");
        $this->assertTrue(verifAliments($aliments));
    }

    public function testverif2AlimentsSimilaires(){
        $aliments = array("23410","20081","7814","21509","10059","19655","20118","7814","6104","8025");
        $this->assertFalse(verifAliments($aliments));
    }

    public function testverifTousLesAlimentsSimilaires(){
        $aliments = array("20081","20081","20081","20081","20081","20081","20081","20081","20081","20081");
        $this->assertFalse(verifAliments($aliments));
    }

    public function testverifPersonnePasDansBD(){
        $champs = array("Godin", "Noé", "04/04/2004", "41, rue de Poirier", "68 819", "FernandesVille", "+33 (0)7 87 35 65 54", 
        "9322", "13709", "25001", "13190", "13005", "16733", "21509", "25185", "21800", "12022");

        $this->assertTrue(verifPersonne($champs));
    }

    public function testverifPersonneDansBD(){
        $champs = array("ROUX", "Isabelle", "05/10/1981", "68, rue de Poirier", "68 819", "FernandesVille", "+33 (0)7 87 35 65 54", 
        "9322", "13709", "25001", "13190", "13005", "16733", "21509", "25185", "21800", "12022");

        $this->assertFalse(verifPersonne($champs));
    }

    public function testverifPersonneNomPrenomDateNaissanceDansBD(){
        $champs = array("ROUX", "Isabelle", "05/10/1981", "41, rue de Brette", "95 110", "Limoges", "+33 (0)7 52 62 89 19", 
        "23410","20081","7814","21509","10059","19655","20118","25997","6104","8025");

        $this->assertFalse(verifPersonne($champs));
    }

    public function testverifPersonneNomPrenomMaisPasDateNaissanceDansBD(){
        $champs = array("ROUX", "Isabelle", "02/02/1980", "41, rue de Brette", "95 110", "Limoges", "+33 (0)7 52 62 89 19", 
        "23410","20081","7814","21509","10059","19655","20118","25997","6104","8025");

        $this->assertTrue(verifPersonne($champs));
    }

}
?>