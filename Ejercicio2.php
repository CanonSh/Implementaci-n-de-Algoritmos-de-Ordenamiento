<?php
/*
Problema de Ordenar Lista con Merge Sort:
Implementa una función que ordene una lista de palabras alfabéticamente utilizando el algoritmo Merge Sort.
Muestra la lista antes y después de aplicar el algoritmo.
*/

function mergeSort(array $arr): array {
    //si el array tiene 1 o 0 elementos ya está ordenado
    if (count($arr) <= 1) {
        return $arr;
    }

    // Dividir el array en dos mitades
    $middle = intdiv(count($arr), 2);
    $left = array_slice($arr, 0, $middle);
    $right = array_slice($arr, $middle);

    // Ordenar recursivamente las dos mitades
    $left = mergeSort($left);
    $right = mergeSort($right);

    // Combinar ambas mitades ordenadas
    return merge($left, $right);
}

function merge(array $left, array $right): array {
    $result = [];

    // Mientras ambos arreglos tengan elementos
    while (count($left) > 0 && count($right) > 0) {
        if ($left[0] <= $right[0]) {
            $result[] = array_shift($left); // Saca el primer elemento de $left
        } else {
            $result[] = array_shift($right); // Saca el primer elemento de $right
        }
    }

    // Combinar los restos (uno de los dos estará vacío)
    return array_merge($result, $left, $right);
}

$datos = ["zorro", "manzana", "casa", "arbol", "perro", "luz", "sol"];
echo "Original: " . implode(", ", $datos) . "\n";

$ordenado = mergeSort($datos);
echo "Ordenado: " . implode(", ", $ordenado) . "\n";
?>