<?php
use PHPUnit\Framework\TestCase;

require (__DIR__ . '\..\Controleur\Sondage_Participer.php');
class Sondage_ParticiperTest extends TestCase {

    public function testExemple () {
        $this->assertEquals(1,1);
    }

    public function testTousChampsValides() {
        $champs = array('nom', 'email', 'message');
        $this->assertTrue(tousChampsValides($champs));
    }

}
?>