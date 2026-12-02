
<?php

session_start();

// Importa o código da fila de espera
require_once "filaDeEspera.php";

// Recebe as informações do HTML
$filme = $_POST["filme"] "";
$categoria = $_POST["categoria"] "";

// Identifica o usuário que está logado
$usuario = $_SESSION["usuario_id"];

// Verifica qual ação foi solicitada
if ($_POST["acao"] == "entrar") {

    // Chama a função criada
    $resultado = entrar_fila(
        $usuario,
        $filme,
        $categoria
    );

    echo $resultado;

}
else if ($_POST["acao"] == "desistir") {

    // Recebe a posição do assento que foi cancelado
    $linha = $_POST["linha"];
    $coluna = $_POST["coluna"];

    // Chama a função criada
    $resultado = desistencia(
        $usuario,
        $filme,
        $categoria,
        $linha,
        $coluna
    );

    echo $resultado;

}

?>
```

**Atenção:** estou considerando que o login de vocês utiliza `$_SESSION["usuario_id"]`. Caso utilize outro nome, basta substituir.

Perceba que usamos:

```php
require_once "filaDeEspera.php";
```

Isso importa as funções que vocês programaram. Assim, podemos chamar `entrar_fila()` sem precisar copiar todo o código novamente.

## 4. Como fazer o preenchimento automático do assento?

Essa é a parte principal do trabalho de vocês!

Vocês já programaram essa lógica dentro da função `desistencia()`.

Precisamos apenas chamar essa função quando alguém cancelar um ingresso.

Por exemplo, no formulário responsável pelo cancelamento:

<CodeBlock language="html" editable>
<form action="../php/processarFila.php" method="POST">

    <input type="hidden" name="acao" value="desistir">

    <input type="hidden" name="filme" value="avatar">

    <input type="hidden" name="categoria" value="VIP">

    <input type="hidden" name="linha" value="0">

    <input type="hidden" name="coluna" value="2">

    <button type="submit">
        Cancelar ingresso
    </button>

</form>
