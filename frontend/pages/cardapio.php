<?php

declare(strict_types=1);
require_once __DIR__ . '/../../backend/config/bootstrap.php';
$produtoModel = new Produto($pdo);
$produtos = $produtoModel->disponiveis();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$carrinho = new Carrinho();
$avisoErro = get_flash('error');
$avisoSucesso = get_flash('success');
$categorias = [];
foreach ($produtos as $produto) {
    $categorias[$produto['categoria']][] = $produto;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio Kombi</title>
    <link rel="stylesheet" href="../assets/styles/app-output.css">
</head>

<body class="bg-bege-branco">
    <header class="w-full bg-marrom-cafe pb-20 sm:pb-20">

        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-center gap-x-24 gap-y-2 px-4 py-4">

            <a href="../index.php" aria-current="page"
                class="flex items-center gap-3 rounded-lg bg-white px-3 py-1 text-base font-bold text-marrom-cafe">
                <img src="../assets/images/inicio.png" alt="logo de início" class="h-5 w-5 object-contain">
                <span>Início</span>
            </a>
            <a href="#oferta" class="flex items-center gap-3 px-3 py-2 text-base font-bold  text-white">
                <img src="../assets/images/oferta.png" alt="logo de oferta" class="h-5 w-5 object-contain">
                <span>Oferta</span>
            </a>
            <a href="#pedidos" class="flex items-center gap-3 px-4 py-2.5 text-base font-bold text-white">
                <img src="../assets/images/sacola-mini.png" alt="logo de pedidos" class="h-5 w-5 object-contain">
                <span>Pedidos</span>
            </a>

        </nav>
    </header>

    <section class="relative mx-auto -mt-20 h-32 w-[90%] max-w-5xl overflow-hidden rounded-[10px] border-4 border-bege-branco bg-verde-musgo sm:h-48">
        <img src="../assets/images/fundo-kombi.png" alt="Image Kombi de" class="h-full w-full object-cover">
        <div class="absolute inset-0 bg-linear-to-b from-transparent to-black/40"></div>
    </section>

    <div class="relative pl-4 sm:pl-12 -mt-8 sm:-mt-10 mx-auto flex w-[90%] max-w-5xl items-end gap-10">
        <div class="h-16 w-16 shrink-0 border-5 border-bege-branco bg-verde-musgo sm:h-32 sm:w-32 rounded-md overflow-hidden">
            <img src="../assets/images/coffee-novo-natal.png" alt="Logo Kombi Coffee" class="h-full w-full object-contain">
        </div>
        <div class="pb-2 sm:pb-4 sm:-mb-2 flex flex-col gap-1 sm:gap-2">
            <h1 class="text-2xl sm:text-4xl whitespace-nowrap font-bold text-black">KOMBI Cardápio</h1>
            <div class="hidden sm:flex items-center gap-19">
                <p class="text-xs font-bold text-terracota">Fechado, abrimos amanhã às 9:00</p>
                <p class="text-sm text-gray-500">São Paulo - SP</p>
            </div>
        </div>
    </div>

    <div class="mx-auto mt-6 grid w-[90%] max-w-5xl grid-cols-1 gap-4 lg:grid-cols-3">
        <main class="min-w-0 lg:col-span-2">
            <input type="search" placeholder="Busque por um produto" class="mb-4 w-full rounded-md border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 placeholder:text-gray-400 focus:border-marrom-cafe focus:outline-none sm:w-56">
            <h2 class="text-xl font-bold">Destaques</h2>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <?php foreach (array_slice($produtos, 0, 3) as $produto): ?>
                    <div class="overflow-hidden rounded-md bg-white shadow-sm">

                        <div class="aspect-[4/3] w-full bg-gray-200">
                            <?php if (!empty($produto['imagem'])): ?>
                                <img src="../<?= e($produto['imagem']) ?>" alt="<?= e($produto['nome']) ?>" class="h-full w-full object-cover">
                            <?php endif; ?>
                        </div>

                        <div class="p-3">
                            <h3 class="text-sm font-bold"><?= e($produto['nome']) ?></h3>
                            <p class="text-xs text-gray-500"><?= e($produto['descricao']) ?></p>
                            <p class="mt-2 text-sm">A partir de R$ <?= number_format((float) $produto['preco_venda'], 2, ',', '.') ?></p>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        </main>
        <aside class="flex min-w-0 flex-col gap-3 lg:-mt-22">
            <div class="rounded-md border border-gray-200 bg-white p-3 shadow-sm">
                <div class="flex items-center gap-2">
                    <img src="../assets/images/presente.png" alt="ícone de presente" class="h-9 w-9 shrink-0 object-contain">
                    <h2 class="text-sm font-bold text-gray-900">Programa de Fidelidade Cashback 🤑</h2>
                </div>
                <p class="mt-2 text-sm text-gray-700">Receba <strong>5% de cashback</strong> em cada pedido e use o saldo como desconto nas próximas compras.</p>
                <p class="mt-2 text-sm text-gray-700">Cada saldo tem validade de <strong>30</strong> dias</p>
            </div>

            <div class="overflow-hidden rounded-md border border-gray-200 bg-white shadow-sm">
                <div class="flex min-h-80 flex-col items-center justify-center gap-3 bg-gray-50 text-gray-400">
                    <img src="../assets/images/sacola.png" alt="image-sacola" class="h-10 w-10 object-contain">
                    <h2 class="font-bold">Sacola vazia</h2>
                </div>
                <div class="border-t border-gray-200 p-4">
                    <button type="button" disabled class="w-full rounded-md bg-terracota/50 px-4 py-3 text-sm font-semibold text-white">Continuar
                    </button>
                </div>
            </div>

        </aside>
    </div>

</body>

</html>