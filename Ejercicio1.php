<?php
/*
Problema de Ordenar Lista con Bubble Sort:
Escribe un programa que ordene una lista de números de forma descendente utilizando el algoritmo Bubble Sort. 
La lista puede contener duplicados y valores negativos. 
Asegúrate de manejar estos casos y muestra la lista antes y después de aplicar el algoritmo.
*/

function bubbleSort($listaOrig){
  $listaOrd=$listaOrig;//crea una copia de la lista original
  while(true){
    $cambios=false;//bandera para saber si se han hecho intercambios en la lista

    for($i=0;$i<count($listaOrd)-1;$i++){//se ejecuta mientras se cumpla i<n-1, siendo n la cantidad de elementos en la lista

      if($listaOrd[$i]>$listaOrd[$i+1]){//si el elemento en el indice $i es mayor que el siguiente elemento, se realiza un intercambio
        $temp=$listaOrd[$i];//variable temporal
        //se realiza el intercambio
        $listaOrd[$i]=$listaOrd[$i+1];
        $listaOrd[$i+1]=$temp;
        //bandera que permite saber si en el recorrido del bucle for se ha hecho almenos un intercambio
        $cambios=true;
      }
    }
    //evalua si no se han hecho intercambios, es decir si la lista ya esta ordenada
    if($cambios===false){
        //imprime la lista original
      echo "Lista Original:\n";
      print_r($listaOrig);
      //imprime la lista ordenada
      echo "Lista Ordenada:\n";
      print_r($listaOrd);
      return $listaOrd;//devuelve la lista ordenada y termina la ejecucion de la funccion
    }
  }
}


$lista = [42, 7, 15, 3, 29, 1, 18];
bubbleSort($lista);

?>