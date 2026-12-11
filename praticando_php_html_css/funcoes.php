<?php
//ler quantidade de caracteres
$x ="sistema Academico";
echo strlen($x);
echo '<hr>';

//muda a primeira letra da frase pra maiuscula
echo ucfirst($x);
echo '<hr>';

//subtituição
$texto = "Sistema academico: Divulgação de nota dos alunos ";
echo str_replace("nota", "media",$texto);



?>