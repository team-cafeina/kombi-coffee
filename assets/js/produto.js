
const produtos = {

    // CANECAS
    caneca: {
        nome: "Caneca KOMBI coffee",
        precoAntigo: "R$55,00",
        preco: "R$30,00",
        parcelamento: "2X de R$15,00 no crédito",
        descricao: "Caneca exclusiva KOMBI coffee.",
        imagem: "./assets/images/Group 1171275236.png",
        miniaturas: ["./assets/images/Group 1171275236.png"],
        cores: [
            { nome: "marrom", codigo: "#492416" }
        ],
        tamanhos: []
    },

    
    // CAMISETA BRANCA (BABY TEE)
    babylook: {
        nome: "Camiseta KOMBI branca",
        precoAntigo: "R$149,99",
        preco: "R$95,00",
        parcelamento: "2X de R$47,50 no crédito",
        descricao: "Camiseta KOMBI coffee na cor branca.",
        imagem: "./assets/images/Group 1171275237.png",
        miniaturas: ["./assets/images/Group 1171275237.png"],
        cores: [
            { nome: "branco", codigo: "#F5F0DF" }
        ],
        tamanhos: ["PP", "P", "M", "G", "GG"]
    },

    // CAMISETA MARROM
    camiseta: {
        nome: "Camiseta KOMBI marrom",
        precoAntigo: "R$159,99",
        preco: "R$109,99",
        parcelamento: "2X de R$54,99 no crédito",
        descricao: "Camiseta KOMBI coffee na cor marrom.",
        imagem: "./assets/images/Group 1171275238.png",
        miniaturas: ["./assets/images/Group 1171275238.png"],
        cores: [
            { nome: "marrom", codigo: "#492416" }
        ],
        tamanhos: ["PP", "P", "M", "G", "GG"]
    },


    // BONÉ
    bone: {
        nome: "Boné KOMBI coffee",
        precoAntigo: "R$130,00",
        preco: "R$90,00",
        parcelamento: "2X de R$45,00 no crédito",
        descricao: "Boné exclusivo da KOMBI coffee.",
        imagem: "./assets/images/Group 1171275239.png",
        miniaturas: ["./assets/images/Group 1171275239.png"],
        cores: [
            { nome: "bege", codigo: "#D8CBA5" }
        ],
        tamanhos: ["P", "M", "G"]
    },

    // BOLSA
    bolsa: {
        nome: "Bolsa KOMBI coffee",
        precoAntigo: "R$250,00",
        preco: "R$190,00",
        parcelamento: "2X de R$95,00 no crédito",
        descricao: "Bolsa exclusiva KOMBI coffee na cor verde.",
        imagem: "./assets/images/Group 1171275240.png",
        miniaturas: ["./assets/images/Group 1171275240.png"],
        cores: [
            { nome: "verde", codigo: "#405A12" }
        ],
        tamanhos: []
    }

};


// CAPTURAR PRODUTO PELA URL
const parametros = new URLSearchParams(window.location.search);
const itemSelecionado = parametros.get("item");
const produto = produtos[itemSelecionado];


// ELEMENTOS HTML
const imagem = document.getElementById("imagem-produto");
const nome = document.getElementById("nome-produto");
const descricao = document.getElementById("descricao-produto");
const precoAntigo = document.getElementById("preco-antigo");
const preco = document.getElementById("preco-produto");
const parcelamento = document.getElementById("parcelamento");
const miniaturas = document.getElementById("miniaturas");
const areaCores = document.getElementById("area-cores");
const coresProduto = document.getElementById("cores-produto");
const nomeCor = document.getElementById("nome-cor");
const areaTamanhos = document.getElementById("area-tamanhos");
const tamanhosProduto = document.getElementById("tamanhos-produto");


// VERIFICAR SE O PRODUTO EXISTE
if (produto) {

    nome.textContent = produto.nome;
    descricao.textContent = produto.descricao;

    imagem.src = produto.imagem;
    imagem.alt = produto.nome;

    // PREÇOS
    precoAntigo.textContent = produto.precoAntigo;
    preco.textContent = produto.preco;
    parcelamento.textContent = produto.parcelamento;


    // MINIATURAS
    produto.miniaturas.forEach((caminho) => {

        const botao = document.createElement("button");

        botao.type = "button";

        botao.className =
            "w-[60px] h-[60px] shrink-0 border border-[#E8E5D9] p-1 hover:border-[#8D4805] transition";

        const img = document.createElement("img");

        img.src = caminho;
        img.alt = produto.nome;

        img.className = "w-full h-full object-contain";

        botao.appendChild(img);

        botao.addEventListener("click", () => {
            imagem.src = caminho;
        });

        miniaturas.appendChild(botao);

    });


    // CORES
    if (produto.cores.length > 0) {

        nomeCor.textContent = `Cor: ${produto.cores[0].nome}`;

        produto.cores.forEach((cor, indice) => {

            const botao = document.createElement("button");

            botao.type = "button";

            botao.className =
                "w-8 h-8 rounded-md border-2 border-transparent hover:scale-105 transition";

            botao.style.backgroundColor = cor.codigo;

            botao.setAttribute("aria-label", cor.nome);

            if (indice === 0) {
                botao.classList.add(
                    "ring-2",
                    "ring-[#8D4805]",
                    "ring-offset-2"
                );
            }

            botao.addEventListener("click", () => {

                nomeCor.textContent = `Cor: ${cor.nome}`;

                coresProduto.querySelectorAll("button").forEach(item => {
                    item.classList.remove(
                        "ring-2",
                        "ring-[#8D4805]",
                        "ring-offset-2"
                    );
                });

                botao.classList.add(
                    "ring-2",
                    "ring-[#8D4805]",
                    "ring-offset-2"
                );

            });

            coresProduto.appendChild(botao);

        });

    } else {

        areaCores.classList.add("hidden");

    }


    // TAMANHOS
    if (produto.tamanhos.length > 0) {

        produto.tamanhos.forEach((tamanho, indice) => {

            const botao = document.createElement("button");

            botao.type = "button";

            botao.textContent = tamanho;

            botao.className =
                "w-11 h-11 border border-[#D8CDBD] text-sm transition hover:bg-[#51392E] hover:text-white";

            if (indice === 0) {
                botao.classList.add("bg-[#51392E]", "text-white");
            }

            botao.addEventListener("click", () => {

                tamanhosProduto.querySelectorAll("button").forEach(item => {
                    item.classList.remove("bg-[#51392E]", "text-white");
                });

                botao.classList.add("bg-[#51392E]", "text-white");

            });

            tamanhosProduto.appendChild(botao);

        });

    } else {

        areaTamanhos.classList.add("hidden");

    }

} else {

    document.getElementById("detalhes-produto").innerHTML = `

        <div class="col-span-full text-center py-20">

            <h1 class="text-2xl font-semibold mb-4">
                Produto não encontrado
            </h1>

            <a href="index.html#produtos"
                class="text-[#E35336] underline">

                Voltar para produtos

            </a>

        </div>

    `;

}
