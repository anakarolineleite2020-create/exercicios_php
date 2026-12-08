<?php
//algoritmo para ler o preço do litro da gasolina e valor de pagamento, e exibir quantos litros ele consegui colocar no tanque

$gasolina = 10;
$preço_litro = 6;  
$valor_pagamento = $preço_litro + $gasolina;
$litros_tanque = $valor_pagamento / $preço_litro;

echo " preço do litro da gasolina e: " . $preço_litro . "<br>";
echo " valo do pagamento e: " . $valor_pagamento. "<br>";
echo " litros no tanque e : " . $litros_tanque;


?>