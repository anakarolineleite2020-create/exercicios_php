<?php

$prova1 = 8.0;
$prova2 = 7.0;

$media = ($prova1 + $prova2) / 2;

if($media >= 7.0){
    echo "aluno aprovado por nota: " . $media;
}elseif($media < 7 && $media>=0.1){
    echo "Aluno Reprovado por nota: " . $media;
}elseif($media == 0){
    echo "aluno reprovado" . $media;
}

?>