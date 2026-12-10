<?php
    include "../assentos.php";
    $plateia = json_decode(file_get_contents("plateia.json"), true);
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
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][0][0] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][0][1] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][0][2] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][0][3] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][0][4] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][0][5] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][0][6] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][0][7] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                </div>

                <!-- Fileira 1 -->
                <div class="divAssentos">
                    <p class="numFileira">1</p>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][1][0] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][1][1] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][1][2] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][1][3] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][1][4] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][1][5] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][1][6] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Inteira"][1][7] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                </div>

                <!-- Fileira 2 -->
                <div class="divAssentos">
                    <p class="numFileira">2</p>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][0][0] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][0][1] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][0][2] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][0][3] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][0][4] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][0][5] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][0][6] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][0][7] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                </div>

                <!-- Fileira 3 -->
                <div class="divAssentos">
                    <p class="numFileira">3</p>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][1][0] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][1][1] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][1][2] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][1][3] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][1][4] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][1][5] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][1][6] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["VIP"][1][7] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                </div>

                <!-- Fileira 4 -->
                <div class="divAssentos">
                    <p class="numFileira">4</p>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][0][0] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][0][1] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][0][2] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][0][3] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][0][4] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][0][5] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][0][6] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][0][7] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                </div>

                <!-- Fileira 5 -->
                <div class="divAssentos">
                    <p class="numFileira">5</p>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][1][0] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][1][1] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][1][2] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][1][3] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][1][4] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][1][5] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][1][6] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btnAssento">
                        <?php if ($plateia["Meia-Entrada"][1][7] == 1): ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assSel.png" alt="">
                        <?php else: ?>
                            <img class="imagemAssento" src="../compraAssentos/padraoPaginaAssentos/Templates/assDef.png" alt="">
                        <?php endif; ?>
                    </button>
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
            <form class="formulario" action="../compraAssentos/comprafeita.php" method="post">
                <input type="hidden" name="plateia_atualizada" id="inputPlateia">
                <button type="submit" class="btnContinuar">Continuar</button>
            </form>

        </section>
    </section>

    <footer class="footer">
        <br>
        <br>
        <br>
    </footer>
    <script>
        const plateiaDoPhp = <?php echo json_encode($plateia); ?>;
    </script>
    <script src="script.js"></script>
</body>

</html>