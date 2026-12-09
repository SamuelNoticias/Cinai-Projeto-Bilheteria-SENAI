<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<!-- Configurações do HTML -->
<!-- Fontes: Lekton bold 
     Background: #0A3A66
     Letras: #00BEB5 [Titulos]
             #C8FFFC [Dias e Horarios]
-->
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lekton:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- link para o arquivo CSS -->
    <link rel="stylesheet" href="styleGuarda.css">
    <title>Guarda do Leão</title>
</head>
    <body>
        <header>
            <div class="divHeader">
                <a href="../../cadastro.php"><img class="botaoVoltar" src="../filmesHtmlCss/padraoPaginaFilmes/seta voltar.png" alt=""></a>
                <img class="estrelinha" src="../../Assets/Star 4.png" alt="estrela">
                <img class="estrelinha" src="../../Assets/Star 4.png" alt="estrela">
            </div>
            <div class="divHeader">
                <img class="estrelinha" src="../../Assets/Star 4.png" alt="estrela">
                <img class="estrelinha" src="../../Assets/Star 4.png" alt="estrela">
            </div>
        </header>

            </div>
            <!-- 
            <section class="infoFilme">
                <div class="capaGuarda">
                    <img src="padraoPaginaFilmes/FIlmeVertTempl.png" alt="guarda do leão" class="posterGuarda">
                        <div class="posterVert">
                            <img src="/Assets/banners filmes/guardaDoLeaoVertical.webp" alt="poster vertical" class="posterVert">
                        </div>
                </div>
                
                <div class="sinopseGuarda">
                    <img src="padraoPaginaFilmes/SinopseTemp.png" alt="sinopse" class="sino">
                        <div class="textoGuarda">
                            <h2>Sinopse</h2>
                            <p>Sequência dos filmes sobre O Rei Leão, acompanhando Kion, filho de Simba, enquanto ele reúne um time de animais para ajudar a proteger sua terra.</p>
                        </div>
                </div>
            </section>
            -->
            <section class="infoFilme">
                <div class="capaGuarda">
                    <img src="/Assets/banners filmes/guardaDoLeaoVertical.webp" alt="poster vertical" class="posterVert">
                </div>
                
                <div class="sinopseGuarda">
                    <div class="divSinopse">
                        <h2>Sinopse</h2>
                        <p>Sequência dos filmes sobre O Rei Leão, acompanhando Kion, filho de Simba, enquanto ele reúne um time de animais para ajudar a proteger sua terra.</p>
                    </div>
                </div>
            </section>
                <!-- Parte das Sessões e tals -->

        <section class="xadrezFundo">
            <img src="padraoPaginaFilmes/xadrezFundo.png" alt="xadrez" class="XadrezFundo1">
            <img src="padraoPaginaFilmes/xadrezFundo.png" alt="xadrez" class="XadrezFundo2">
            <section class="sessoes">
                <div class="sessaoTitulo">
                    <h1 class="titulo">Sessões</h1>
                    <img src="../../Assets/sessoesDivisoria.png" alt="" class="iamgemDivisoria">
                </div>
                

                <div class="imagemseila">
                    
                </div>

                <div class="sessaoInfo">
                    <h2>Sessões</h2>
                    <div class="dias">
                        <h3 class="dia">DOM</h3>
                        <h3 class="dia">SEG</h3>
                        <h3 class="dia">TER</h3>
                        <h3 class="dia">QUA</h3>
                        <h3 class="dia">QUI</h3>
                        <h3 class="dia">SEX</h3>
                        <h3 class="dia">SAB</h3>
                    </div>
                    
                    <h2>Horários</h2>
                    <p class="sala">sala 1</p>
                    <div class="horarios">
                        <p class="horario">00:00</p>
                        <p class="horario">03:00</p>
                        <p class="horario">06:00</p>
                        <p class="horario">09:00</p>
                    </div>
                    <p class="sala">sala 2</p>
                    <div class="horarios">
                        <p class="horario">12:00</p>
                        <p class="horario">15:00</p>
                        <p class="horario">18:00</p>
                        <p class="horario">21:00</p>
                    </div>
                    <p class="sala">sala 3</p>
                    <div class="horarios">
                        <p class="horario">22:00</p>
                        <p class="horario">23:00</p>
                        <p class="horario">00:00</p>
                        <p class="horario">01:00</p>
                        
                    </div>
                </div>
            </section>
        </section>
    </body>
</html>