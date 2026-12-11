<?php
//

$nome = "ana";
$sexo = "F";
$estado_civil = "CASADA";
$tempo = 5;

if($sexo == "F" && $estado_civil == "CASADA"){
echo "ola seu nome e: " . $nome; 
echo "<br>";
echo "Seu tempo de casada e: " . $tempo;
echo "<br>";


}elseif($sexo == "F" && $estado_civil == "SOLTERA"){
echo "ola seu nome e: " . $nome;
echo "<br>";
echo "seu estado civiL e: " . $estado_civil;

}


?>