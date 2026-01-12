<?php
$estudiantes = [
    "Ana" => [8, 7, 9],
    "Luis" => [5, 6, 4],
    "María" => [10, 9, 10],
    "Carlos" => [6, 6, 6],
];

print_r($estudiantes);

function calculadoraPromedio($notas)
{
    $suma = array_sum($notas);
    $cantidad = count($notas);
    $promedio = $suma / $cantidad;
    return $promedio;
}

$aprobados = 0;
$suspensos = 0;

$mejorPromedio = -1;
$mejorEstudiante = "";

foreach ($estudiantes as $nombre => $notas) {
    $promedio = calculadoraPromedio($notas);
    if ($promedio >= 6) {
        echo $nombre . " -> " . $promedio . "(Aprobado)\n";
        $aprobados++;
    } else {
        echo $nombre . " -> " . $promedio . "(Suspenso)\n";
        $suspensos++;
    }
    if ($promedio > $mejorPromedio) {
        $mejorPromedio = $promedio;
        $mejorEstudiante = $nombre;
    }
    echo $nombre . " Tiene Promedio " . $promedio . "\n";
}

echo "\n Resumen:\n";
echo " Aprobados: $aprobados\n";
echo " Mejor estudiante: $mejorEstudiante con $mejorPromedio\n";
echo "Suspensos: $suspensos\n";
