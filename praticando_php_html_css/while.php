<?php
$grupo = array("Alvaro", "Kelly", "Leticia", "Rodrigo");

$i = 0;
while($i < count($grupo)){
    $aluno = $grupo[$i];
    echo $aluno . '<br>';
    $i++;

}
echo'<hr>';
$k = 0;
do{ 
    $aluno = $grupo[$k];
    echo $aluno . '<br>';
    $k++;

}while($k < count($grupo));

echo '<hr>';

for($p = 0; $p < count($grupo); $p++){
    $aluno = $grupo[$p];
    echo $aluno . '<br>';
}

echo '<hr>';
$disciplina = array("Redes de computadores", "Algoritmos", "Programação de computadores","manutenção de computadores");
foreach($disciplina as $)


?>