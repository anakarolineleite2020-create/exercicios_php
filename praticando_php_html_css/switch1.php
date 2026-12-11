<?php

$curso = $_POST['curso'] ?? '';
 echo "curso selecionado:<br>";

 switch($curso){
   
    case 'm':
        echo'Manutenção de computadores';
        break;
    case 'r':
        echo'Redes de computadores';
        break;
    case 'p':
        echo'Programação de computadores';
        break;
    case 'w':
        echo'Programação web';
        break;

    default:
        echo "Nenhum curso foi selecionado!";
        break;



 }


?>