<?php
/*
Problema de Ordenar Lista con Insertion Sort:
Crea un script que ordene una lista de nombres en orden alfabético utilizando el algoritmo Insertion Sort. 
Muestra la lista antes y después de aplicar el algoritmo.
*/
function insertionSort($listaOrig){
    $n = count($listaOrig);
    for ($i = 1; $i < $n; $i++) {
        $key = $listaOrig[$i];  // elemento a insertar
        $j = $i - 1;

        // Mueve los elementos mayores que $key una posición adelante
        while ($j >= 0 && $listaOrig[$j] > $key) {
            $listaOrig[$j + 1] = $listaOrig[$j];
            $j--;
        }
        $listaOrig[$j + 1] = $key; // inserta $key en la posición correcta
    }
    return $listaOrig;
}

$datos = ["zorro", "manzana", "casa", "arbol", "perro", "luz", "sol"];
echo "Original: " . implode(", ", $datos) . "\n";

$ordenado = insertionSort($datos);
echo "Ordenado: " . implode(", ", $ordenado) . "\n";
?>