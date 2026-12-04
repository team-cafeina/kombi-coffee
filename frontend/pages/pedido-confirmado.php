<?php

declare(strict_types=1);

require_once __DIR__ . '/../../backend/config/bootstrap.php';

$carrinho = new Carrinho();

$pedidoId = (int) ($_SESSION['ultimo_pedido'] ?? 0);

if ($pedidoId <= 0) {
    redirect('cardapio.php');
}

unset($_SESSION['ultimo_pedido']);

$pedidoModel = new Pedido($pdo);
$pedido = $pedidoModel->find($pedidoId);

if ($pedido === null) {
    redirect('cardapio.php');
}

$pageTitle = 'Pedido finalizado';

require __DIR__ . '/partials/loja-inicio.php';
?>

<section
    class="d-flex align-items-center justify-content-center text-center"
    style="min-height: 65vh; background-color: #F8F8D9; padding: 32px 16px;">
    <div
        class="bg-white rounded-4 shadow-sm p-4 p-md-5"
        style="width: 100%; max-width: 640px;">
        <img
            src="../assets/images/coffee-novo-natal.png"
            alt="Logo da KOMBI Coffee"
            style="width: 120px; height: 120px; object-fit: contain;">

        <div
            class="mx-auto my-3 d-flex align-items-center justify-content-center rounded-circle"
            style="width: 56px; height: 56px; background-color: #84915B; color: white; font-size: 30px;"
            aria-hidden="true">
            ✓
        </div>

        <h1 class="mb-3" style="color: #8D4805;">
            Pedido finalizado!
        </h1>

        <p class="mb-2" style="color: #5f5f5f;">
            Obrigado, <?= e($pedido['cliente']) ?>. Recebemos seu pedido.
        </p>

        <p class="mb-4" style="color: #5f5f5f;">
            Número do pedido:
            <strong style="color: #8D4805;">#<?= (int) $pedido['id'] ?></strong>
        </p>

        <a
            href="cardapio.php"
            class="btn text-white px-4 py-2"
            style="background-color: #E35336; border-radius: 999px;">
            Voltar ao cardápio
        </a>
    </div>
</section>

<?php require __DIR__ . '/partials/loja-fim.php'; ?>