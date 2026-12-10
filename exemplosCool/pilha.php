<?php
/**
 * Histórico de transações de compra da sessão atual.
 * Permite desfazer (Undo) a última compra realizada e
 * devolver o ingresso ao mapa de assentos.
 */

    $GLOBALS ['vetor'] = [null,null,null,null,null,null];
    $GLOBALS ['tamVet'] = count($GLOBALS ['vetor']);

    $GLOBALS ['topo'];

    function empilhar(int $num): void{
        if (esta_cheia()){
            echo "A pilha está cheia";
        } else {
            $GLOBALS ['topo']++;
            $GLOBALS ['vetor'][$GLOBALS ['topo']] = $num;
        }
    }

    function desempilhar(): void{
        if (esta_vazia()){
            echo "A pilha está vazia";
        } else {
            $GLOBALS ['topo']--;
        }
    }

    function mostrar_topo(): void{
        echo "\n=============topo da pilha=============\n";
        echo "======", $vetor[$GLOBALS ['topo']],"\n";
        echo "=========================================\n";
    }

    function mostrar_pilha(): void{
        echo "\n=============Pilha======================\n";
        for ($i = 0; $i<=$GLOBALS ['topo']; $i++){
            echo $GLOBALS ['vetor'][$i], " ";
        }
        echo "\n========================================\n";
    }

    // verifica se a pilha esta vazia ou cheia
    function esta_cheia(): bool{

        if ($GLOBALS ['topo'] = $GLOBALS ['tamVet']){
            return true;
        } else {
            return false;
        };
    }    

    function esta_vazia(): bool{
        if ($GLOBALS ['topo'] = 0){
            return true;
        } else {
            return false;
        };
    }

    echo "==============Exemplo de Pilha=================\n";
    empilhar(5);
    empilhar(60);
    empilhar(7);
    empilhar(9);
    empilhar(14);
    mostrar_pilha();

    


?>