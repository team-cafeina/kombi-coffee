const imagens = document.querySelectorAll(".slider img");
const indicadores = document.getElementById("slider-indicadores");

let imagemAtual = 0;
let temporizador;

function mostrarImagem(indice) {
    imagemAtual = (indice + imagens.length) % imagens.length;

    imagens.forEach((imagem, i) => {
        imagem.hidden = i !== imagemAtual;
    });

    indicadores.querySelectorAll("button").forEach((botao, i) => {
        const ativa = i === imagemAtual;
        botao.setAttribute("aria-current", ativa ? "true" : "false");
        botao.setAttribute("aria-label", `Mostrar imagem ${i + 1} de ${imagens.length}`);
    });
}

imagens.forEach((_, indice) => {
    const botao = document.createElement("button");
    botao.type = "button";
    botao.className = "h-[13px] w-[13px] cursor-pointer rounded-full border border-[#8D4805] bg-transparent p-0 focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-[#E35336] aria-[current=true]:bg-[#8D4805]";
    botao.setAttribute("aria-current", "false");
    botao.setAttribute("aria-label", `Mostrar imagem ${indice + 1} de ${imagens.length}`);
    botao.addEventListener("click", () => {
        mostrarImagem(indice);
        iniciarTrocaAutomatica();
    });
    indicadores.appendChild(botao);
});

function iniciarTrocaAutomatica() {
    clearInterval(temporizador);
    temporizador = setInterval(() => mostrarImagem(imagemAtual + 1), 4000);
}

mostrarImagem(0);
iniciarTrocaAutomatica();
