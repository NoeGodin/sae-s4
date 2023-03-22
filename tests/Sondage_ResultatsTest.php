<?php
use PHPUnit\Framework\TestCase;

require (__DIR__ . '\..\Controleur\Sondage_Resultats.php');
class Sondage_ResultatsTest extends TestCase {

    public function testgenerationHTMLCORRECTE() {
        $result = array(
            array("alim_nom_fr" => "Tarte", "Count(*)" => 10),
            array("alim_nom_fr" => "Fruits", "Count(*)" => 5),
            array("alim_nom_fr" => "Armando", "Count(*)" => 3),
        );
        $resultat = getHTMLResultats($result);
         
        $resultatAttendu = '<div class="Colresultat">'
                       . '<p><span style=color:red;text-decoration:underline>1</span></p>'
                       . '<p> Tarte</p>' 
                       . '<p> 10</p>'
                  . '</div>'
                  . '<div class="Colresultat">'
                       . '<p><span style=color:red;text-decoration:underline>2</span></p>'
                       . '<p> Fruits</p>' 
                       . '<p> 5</p>'
                  . '</div>'
                  . '<div class="Colresultat">'
                       . '<p><span style=color:red;text-decoration:underline>3</span></p>'
                       . '<p> Armando</p>' 
                       . '<p> 3</p>'
                  . '</div>';
         
         $this->assertEquals($resultatAttendu, $resultat);
    }
}
?>