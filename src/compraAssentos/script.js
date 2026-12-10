document.addEventListener("DOMContentLoaded", () => {
    const botoesCategoria = document.querySelectorAll(".categoria .btnItem");
    const fileiras = document.querySelectorAll(".gradeAssentos .divAssentos");
    const inputPlateia = document.getElementById("inputPlateia");

    const imgAssentoPadrao = "../compraAssentos/padraoPaginaAssentos/Templates/assDef.png";
    const imgAssentoSelecionado = "../compraAssentos/padraoPaginaAssentos/Templates/assSel.png";

    let categoriaSelecionada = false;

    // Atualiza o input escondido assim que a página carrega
    if (inputPlateia && typeof plateiaDoPhp !== "undefined") {
        inputPlateia.value = JSON.stringify(plateiaDoPhp);
    }

    function atualizarOpacidade(fileirasPermitidas) {
        categoriaSelecionada = true;

        fileiras.forEach((fileira, indice) => {
            const cadeiras = fileira.querySelectorAll(".btnAssento");
            const opacidade = fileirasPermitidas.includes(indice) ? "1" : "0.5";

            cadeiras.forEach((cadeira) => {
                cadeira.style.opacity = opacidade;
            });
        });
    }

    botoesCategoria.forEach((botao) => {
        botao.addEventListener("click", () => {
            const categoria = botao.textContent.trim().toLowerCase();

            if (categoria === "inteira") {
                atualizarOpacidade([0, 1]);
            } else if (categoria === "vip") {
                atualizarOpacidade([2, 3]);
            } else if (categoria === "meia") {
                atualizarOpacidade([4, 5]);
            }
        });
    });

    // Descobre a chave exata e o índice da linha no array plateiaDoPhp
    function obterPosicaoNoArray(indiceFileira) {
        if (indiceFileira === 0 || indiceFileira === 1) {
            return { chave: "Inteira", linha: indiceFileira };       // Fileiras 0 e 1 -> linhas 0 e 1
        } else if (indiceFileira === 2 || indiceFileira === 3) {
            return { chave: "VIP", linha: indiceFileira - 2 };       // Fileiras 2 e 3 -> linhas 0 e 1
        } else {
            return { chave: "Meia-Entrada", linha: indiceFileira - 4 }; // Fileiras 4 e 5 -> linhas 0 e 1
        }
    }

    // Percorre cada fileira (0 a 5) e cada cadeira (0 a 7)
    fileiras.forEach((fileira, indiceFileira) => {
        const cadeiras = fileira.querySelectorAll(".btnAssento");
        const { chave, linha } = obterPosicaoNoArray(indiceFileira);

        cadeiras.forEach((botao, coluna) => {
            botao.addEventListener("click", () => {
                // Bloqueia se já veio ocupado do PHP ou se a opacidade está reduzida
                if (botao.dataset.ocupado === "true") return;
                if (!categoriaSelecionada || botao.style.opacity !== "1") return;

                const img = botao.querySelector(".imagemAssento");
                const estaSelecionado = img.getAttribute("src") === imgAssentoSelecionado;

                if (estaSelecionado) {
                    img.setAttribute("src", imgAssentoPadrao);
                    plateiaDoPhp[chave][linha][coluna] = 0; // Volta para vazio (0)
                } else {
                    img.setAttribute("src", imgAssentoSelecionado);
                    plateiaDoPhp[chave][linha][coluna] = 1; // Marca como ocupado (1)
                }

                // Atualiza o input hidden com o array modificado para enviar ao PHP
                if (inputPlateia) {
                    inputPlateia.value = JSON.stringify(plateiaDoPhp);
                }

                console.log(`Alterado plateiaDoPhp["${chave}"][${linha}][${coluna}] = ${plateiaDoPhp[chave][linha][coluna]}`);
            });
        });
    });
});