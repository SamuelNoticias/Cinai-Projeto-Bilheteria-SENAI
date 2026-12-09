<!-- tela inicial -->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela inicial</title>
    <link rel="stylesheet" href="telasDeLogin.css">
</head>

<body>
    <section class="container">
        <div class="amarela">
            <h1>Entrar</h1>
            <form class="formulario" action="cadastro.php" method="POST">
                <div class="divSemButao">
                    <label for="nome">Nome:</label>
                    <input type="text" name="nome" placeholder="Insira Nome Aqui">
                    <label for="email">Email:</label>
                    <input type="email" name="email" placeholder="Insira Email Aqui">
                    <label for="senha">Senha:</label>
                    <input type="password" name="senha" placeholder="Insira Senha Aqui">
                </div>
                <br>
                <div class="esticar">
                    <button type="submit" class="botao">Enviar</button>
                </div>

            </form>

            <button class="botao"><a href="criarConta.php">Criar Conta</a></button>

        </div>
    </section>




</body>

</html>


