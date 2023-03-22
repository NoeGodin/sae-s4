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
        $champs = array("SNom", "SPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
        "sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

        $_POST = array("SNom" => "Meunier", "SPrenom" => "Jean", "sDateNaissance" => "08/09/1999" ,
        "sAdresse" => "18, rue poitier", "sCodePostal" => "73440", "sVille" => "IUT City", "sTelephone" => "01 45 26 90 02",
        "sAliment1" => "23410", "sAliment2" => "20081", "sAliment3" => "7814", "sAliment4" => "21509","sAliment5" => "10059",
        "sAliment6" => "19655","sAliment7" => "20118", "sAliment8" => "25997","sAliment9" => "6104", "sAliment10" => "8025");

         $this->assertTrue(tousChampsValides($champs));
    }

    public function testTousChampsValides1CHAMPVIDE() {
        //------------TEST 2------------\\
        //1 champ vide (false)
        $champs = array("SNom", "SPrenom", "sDateNaissance", "sAdresse", "sCodePostal", "sVille", "sTelephone", 
        "sAliment1","sAliment2","sAliment3","sAliment4","sAliment5","sAliment6","sAliment7","sAliment8","sAliment9","sAliment10");

        $_POST = array("SNom" => "Meunier", "SPrenom" => "Jean", "sDateNaissance" => "08/09/1999" ,
        "sAdresse" => "18, rue poitier", "sCodePostal" => "73440", "sVille" => "IUT City", "sTelephone" => "01 45 26 90 02",
        "sAliment1" => "23410", "sAliment2" => "20081", "sAliment3" => "7814", "sAliment4" => "21509","sAliment5" => "10059",
        "sAliment6" => "19655","sAliment7" => "20118", "sAliment8" => "25997","sAliment9" => "6104");
        $this->assertFalse(tousChampsValides($champs));
    }


}
?>