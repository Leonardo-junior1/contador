<?php
$start = $_POST["começo"];
$fim = $_POST["fim"];
$passo = $_POST["passo"];

echo"<h2>Resultado da contagem</h2>";

for ($numero = $start; $numero <= $fim; $numero = $numero + $passo) {
    echo $numero . "<br>";
}

echo "Fim da contagem!";
?>