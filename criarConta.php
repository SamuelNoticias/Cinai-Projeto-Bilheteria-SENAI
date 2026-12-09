<!-- tela de criação de conta -->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela inicial</title>
    <link rel="stylesheet" href="telasDeLogin.css">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
</head>

<body>
    <section class="container">
        <div class="amarela">
            <h1>Criar Conta</h1>
            <form action="contaCriada.php" method="POST" class="formulario">
                <label for="nome">Nome:</label>
                <input type="text" name="nome" placeholder="Insira Nome Aqui" required>
                <label for="email">Email:</label>
                <input type="email" name="email" placeholder="Insira Email Aqui" required>
                <label for="senha">Senha:</label>
                <input type="password" name="senha" placeholder="Insira Senha Aqui" required>
                <br>
                <div class="esticar">
                    <button type="submit" class="botao">Enviar</button>
                </div>


            </form>
            <div class="esticar">
                <button class="botao"><a href="index.php">Voltar para tela inicial</a></button>
            </div>

        </div>
    </section>




</body>

</html>



