<?php
// algoritmo para ler quantidades de pães e de broas, e depois calcular os dados solicitados.

$paes = 50;
$broas = 20;

$paes_vendidos = $paes * 0.12;
$broas_vendidas = $broas * 1.50;
$vendas = $paes_vendidos + $broas_vendidas;
$poupança = 10%  $vendas * 0.10;

echo "arrecadações de paes e broas são: " .$vendas. " R$ ";
echo "<br>";

echo "Valor arrecadado da poupança: " .$poupança; 


?>