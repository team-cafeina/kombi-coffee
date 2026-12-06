(() => {
    const modal = document.getElementById("produto-modal");
    if (!modal) return;

    const caminhoImagem = (arquivo) => `../assets/images/produtos-style/${arquivo}`;
    const produtos = {
        bolsa: {
            nome: "Travel KOMBI coffee",
            precoAntigo: "R$250,00",
            preco: "R$190,00",
            parcelamento: "2x de R$95,00 no crédito",
            tamanhos: [],
            cores: [
                { nome: "verde", codigo: "#405A12", descricao: "Bolsa de mão jeans média na cor verde.", imagens: ["bolsa-verde-frente.png", "bolsa-verde-verso.png"] },
                { nome: "marrom", codigo: "#492416", descricao: "Bolsa de mão jeans média na cor marrom.", imagens: ["bolsa-marrom-frente.png", "bolsa-marrom-verso.png"] }
            ]
        },
        bone: {
            nome: "Boné KOMBI coffee",
            precoAntigo: "R$130,00",
            preco: "R$90,00",
            parcelamento: "2x de R$45,00 no crédito",
            descricao: "Boné trucker KOMBI coffee, com frente clara e tela respirável.",
            tamanhos: ["P", "M", "G"],
            cores: [{ nome: "bege", codigo: "#D8CBA5", imagens: ["bone-frente.png", "bone-costas.png"] }]
        },
        camiseta: {
            nome: "Kombi camisa boxy",
            precoAntigo: "R$159,99",
            preco: "R$109,99",
            parcelamento: "2x de R$54,99 no crédito",
            descricao: "Camiseta masculina boxy KOMBI coffee confeccionada em algodão 100%, gola redonda, manga curta no modelo boxy.",
            tamanhos: ["PP", "P", "M", "G", "GG"],
            cores: [{ nome: "marrom", codigo: "#492416", imagens: ["camiseta-marrom-frente.png", "camiseta-marrom-costas.png"] }]
        },
        caneca: {
            nome: "Caneca take it easy",
            precoAntigo: "R$55,00",
            preco: "R$30,00",
            parcelamento: "2x de R$15,00 no crédito",
            tamanhos: [],
            cores: [
                { nome: "terracota", codigo: "#E6342A", descricao: "Caneca de cerâmica KOMBI coffee terracota com capacidade de 325 ml, 21 cm de largura por 9,5 cm de altura.", imagens: ["caneca-vermelha-frente.png", "caneca-vermelha-verso.png"] },
                { nome: "verde", codigo: "#405A12", descricao: "Caneca de cerâmica take it easy verde com capacidade de 325 ml, 21 cm de largura por 9,5 cm de altura.", imagens: ["caneca-verde-frente.png", "caneca-verde-verso.png"] },
                { nome: "marrom", codigo: "#492416", descricao: "Caneca de cerâmica take it easy marrom com capacidade de 325 ml, 21 cm de largura por 9,5 cm de altura.", imagens: ["caneca-marrom-frente.png", "caneca-marrom-verso.png"] }
            ]
        },
        babylook: {
            nome: "Kombi baby tee",
            precoAntigo: "R$149,99",
            preco: "R$95,00",
            parcelamento: "2x de R$47,50 no crédito",
            descricao: "Camiseta feminina boxy KOMBI coffee confeccionada em algodão 100%, gola redonda e manga curta.",
            tamanhos: ["PP", "P", "M", "G"],
            cores: [{ nome: "off-white", codigo: "#D8CECA", imagens: ["camiseta-offwhite-frente.png", "camiseta-offwhite-costas.png"] }]
        }
    };

    const imagemPrincipal = document.getElementById("produto-modal-imagem");
    const miniaturas = document.getElementById("produto-modal-miniaturas");
    const areaCores = document.getElementById("produto-modal-area-cores");
    const areaTamanhos = document.getElementById("produto-modal-area-tamanhos");
    let focoAnterior = null;

    function mostrarImagens(arquivos) {
        miniaturas.replaceChildren();
        imagemPrincipal.src = caminhoImagem(arquivos[0]);
        imagemPrincipal.alt = document.getElementById("produto-modal-nome").textContent;

        arquivos.forEach((arquivo, indice) => {
            const botao = document.createElement("button");
            botao.type = "button";
            botao.className = "h-12 w-12 cursor-pointer border border-[#E8E5D9] bg-white p-1 aria-[pressed=true]:border-[#8D4805] sm:h-[58px] sm:w-[58px]";
            botao.setAttribute("aria-pressed", String(indice === 0));
            botao.setAttribute("aria-label", `Ver foto ${indice + 1}`);

            const miniatura = document.createElement("img");
            miniatura.src = caminhoImagem(arquivo);
            miniatura.alt = "";
            botao.appendChild(miniatura);

            botao.addEventListener("click", () => {
                imagemPrincipal.src = caminhoImagem(arquivo);
                miniaturas.querySelectorAll("button").forEach((item) => item.setAttribute("aria-pressed", "false"));
                botao.setAttribute("aria-pressed", "true");
            });
            miniaturas.appendChild(botao);
        });
    }

    function preencherProduto(chave) {
        const produto = produtos[chave];
        if (!produto) return false;

        document.getElementById("produto-modal-nome").textContent = produto.nome;
        document.getElementById("produto-modal-preco-antigo").textContent = produto.precoAntigo;
        document.getElementById("produto-modal-preco").textContent = produto.preco;
        document.getElementById("produto-modal-parcelamento").textContent = produto.parcelamento;

        const cores = document.getElementById("produto-modal-cores");
        cores.replaceChildren();
        areaCores.hidden = produto.cores.length === 0;

        const tamanhos = document.getElementById("produto-modal-tamanhos");
        tamanhos.replaceChildren();
        areaTamanhos.hidden = produto.tamanhos.length === 0;

        function selecionarCor(cor, botaoSelecionado) {
            document.getElementById("produto-modal-cor-nome").textContent = `Cor: ${cor.nome}`;
            document.getElementById("produto-modal-descricao").textContent = cor.descricao || produto.descricao;
            cores.querySelectorAll("button").forEach((botao) => botao.setAttribute("aria-pressed", String(botao === botaoSelecionado)));
            mostrarImagens(cor.imagens);
        }

        produto.cores.forEach((cor, indice) => {
            const botao = document.createElement("button");
            botao.type = "button";
            const classesCor = {
                "#405A12": "bg-[#405A12]",
                "#492416": "bg-[#492416]",
                "#D8CBA5": "bg-[#D8CBA5]",
                "#E6342A": "bg-[#E6342A]",
                "#D8CECA": "bg-[#D8CECA]"
            };
            botao.className = `h-[30px] w-[30px] cursor-pointer rounded-[7px] border-2 border-transparent ${classesCor[cor.codigo] || "bg-[#D8CBA5]"} aria-[pressed=true]:outline-2 aria-[pressed=true]:outline-offset-2 aria-[pressed=true]:outline-[#8D4805]`;
            botao.setAttribute("aria-label", cor.nome);
            botao.setAttribute("aria-pressed", "false");
            botao.addEventListener("click", () => selecionarCor(cor, botao));
            cores.appendChild(botao);
            if (indice === 0) selecionarCor(cor, botao);
        });

        if (produto.cores.length === 0) {
            document.getElementById("produto-modal-cor-nome").textContent = "";
            document.getElementById("produto-modal-descricao").textContent = produto.descricao;
            mostrarImagens(produto.imagens);
        }

        produto.tamanhos.forEach((tamanho, indice) => {
            const botao = document.createElement("button");
            botao.type = "button";
            botao.className = "h-[30px] min-w-[34px] cursor-pointer rounded-md border border-[#D8CDBD] bg-transparent px-1.5 text-xs text-[#51392E] aria-[pressed=true]:bg-[#51392E] aria-[pressed=true]:text-white";
            botao.textContent = tamanho;
            botao.setAttribute("aria-pressed", String(indice === 0));
            botao.addEventListener("click", () => {
                tamanhos.querySelectorAll("button").forEach((item) => item.setAttribute("aria-pressed", String(item === botao)));
            });
            tamanhos.appendChild(botao);
        });
        return true;
    }

    function fecharModal() {
        modal.hidden = true;
        document.body.classList.remove("overflow-hidden");
        if (focoAnterior) focoAnterior.focus();
    }

    document.querySelectorAll("#produtos-lista [data-produto]").forEach((link) => {
        link.addEventListener("click", (evento) => {
            if (!preencherProduto(link.dataset.produto)) return;
            evento.preventDefault();
            focoAnterior = link;
            modal.hidden = false;
            document.body.classList.add("overflow-hidden");
            modal.querySelector("button[data-fechar-produto]").focus();
        });
    });

    modal.querySelectorAll("[data-fechar-produto]").forEach((elemento) => elemento.addEventListener("click", fecharModal));
    document.addEventListener("keydown", (evento) => {
        if (evento.key === "Escape" && !modal.hidden) fecharModal();
    });
})();
