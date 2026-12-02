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

<body class="bg-begeBranco">
    <header class = "w-full bg-terracota">
        <nav class = "mx-auto flex max-w-5xl items-center justify-center flex-wrap gap-x-6 gap-y-2 px-4 py-3">
        <a href="../index.php" class= "text-sm font-semibold text-white">Inicio</a>
        <a href="#promocoes" class= "text-sm font-semibold text-white">Promoções</a>
        <a href="#pedidos" class= "text-sm font-semibold text-white">Pedidos</a>
        <a href="login.php" class= "text-sm font-semibold text-white">Entrar/Cadastrar</a>
        </nav>
    </header>

    <section class ="mx-auto mt-6 h-32 w-[90%] max-w-5xl rounded-md bg-verde-musgo sm:h-48"></section>

    <div class="relative mx-auto -mt-4 flex w-[90%] max-w-5xl items-end gap-4">
        <div class= "h-16 w-16 shrink-0 border-2 border-white bg-verde-musgo">
        </div>
    </div>

    <?php foreach ($produtos as $produto): ?>
    <p><?=  e($produto['nome']) ?></p>
    <?php endforeach;      
    ?>
</body>

</html>