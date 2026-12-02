<?php

declare(strict_types=1);
require_once __DIR__ . '/../../backend/config/bootstrap.php';
$produtoModel = new Produto($pdo);
$produtos = $produtoModel->disponiveis();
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
    <header class="w-full bg-terracota pb-20 sm:pb-20">
        <nav class="mx-auto flex max-w-5xl items-center justify-center flex-wrap gap-x-6 gap-y-2 px-4 py-5">
            <a href="../index.php" class="text-base font-semibold  rounded-md bg-white px-3 py-1 text-terracota">Inicio</a>
            <a href="#promocoes" class="text-base font-semibold text-white">Promoções</a>
            <a href="#pedidos" class="text-base font-semibold text-white">Pedidos</a>
            <a href="login.php" class="text-base font-semibold text-white">Entrar/Cadastrar</a>
        </nav>
    </header>

    <section class="mx-auto -mt-20 h-32 w-[90%] max-w-5xl rounded-[10px] bg-verde-musgo sm:h-48 bg-linear-to-b from-verde-musgo to-black/40 border-4 border-bege-branco"></section>

    <div class="pl-4 sm:pl-12 -mt-8 sm:-mt-6 mx-auto flex w-[90%] max-w-5xl items-end gap-4">
        <div class="h-16 w-16 shrink-0 border-5 border-bege-branco bg-terracota sm:h-24 sm:w-24 rounded-md overflow-hidden">
            <img src="../assets/images/kombi-logo.png" alt="Logo Kombi Coffee" class="h-full w-full object-contain">
        </div>
        <div class="pb-2 sm:pb-0 sm:-mb-1 felx flex-col gap-1 sm:gap-2">
            <h1 class="text-2xl sm:text-4xl whitespace-nowrap font-bold text-black">KOMBI Coffee</h1>
            <div class="hidden sm:flex gap-3">
                <p class="text-sm font-bold text-terracota">Fechado, abrimos amanhã às 9:00</p>
                <p class="text-xs text-gray-500">São Paulo - SP</p>
            </div>
            <p class="hidden sm:block text-xs font-bold text-black">Mais informações</p>
        </div>
    </div>

  <main class="mx-auto mt-6 w-[90%] max-w-5xl">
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

</body>

</html>