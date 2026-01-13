<?php
$carrito = [
    ["producto" => "Portatil", "precio" => 1200, "cantidad" => 1],
    ["producto" => "Raton", "precio" => 25, "cantidad" => 2],
    ["producto" => "Teclado", "precio" => 45, "cantidad" => 1],

];
function calculadoraTotal($carrito)
{
    $total = 0;
    foreach ($carrito as $item) {
        $subtotal = $item["precio"] * $item["cantidad"];
        $total += $subtotal;
    }
    return $total;
}

print_r($carrito);

echo "\n=== Carrito ===\n";

$total = calculadoraTotal($carrito);

foreach ($carrito as $item) {
    echo " Producto: " . $item["producto"] . "\n";
    echo " Precio: " . $item["precio"] . "\n";
    echo " Cantidad: " . $item["cantidad"] . "\n";
    $subtotal = $item["precio"] * $item["cantidad"];
    echo " Subtotal: " . $subtotal . "\n";
    echo "_____________________\n";
}

echo "\n Total sin descuento:" . $total . "\n";


$descuento = 0;

if ($total > 1000) {
    $descuento = 0.10;
} elseif ($total > 500) {
    $descuento = 0.05;
} else {
    $descuento = 0;
}

$montoDescuento = $total * $descuento;
$totalFinal = $total - $montoDescuento;

echo " Descuento aplicado: " . ($descuento * 100) . "%\n";
echo " Total final: " . $totalFinal . "\n";
