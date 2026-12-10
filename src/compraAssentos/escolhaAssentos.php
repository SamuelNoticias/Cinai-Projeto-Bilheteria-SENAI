<?php
    include "../src/assentos.php"
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha Assentos</title>
    <link rel="stylesheet" href="escolhaAssentos.css">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
</head>

<body>
    <header class="header">
        <br>
        <br>
        <br>
    </header>

    <section class="sectionMaior">
        <!-- COLUNA CATEGORIA -->
        <section class="categoria">
            <h2 class="titutos">Categoria</h2>

            <div class="listaItens">
                <div class="itemBloco">
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                    <button type="button" class="btnItem">Inteira</button>
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                </div>

                <div class="itemBloco">
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                    <button type="button" class="btnItem">VIP</button>
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                </div>

                <div class="itemBloco">
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                    <button type="button" class="btnItem">Meia</button>
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                </div>
            </div>
        </section>

        <!-- COLUNA ASSENTOS -->
        <section class="assentos">
            <h2 class="titutos" id="tituloAssentos">Assentos</h2>

            <div class="gradeAssentos">
                <!-- Cabeçalho das colunas (0 a 7) -->
                <div class="linhaColunas">
                    <span class="espacoVazio"></span>
                    <p class="numColuna">0</p>
                    <p class="numColuna">1</p>
                    <p class="numColuna">2</p>
                    <p class="numColuna">3</p>
                    <p class="numColuna">4</p>
                    <p class="numColuna">5</p>
                    <p class="numColuna">6</p>
                    <p class="numColuna">7</p>
                </div>

                <!-- Fileira 0 -->
                <div class="divAssentos">
                    <p class="numFileira">0</p>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 0-0"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 0-1"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 0-2"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 0-3"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 0-4"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 0-5"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 0-6"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 0-7"></button>
                </div>

                <!-- Fileira 1 -->
                <div class="divAssentos">
                    <p class="numFileira">1</p>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 1-0"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 1-1"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 1-2"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 1-3"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 1-4"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 1-5"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 1-6"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 1-7"></button>
                </div>

                <!-- Fileira 2 -->
                <div class="divAssentos">
                    <p class="numFileira">2</p>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 2-0"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 2-1"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 2-2"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 2-3"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 2-4"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 2-5"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 2-6"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 2-7"></button>
                </div>

                <!-- Fileira 3 -->
                <div class="divAssentos">
                    <p class="numFileira">3</p>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 3-0"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 3-1"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 3-2"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 3-3"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 3-4"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 3-5"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 3-6"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 3-7"></button>
                </div>

                <!-- Fileira 4 -->
                <div class="divAssentos">
                    <p class="numFileira">4</p>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 4-0"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 4-1"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 4-2"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 4-3"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 4-4"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 4-5"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 4-6"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 4-7"></button>
                </div>

                <!-- Fileira 5 -->
                <div class="divAssentos">
                    <p class="numFileira">5</p>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 5-0"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 5-1"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 5-2"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 5-3"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 5-4"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 5-5"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 5-6"></button>
                    <button type="button" class="btnAssento"><img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="Assento 5-7"></button>
                </div>
            </div>
        </section>

        <!-- COLUNA PREÇOS -->
        <section class="precos">
            <h2 class="titutos">Preços</h2>

            <div class="listaItens">
                <div class="itemBloco">
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                    <div class="caixaPreco">
                        <p>Inteira</p>
                        <p>R$ 100,00</p>
                    </div>
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                </div>

                <div class="itemBloco">
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                    <div class="caixaPreco">
                        <p>VIP</p>
                        <p>R$ 150,00</p>
                    </div>
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                </div>

                <div class="itemBloco">
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                    <div class="caixaPreco caixaPrecoCentro">
                        <p>Meia</p>
                        <p>R$ 50,00</p>
                    </div>
                    <img class="retangulo" src="../compraAssentos/padraoPaginaAssentos/Templates/retangulo marrom.png" alt="">
                </div>
            </div>

            <button type="button" class="btnContinuar">Continuar</button>
        </section>
    </section>

    <footer class="footer">
        <br>
        <br>
        <br>
    </footer>
    <script src="script.js"></script>
</body>

</html>