<?php
$texto = "PHP no está muerto… solo sigue trabajando silenciosamente en el 80% de Internet";
echo "Texto original:\n$texto\n";

$textoMinus = strtolower($texto);
echo "\nTexto en minúsculas:\n$textoMinus\n";

$textoLimpio = preg_replace('/[^a-z0-9áéíóúüñ\s]/iu', '', $textoMinus);
echo "\nTexto limpio:\n$textoLimpio\n";

$palabras = explode(" ", $textoLimpio);
$palabras = array_filter($palabras, fn($p) => $p !== "");
echo "\nNúmero de palabras (incluyendo cortas): " . count($palabras) . "\n";

$palabrasFiltradas = [];
foreach ($palabras as $p) {
    if (mb_strlen($p) >= 3) {
        $palabrasFiltradas[] = $p;
    }
}
echo "Número de palabras (>=3 letras): " . count($palabrasFiltradas) . "\n";

$frecuencias = array_count_values($palabrasFiltradas);
echo "\nFrecuencias:\n";
print_r($frecuencias);

echo "\nPalabras que se repiten:\n";
foreach ($frecuencias as $palabra => $veces) {
    if ($veces > 1) {
        echo "$palabra: $veces\n";
    }
}

$maxVeces = 0;
$masRepetidas = "";

foreach ($frecuencias as $palabra => $veces) {
    if ($veces > $maxVeces) {
        $maxVeces = $veces;
        $masRepetida = $palabra;
    }
}

echo "\nPalabra más repetida: $masRepetida ($maxVeces veces)\n";
