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
</head>

<body>
    <?php foreach ($produtos as $produto): ?>
    <p><?=  e($produto['nome']) ?></p>
    <?php endforeach;      
    ?>
</body>

</html>