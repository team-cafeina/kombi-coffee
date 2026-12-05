<?php

declare(strict_types=1);
require_once __DIR__ . '/../../backend/config/bootstrap.php';
$produtoModel = new Produto($pdo);
$produtos = $produtoModel->disponiveis();

$bebidas = [];
$comidas = [];

// Produtos do "Especial de Natal": já têm cards próprios no topo da página.
$idsEspecialNatal = [11, 12, 13];

foreach ($produtos as $produto) {
    if (in_array((int) $produto['id'], $idsEspecialNatal, true)) {
        continue;
    }

    if (in_array($produto['categoria'], ['Bebidas Frias', 'Cafés'], true)) {
        $bebidas[] = $produto;
    } else {
        $comidas[] = $produto;
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$carrinho = new Carrinho();
$quantidadeNaSacola = $carrinho->quantidadeItens();
$itensSacola = [];
$totalSacola = 0.0;

foreach ($carrinho->itens() as $produtoId => $quantidade) {
    $produtoSacola = $produtoModel->find((int) $produtoId);

    if ($produtoSacola === null || $produtoSacola['status'] !== 'disponivel') {
        continue;
    }

    $subtotal = (float) $produtoSacola['preco_venda'] * (int) $quantidade;

    $itensSacola[] = [
        'nome' => $produtoSacola['nome'],
        'quantidade' => (int) $quantidade,
        'subtotal' => $subtotal,
    ];

    $totalSacola += $subtotal;
}
$avisoErro = get_flash('error');
$avisoSucesso = get_flash('success');
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio Kombi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/styles/app-output.css">

    <!-- Layout responsivo do cardápio (independe do CSS compilado). -->
    <style>
        /* Especial de Natal: carrossel no celular, 3 colunas a partir do tablet. */
        .cardapio-natal {
            display: grid;
            gap: 16px;
        }

        .cardapio-natal-cards {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding-bottom: 6px;
            scroll-snap-type: x mandatory;
        }

        .cardapio-natal-cards > * {
            flex: 0 0 72%;
            scroll-snap-align: start;
        }

        #modal-produto {
            max-height: 90vh;
            overflow-y: auto;
        }

        /* Abaixo de 1024px o cashback fica em cima da busca: tira a sobreposição. */
        @media (max-width: 1023px) {
            .cardapio-conteudo {
                margin-top: 16px;
            }
        }

        @media (max-width: 639px) {
            #modal-produto-imagem {
                height: 200px;
            }

            #modal-produto-preco {
                margin-top: 24px;
            }
        }

        @media (min-width: 640px) {
            .cardapio-natal-cards {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                overflow: visible;
                padding-bottom: 0;
            }

            .cardapio-natal-cards > * {
                flex: none;
            }
        }

        /* Computador: sacola fixa numa coluna de 320px à direita. */
        @media (min-width: 1024px) {
            .cardapio-natal {
                grid-template-columns: minmax(0, 1fr) 320px;
                gap: 24px;
                align-items: start;
            }

            #menu-catalogo {
                width: calc(100% - 344px);
            }
        }
    </style>
</head>

