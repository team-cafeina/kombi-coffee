<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');

$user = $auth->user();
$produtoModel = new Produto($pdo);
$produtos = $produtoModel->all();
$categorias = $produtoModel->categorias();
$estoqueBaixo = $produtoModel->lowStock();
$success = get_flash('success');
$error = get_flash('error');

$pageTitle = 'Painel';
$pedidosRecentes = array_slice((new Pedido($pdo))->listar(), 0, 5);
$classesStatusPedido = [
    'recebido' => 'k-badge-info',
    'em_preparo' => 'k-badge-warn',
    'pronto' => 'k-badge-ok',
    'entregue' => 'k-badge-neutral',
    'cancelado' => 'k-badge-danger',
];

$activeMenu = 'dashboard';
$pageTitle = 'Dashboard';
$pageSubtitle = 'Bem-vindo(a), ' . $user['name'] . '!';
$headerActions = [
    ['label' => 'Ver estoque', 'href' => 'estoque.php', 'variant' => 'outline'],
    ['label' => '+ Novo produto', 'href' => 'produto-form.php'],
];
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<?php require __DIR__ . '/partials/admin-alertas.php'; ?>

<section class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
    <div class="k-card flex items-center gap-4 p-5">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-kombi-moss">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/>
                <path stroke-linejoin="round" d="M3 7.5 12 12l9-4.5M12 12v9M7.5 5.25l9 4.5"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-700">Produtos cadastrados</p>
            <p class="mt-1 text-3xl font-semibold text-gray-600"><?= count($produtos) ?></p>
        </div>
    </div>

    <div class="k-card flex items-center gap-4 p-5">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-400">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a2 2 0 0 1 1.41.59l7 7a2 2 0 0 1 0 2.82l-7 7a2 2 0 0 1-2.82 0l-7-7A2 2 0 0 1 3 12V7a4 4 0 0 1 4-4Z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-700">Categorias</p>
            <p class="mt-1 text-3xl font-semibold text-emerald-400"><?= count($categorias) ?></p>
        </div>
    </div>

    <div class="k-card flex items-center gap-4 p-5 sm:col-span-2 xl:col-span-1">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-400">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-700">Itens com estoque baixo</p>
            <p class="mt-1 text-3xl font-semibold text-amber-400"><?= count($estoqueBaixo) ?></p>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
    <section class="k-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-800">Produtos com estoque baixo</h2>
            <a href="estoque.php?status=alerta" class="text-xs font-medium text-kombi-moss hover:underline">Ver no estoque</a>
        </div>
        <div class="overflow-x-auto">
            <table class="k-table">
                <thead>
                    <tr>
                        <th class="!text-left">Produto</th>
                        <th>Quantidade</th>
                        <th>Estoque mínimo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($estoqueBaixo === []): ?>
                        <tr>
                            <td colspan="3" class="!py-10 text-gray-500">Nenhum produto com estoque baixo.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($estoqueBaixo as $produto): ?>
                            <tr>
                                <td class="!text-left font-medium text-gray-800"><?= e($produto['nome']) ?></td>
                                <td><span class="k-badge <?= (int) $produto['estoque'] === 0 ? 'k-badge-danger' : 'k-badge-warn' ?>"><?= (int) $produto['estoque'] ?></span></td>
                                <td><?= (int) $produto['estoque_minimo'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="k-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-800">Últimos pedidos</h2>
            <a href="pedidos.php" class="text-xs font-medium text-kombi-moss hover:underline">Ver todos</a>
        </div>
        <div class="overflow-x-auto">
            <table class="k-table">
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th class="!text-left">Cliente</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pedidosRecentes === []): ?>
                        <tr>
                            <td colspan="4" class="!py-10 text-gray-500">Nenhum pedido registrado ainda.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pedidosRecentes as $pedido): ?>
                            <tr>
                                <td><a href="pedido-detalhe.php?id=<?= (int) $pedido['id'] ?>" class="font-medium text-kombi-moss hover:underline">#<?= (int) $pedido['id'] ?></a></td>
                                <td class="!text-left"><?= e($pedido['cliente']) ?></td>
                                <td class="whitespace-nowrap">R$ <?= number_format((float) $pedido['total'], 2, ',', '.') ?></td>
                                <td>
                                    <span class="k-badge <?= $classesStatusPedido[$pedido['status']] ?? 'k-badge-neutral' ?>">
                                        <?= e(Pedido::STATUS[$pedido['status']] ?? $pedido['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php require __DIR__ . '/partials/admin-layout-fim.php'; ?>
