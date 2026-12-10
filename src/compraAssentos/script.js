document.addEventListener("DOMContentLoaded", () => {
    const botoesCategoria = document.querySelectorAll(".categoria .btnItem");
    const fileiras = document.querySelectorAll(".gradeAssentos .divAssentos");
    const botoesAssento = document.querySelectorAll(".btnAssento");

    const imgAssentoPadrao = "../compraAssentos/padraoPaginaAssentos/Templates/assDef.png";
    const imgAssentoSelecionado = "../compraAssentos/padraoPaginaAssentos/Templates/assSel.png";

    let categoriaSelecionada = false;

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

    botoesAssento.forEach((botao) => {
        botao.addEventListener("click", () => {
            // Impede seleção se nenhuma categoria foi escolhida ou se o assento estiver com opacidade reduzida
            if (!categoriaSelecionada || botao.style.opacity !== "1") {
                return;
            }

            const img = botao.querySelector(".imagemAssento");
            const estaSelecionado = img.getAttribute("src") === imgAssentoSelecionado;

            if (estaSelecionado) {
                img.setAttribute("src", imgAssentoPadrao);
            } else {
                img.setAttribute("src", imgAssentoSelecionado);
            }
        });
    });
});