<body class="bg-bege-branco font-[family-name:'Rubik',_sans-serif]">
    <header class="w-full bg-marrom-cafe pb-20 sm:pb-20">

        <!--  Navegação principal do cardápio -->

        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-center gap-x-24 gap-y-2 px-4 py-4">

            <a href="../index.php" aria-current="page"
                class="group flex items-center gap-3 rounded-lg bg-white px-3 py-1 text-base font-bold text-marrom-cafe transition duration-200 ease-out hover:-translate-y-2">
                <img src="../assets/images/inicio.png" alt="logo de início" class="h-5 w-5 object-contain transition-transform duration-200 group-hover:scale-110">
                <span>Início</span>
            </a>
            <a href="#ofertas" class="group flex items-center gap-3 px-3 py-2 text-base font-bold  text-white transition duration-200 ease-out hover:-translate-y-2">
                <img src="../assets/images/oferta.png" alt="logo de oferta" class="h-5 w-5 object-contain transition-transform duration-200 group-hover:scale-110">
                <span>Ofertas</span>
            </a>

        </nav>
    </header>

    <!-- Banner visual da loja -->

    <section class="relative mx-auto -mt-20 h-32 w-[90%] max-w-5xl overflow-hidden rounded-[10px] border-4 border-bege-branco bg-verde-musgo sm:h-48">
        <img src="../assets/images/fundo-kombi.png" alt="Image Kombi de" class="h-full w-full object-cover">
        <div class="absolute inset-0 bg-linear-to-b from-transparent to-black/40"></div>
    </section>

    <!-- Identificação da loja e programa de cashback -->

    <div class="relative mx-auto -mt-8 grid w-[90%] max-w-5xl grid-cols-1 items-start gap-4 sm:-mt-10 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-6">
        <div class="flex items-end gap-4 pl-4 sm:gap-10 sm:pl-12">
            <div class="group h-16 w-16 shrink-0 overflow-hidden rounded-md border-5 border-bege-branco bg-verde-musgo sm:h-32 sm:w-32">
                <img src="../assets/images/coffee-novo-natal.png" alt="Logo Kombi Coffee" class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-110">
            </div>

            <div class="flex flex-col gap-1 pb-2 sm:-mb-2 sm:gap-2 sm:pb-4">
                <h1 class="whitespace-nowrap text-2xl font-bold text-black sm:text-4xl">KOMBI Cardápio</h1>
                <div class="hidden items-center gap-19 sm:flex">
                    <p class="text-xs font-bold text-terracota">Fechado, abrimos amanhã às 9:00</p>
                    <p class="text-sm text-gray-500">São Paulo - SP</p>
                </div>
            </div>
        </div>

        <!-- Programa de Fidelidade Cashback -->

        <aside class="w-full max-w-sm rounded-md border border-gray-200 bg-white p-3 shadow-sm lg:mt-10 lg:max-w-none">
            <div class="flex items-center gap-2">
                <img src="../assets/images/presente.png" alt="Ícone de presente" class="h-9 w-9 shrink-0 object-contain">
                <h2 class="text-sm font-bold text-gray-900">Programa de Fidelidade Cashback 🤑</h2>
            </div>
            <p class="mt-2 text-sm text-gray-700">Receba <strong>5% de cashback</strong> em cada pedido e use o saldo como desconto nas próximas compras.</p>
            <p class="mt-2 text-sm text-gray-700">Cada saldo tem validade de <strong>30</strong> dias.</p>
        </aside>
    </div>

    <!-- Área principal: busca, avisos e produtos -->

    <div class="cardapio-conteudo relative z-10 mx-auto mb-4 -mt-10 w-[90%] max-w-5xl rounded-md">
        <main class="min-w-0">
            <input type="search" id="busca-produto" placeholder="Busque por um produto" class="mb-4 w-full rounded-md border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 placeholder:text-gray-400 focus:border-marrom-cafe focus:outline-none sm:w-56">
            <?php if ($avisoErro !== null): ?>
                <div role="alert" style="margin: 8px 0 16px; padding: 12px 16px; border: 1px solid #f5c2c7; border-radius: 8px; background: #f8d7da; color: #842029;">
                    <?= e($avisoErro) ?>
                </div>
            <?php elseif ($avisoSucesso !== null): ?>
                <div role="status" style="margin: 8px 0 16px; padding: 12px 16px; border: 1px solid #badbcc; border-radius: 8px; background: #d1e7dd; color: #0f5132;">
                    <?= e($avisoSucesso) ?>
                </div>
            <?php endif; ?>

            <!-- Produtos em destaque: Especial de Natal -->

            <section class="-mt-1">
                <h2 class="text-xl font-bold text-terracota">Especial de Natal</h2>
                <div class="cardapio-natal mt-2">
                    <div class="cardapio-natal-cards">


                        <!--Primeiro card - Torta de Morango  -->

                        <div class="flex flex-col rounded-md border border-gray-200 bg-white p-1.5 shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md"
                            role=" button"
                            tabindex="0"
                            data-produto-modal
                            data-produto-id="11"
                            data-nome=" KOMBI Strawberry Pie"
                            data-descricao="Torta de morango natalina"
                            data-preco="90,00"
                            data-imagem="../assets/images/tortagg.png">
                            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-md bg-gray-200">
                                <img src="../assets/images/tortagg.png" alt="KOMBI Strawberry Pie" class="h-full w-full object-cover">
                                <img src="../assets/images/presente.png" alt="" class="absolute right-2 top-2 h-6 w-6">
                            </div>
                            <div class="flex flex-1 flex-col px-1.5 pb-1.5">
                                <h3 class="mt-2 text-sm font-medium text-gray-800">KOMBI Strawberry Pie</h3>
                                <p class="mt-2 text-xs text-gray-500">Torta de morango natalina</p>
                                <p class="mt-auto pt-4 text-sm text-gray-900">R$ 90,00</p>
                            </div>
                        </div>

                        <!--Segundo card - Avelã Caramelo Latte  -->

                        <div class="flex flex-col rounded-md border border-gray-200 bg-white p-1.5 shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md"
                            role=" button"
                            tabindex="0"
                            data-produto-modal
                            data-produto-id="12"
                            data-nome="Avelã Caramelo Latte"
                            data-descricao="Latte de caramelo com extrato de avelã"
                            data-preco="de R$19,90 por R$15,90"
                            data-imagem="../assets/images/avelazao.png">
                            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-md bg-gray-200">
                                <img src="../assets/images/avelazao.png" alt="Avelã Caramelo Latte" class="h-full w-full object-cover">
                                <span class="absolute bottom-2 right-2 rounded-sm bg-emerald-500 px-1.5 py-0.5 text-[10px] font-bold text-white">-20%</span>
                            </div>
                            <div class="flex flex-1 flex-col px-1.5 pb-1.5">
                                <h3 class="mt-2 text-sm font-medium text-gray-800">Avelã Caramelo Latte</h3>
                                <p class="mt-2 text-xs text-gray-500">Latte de caramelo com extrato de avelã</p>
                                <p class="mt-auto pt-4 text-sm">
                                    <span class="font-medium text-emerald-600">R$ 15,90</span>
                                    <span class="text-xs text-gray-400 line-through">R$ 19,90</span>
                                </p>
                            </div>
                        </div>

                        <!-- Terceiro card - Cesta de Natal KOMBI -->

                        <div class="flex flex-col rounded-md border border-gray-200 bg-white p-1.5 shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md"
                            role="button"
                            tabindex="0"
                            data-produto-modal
                            data-produto-id="13"
                            data-nome="Cesta de Natal KOMBI"
                            data-descricao="10 cookies artesanais, uma caneca exclusiva e uma pelúcia natalina do mascote KOMBI."
                            data-preco="249,90"
                            data-imagem="../assets/images/cesta-pelucia.jpg">
                            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-md bg-gray-200">
                                <img
                                    src="../assets/images/cesta-pelucia.jpg"
                                    alt="Cesta de Natal KOMBI com cookies, caneca e pelúcia do mascote"
                                    class="h-full w-full object-cover">
                                <img src="../assets/images/presente.png" alt="" class="absolute right-2 top-2 h-6 w-6">
                            </div>

                            <div class="flex flex-1 flex-col px-1.5 pb-1.5">
                                <div>
                                    <h3 class="mt-2 text-sm font-medium text-gray-800">Cesta de Natal KOMBI</h3>
                                </div>

                                <p class="mt-2 text-xs text-gray-500">
                                    10 cookies artesanais, uma caneca exclusiva e uma pelúcia natalina do mascote KOMBI.
                                </p>
                                <p class="mt-auto pt-4 text-sm text-gray-900">R$ 249,90</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sacola: itens selecionados e acesso ao checkout -->

                    <aside class="overflow-hidden rounded-md border border-gray-200 bg-white shadow-sm">
                        <div class="flex flex-col items-center justify-center gap-2 bg-gray-50 text-gray-400"
                            style="min-height: 140px;">
                            <img src="../assets/images/sacola.png"
                                alt="Sacola de compras"
                                class="h-12 w-12 object-contain">
                            <h2 class="font-bold">
                                <?= $quantidadeNaSacola === 0
                                    ? 'Sacola vazia'
                                    : $quantidadeNaSacola . ($quantidadeNaSacola === 1 ? ' item na sacola' : ' itens na sacola') ?>
                            </h2>
                        </div>

                        <?php if ($itensSacola !== []): ?>
                            <div style="max-height:160px; overflow-y:auto; padding:12px;">
                                <?php foreach ($itensSacola as $item): ?>
                                    <p style="padding:6px 0; border-bottom:1px solid #e5e7eb; font-size:14px;">
                                        <?= e($item['nome']) ?>
                                        <span style="color:#6b7280; font-size:13px;">
                                            × <?= (int) $item['quantidade'] ?>
                                        </span>
                                    </p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="border-t border-gray-200 p-2">
                            <?php if ($itensSacola !== []): ?>
                                <a href="checkout.php"
                                    class="block w-full rounded-md px-4 py-2 text-center text-sm font-semibold text-white"
                                    style="background-color:#e35336;">
                                    Enviar
                                </a>
                            <?php else: ?>
                                <button type="button" disabled
                                    class="w-full rounded-md px-4 py-2 text-sm font-semibold text-white"
                                    style="background-color:#e79a8f;">
                                    Enviar
                                </button>
                            <?php endif; ?>
                        </div>
                    </aside>
                </div>
            </section>

            <!-- Oferta promocional -->

            <section id="ofertas" class="mt-6">
                <h2 class="text-xl font-bold text-verde-musgo">Oferta!</h2>

                <article class="mt-2 flex min-h-[138px] w-full max-w-[395px] items-stretch gap-2 rounded-lg border border-gray-200 bg-white p-2 shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md"
                    role=" button"
                    tabindex="0"
                    data-produto-modal
                    data-produto-id="14"
                    data-nome="Christmas Breakfast"
                    data-descricao="2 cappuccinos, 1 torta de frango e um cookie"
                    data-preco="de R$90,00 por R$75,00"
                    data-imagem="../assets/images/cafezao.png">
                    <div class="flex min-w-0 flex-1 flex-col">
                        <h3 class="text-sm font-semibold text-gray-700">Christmas Breakfast</h3>

                        <p class="mt-2 text-xs text-gray-500">
                            2 cappuccinos, 1 torta de frango e um cookie
                        </p>

                        <div class="mt-auto flex flex-col">
                            <span class="text-xs text-red-600 line-through">R$ 90,00</span>
                            <span class="text-sm text-emerald-600">R$ 75,00</span>
                        </div>
                    </div>

                    <div class="relative w-36 shrink-0 overflow-hidden rounded-md">
                        <img src="../assets/images/image-oferta.png"
                            alt="Café da manhã de Natal"
                            class="h-full w-full object-cover">

                        <img src="../assets/images/presente.png"
                            alt=""
                            class="absolute right-1 top-1 z-10 h-5 w-5 object-contain">
                    </div>
                </article>
            </section>

            <!-- Coluna de bebidas -->

            <section id="menu-catalogo" class="mt-6">
                <h2 class="text-xl font-bold text-terracota">KOMBI Menu</h2>
                <div class="mt-3 grid grid-cols-1 gap-4 lg:grid-cols-2">

                    <div class="flex flex-col gap-3">
                        <?php foreach ($bebidas as $produto): ?>
                            <div
                                role="button"
                                tabindex="0"
                                data-produto-modal
                                data-produto-id="<?= (int) $produto['id'] ?>"
                                data-nome="<?= e($produto['nome']) ?>"
                                data-descricao="<?= e($produto['descricao'] ?? '') ?>"
                                data-preco="R$ <?= number_format((float) $produto['preco_venda'], 2, ',', '.') ?>"
                                data-imagem="../<?= e($produto['imagem'] ?? '') ?>"
                                class="flex h-28 cursor-pointer items-center gap-3 overflow-hidden rounded-md border border-gray-200 bg-white p-2 shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md focus-visible:outline-2">

                                <div class="flex min-w-0 flex-1 flex-col justify-between self-stretch">
                                    <h3 class="truncate text-sm font-medium text-gray-800"><?= e($produto['nome']) ?></h3>
                                    <p class="line-clamp-2 text-xs text-gray-500"><?= e($produto['descricao'] ?? '') ?></p>
                                    <p class="text-sm text-gray-900">
                                        R$ <?= number_format((float) $produto['preco_venda'], 2, ',', '.') ?>
                                    </p>

                                </div>

                                <div class="relative h-20 w-24 shrink-0 overflow-hidden rounded-md bg-white">
                                    <?php if (!empty($produto['imagem'])): ?>
                                        <img src="../<?= e($produto['imagem']) ?>"
                                            alt="<?= e($produto['nome']) ?>"
                                            class="h-full w-full object-contain">
                                    <?php endif; ?>
                                    <img src="../assets/images/presente.png" alt=""
                                        class="absolute right-1 top-1 z-10 h-5 w-5 object-contain">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Coluna de comidas -->

                    <div class="flex flex-col gap-3">
                        <?php foreach ($comidas as $produto): ?>
                            <div
                                role="button"
                                tabindex="0"
                                data-produto-modal
                                data-produto-id="<?= (int) $produto['id'] ?>"
                                data-nome="<?= e($produto['nome']) ?>"
                                data-descricao="<?= e($produto['descricao'] ?? '') ?>"
                                data-preco="R$ <?= number_format((float) $produto['preco_venda'], 2, ',', '.') ?>"
                                data-imagem="../<?= e($produto['imagem'] ?? '') ?>"
                                class="flex h-28 cursor-pointer items-center gap-3 overflow-hidden rounded-md border border-gray-200 bg-white p-2 shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md focus-visible:outline-2">

                                <div class="flex min-w-0 flex-1 flex-col justify-between self-stretch">
                                    <h3 class="truncate text-sm font-medium text-gray-800"><?= e($produto['nome']) ?></h3>
                                    <p class="text-xs line-clamp-2 text-gray-500"><?= e($produto['descricao'] ?? '') ?></p>
                                    <p class="text-sm text-gray-900">
                                        R$ <?= number_format((float) $produto['preco_venda'], 2, ',', '.') ?>
                                    </p>

                                </div>

                                <div class="relative h-20 w-24 shrink-0 overflow-hidden rounded-md bg-white">
                                    <?php if (!empty($produto['imagem'])): ?>
                                        <img src="../<?= e($produto['imagem']) ?>"
                                            alt="<?= e($produto['nome']) ?>"
                                            class="h-full w-full object-contain">
                                    <?php endif; ?>
                                    <img src="../assets/images/presente.png" alt=""
                                        class="absolute right-1 top-1 z-10 h-5 w-5 object-contain">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal de detalhes e adição do produto à sacola -->

    <dialog id="modal-produto"
        class="m-auto w-[90%] max-w-3xl overflow-hidden rounded-2xl border-0 bg-white p-0 shadow-xl backdrop:bg-black/60">

        <div class="relative grid grid-cols-1 sm:grid-cols-2">
            <form method="dialog" class="absolute right-3 top-3 z-10">
                <button type="submit" aria-label="Fechar"
                    class="rounded-full bg-white px-3 py-1 text-2xl text-gray-700 shadow">
                    &times;
                </button>
            </form>

            <img id="modal-produto-imagem" alt=""
                class="h-64 w-full bg-gray-50 object-contain sm:h-full">
            <div class="flex flex-col p-6">
                <h2 id="modal-produto-nome" class="text-2xl font-bold text-gray-900"></h2>
                <p id="modal-produto-descricao" class="mt-4 text-base text-gray-600"></p>
                <p id="modal-produto-preco" class="mt-20 text-xl font-semibold text-gray-900"></p>

                <form id="modal-form-adicionar" method="post" action="carrinho-adicionar.php" hidden>
                    <input id="modal-produto-id" type="hidden" name="produto_id">
                    <input type="hidden" name="quantidade" value="1">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                    <button type="submit"
                        style="margin-top:24px; border:0; border-radius:9999px; background:#e35336; color:white; padding:10px 28px; font-size:16px; font-weight:600; cursor:pointer;">
                        Eu quero!
                    </button>
                </form>
            </div>
    </dialog>

    <!-- Rodapé do cardápio -->

    <footer class="mt-20 w-full bg-marrom-cafe px-4 py-4 text-white">
        <p class="text-xs">
            team cafeína @ 2026 - Centro Universitário Senac Santo Amaro
        </p>
    </footer>

    <!-- Scripts de busca, modal e rolagem suave -->

    <script>
        const modalProduto = document.getElementById('modal-produto');
        const imagemModal = document.getElementById('modal-produto-imagem');
        const nomeModal = document.getElementById('modal-produto-nome');
        const descricaoModal = document.getElementById('modal-produto-descricao');
        const precoModal = document.getElementById('modal-produto-preco');

        const campoBuscaProduto = document.getElementById('busca-produto');
        const cardsProdutos = document.querySelectorAll('[data-produto-modal]');
        const formularioAdicionar = document.getElementById('modal-form-adicionar');
        const idProdutoModal = document.getElementById('modal-produto-id');

        campoBuscaProduto.addEventListener('input', () => {
            const termo = campoBuscaProduto.value.trim().toLowerCase();

            cardsProdutos.forEach((card) => {
                const textoCard = card.textContent.toLowerCase();
                card.style.display = textoCard.includes(termo) ? '' : 'none';
            });
        });

        document.querySelectorAll('[data-produto-modal]').forEach((card) => {
            const abrirModal = () => {
                idProdutoModal.value = card.dataset.produtoId || '';
                formularioAdicionar.hidden = !card.dataset.produtoId;
                nomeModal.textContent = card.dataset.nome;
                descricaoModal.textContent = card.dataset.descricao;
                precoModal.textContent = card.dataset.preco;
                imagemModal.src = card.dataset.imagem;
                imagemModal.alt = `Imagem de ${card.dataset.nome}`;

                modalProduto.showModal();
            };

            card.addEventListener('click', abrirModal);

            card.addEventListener('keydown', (evento) => {
                if (evento.key === 'Enter' || evento.key === ' ') {
                    evento.preventDefault();
                    abrirModal();
                }
            });
        });

        modalProduto.addEventListener('click', (evento) => {
            if (evento.target === modalProduto) {
                modalProduto.close();
            }
        });
        const linkOferta = document.querySelector('a[href="#ofertas"]');
        const secaoOferta = document.getElementById('ofertas');

        if (linkOferta && secaoOferta) {
            linkOferta.addEventListener('click', (evento) => {
                evento.preventDefault();

                const inicio = window.scrollY;
                const destino = secaoOferta.getBoundingClientRect().top + inicio;
                const duracao = 1200;
                const inicioAnimacao = performance.now();

                function rolar(agora) {
                    const progresso = Math.min(
                        (agora - inicioAnimacao) / duracao,
                        1
                    );
                    const suavizado = 1 - Math.pow(1 - progresso, 3);

                    window.scrollTo(0, inicio + (destino - inicio) * suavizado);

                    if (progresso < 1) {
                        requestAnimationFrame(rolar);
                    }
                }
                requestAnimationFrame(rolar);
            });
        }
    </script>
</body>

</html>