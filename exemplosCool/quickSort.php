<?php
/**
 * Ordenação do relatório de vendas por valor ou nome do cliente (QuickSort/Bubble).
 * Busca por código do e-ticket/CPF do comprador (Linear/Binária).
 */
    
    // Escolher um pivo, ultimo item do array
    // separar o array em partes e ir ordenando em pequenas partes

    $array = [9,4,3,8,2,7,0,6,1,5];

    function ordernar($array, $left, $right): void{
        if ($left < $right){
            $pi = particao($array, $left, $right);
            ordernar($array, $left, $pi-1);
            ordernar($array, $pi+1, $right);
        }
    }

    function particao($array, $left, $right){
        $pi = $array[$right];
        $i = $left - 1;

        for ($j = 0; $j <= $right and $left; $j++){
            if ($array[$j] <= $pi){
                $i++;
                $temp = $array[$i];
                $array[$i] = $array[$j];
                $array[$j] = $temp;
            }

            $temp = $array[$i+1];
            $array[$i+1] = $array[$right];
            $array[$right] = $temp; 
        }
        return $i+1;
    }

    echo "Array não ordenado: ";
    print_r($array);

    ordernar($array, 0, count($array)-1);

    echo "Array Ordenado: ";
    print_r($array)

    // Alguma coisa está dando muito errado e ta crashando o vs code
?>