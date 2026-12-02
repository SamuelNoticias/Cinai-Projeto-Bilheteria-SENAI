
<?php

// Arquivo que armazena a fila
$arquivoFila = __DIR__ . "/fila_espera.json";

// Categorias permitidas
$categorias = ["Inteira", "VIP", "Meia-Entrada"];


/**
 * Carrega a fila de espera.
 */
function carregarFila() {

    global $arquivoFila;

    if (!file_exists($arquivoFila)) {
        return [];
    }

    $dados = json_decode(
        file_get_contents($arquivoFila),
        true
    );

    return is_array($dados) ? $dados : [];
}


/**
 * Salva a fila no JSON.
 */
function salvarFila($fila) {

    global $arquivoFila;

    file_put_contents(
        $arquivoFila,
        json_encode($fila, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
}


/**
 * Verifica se a fila está vazia.
 */
function esta_vazia() {

    $fila = carregarFila();

    return count($fila) == 0;
}


/**
 * Adiciona um usuário à fila de espera.
 */
function entrar_fila($usuario, $filme, $categoria) {

    global $categorias;

    $fila = carregarFila();

    // Verifica a categoria
    if (!in_array($categoria, $categorias, true)) {
        return "Categoria inválida.";
    }

    // Evita que o mesmo usuário entre duas vezes
    foreach ($fila as $pessoa) {

        if (
            $pessoa["usuario"] == $usuario &&
            $pessoa["filme"] == $filme &&
            $pessoa["categoria"] == $categoria
        ) {
            return "Você já está na fila de espera.";
        }
    }

    // Adiciona o usuário no final da fila
    $fila[] = [
        "usuario" => $usuario,
        "filme" => $filme,
        "categoria" => $categoria,
        "data_entrada" => date("Y-m-d H:i:s")
    ];

    salvarFila($fila);

    return "Você entrou na fila de espera!";
}

/**
 * Libera um assento e atribui ao primeiro
 * usuário compatível da fila.
 *
 * $linha e $coluna começam em zero.
 */
function desistencia($filme, $categoria, $linha, $coluna) {

    global $categorias;

    // Verifica a categoria
    if (!in_array($categoria, $categorias, true)) {
        return "Categoria inválida.";
    }

    $arquivoFilme = __DIR__ . "/filmes/" . $filme . ".json";

    if (!file_exists($arquivoFilme)) {
        return "Arquivo do filme não encontrado.";
    }

    $assentos = json_decode(
        file_get_contents($arquivoFilme),
        true
    );

    if (!is_array($assentos)) {
        return "Arquivo de assentos inválido.";
    }

    // Verifica se o assento existe
    if (
        !isset($assentos[$categoria][$linha][$coluna]) ||
        !is_array($assentos[$categoria][$linha][$coluna])
    ) {
        return "Assento não encontrado.";
    }

    // Libera o assento
    $assentos[$categoria][$linha][$coluna]["cliente"] = null;
    $assentos[$categoria][$linha][$coluna]["codigo"] = null;

    $fila = carregarFila();

    // Procura o primeiro usuário
    foreach ($fila as $i => $pessoa) {

        if (
            $pessoa["filme"] == $filme &&
            $pessoa["categoria"] == $categoria
        ) {

            // Atribui o assento ao usuário
            $assentos[$categoria][$linha][$coluna]["cliente"] =
                $pessoa["usuario"];

            $assentos[$categoria][$linha][$coluna]["codigo"] =
                uniqid("ING");

            // Retira o usuário da fila
            array_splice($fila, $i, 1);

            // Salva os arquivos
            file_put_contents(
                $arquivoFilme,
                json_encode(
                    $assentos,
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                ),
                LOCK_EX
            );

            salvarFila($fila);

            return "Assento atribuído ao usuário " . $pessoa["usuario"];
        }


    // Se ninguém estiver aguardando, salva o assento livre
    file_put_contents(
        $arquivoFilme,
        json_encode(
            $assentos,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        ),
        LOCK_EX
    );

    return "Assento liberado. Não existem pessoas na fila.";
}
}

/**
 * Exibe os usuários da fila.
 */
function exibir() {

    $fila = carregarFila();

    if (esta_vazia()) {
        echo "A fila de espera está vazia.";
        return;
    }

    echo "<h3>Fila de espera</h3>";

    foreach ($fila as $i => $pessoa) {

        echo ($i + 1) . "º lugar - Usuário: ";
        echo htmlspecialchars((string)$pessoa["usuario"]);
        echo " | Filme: ";
        echo htmlspecialchars($pessoa["filme"]);
        echo " | Categoria: ";
        echo htmlspecialchars($pessoa["categoria"]);
        echo "<br>";
    }
}

?>
