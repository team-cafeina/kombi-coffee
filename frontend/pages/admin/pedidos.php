<?php

declare(strict_types=1);

/** Lista de pedidos no painel administrativo. */

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');
$user = $auth->user();

$pedidos = (new Pedido($pdo))->listar();
$success = get_flash('success');
$error = get_flash('error');

$classes = [
    'recebido' => 'k-badge-info',
    'em_preparo' => 'k-badge-warn',
    'pronto' => 'k-badge-ok',
    'entregue' => 'k-badge-neutral',
    'cancelado' => 'k-badge-danger',
];

$pageTitle = 'Pedidos';
$activeMenu = 'pedidos';
$pageSubtitle = 'Pedidos feitos pelo cardápio digital.';
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<?php require __DIR__ . '/partials/admin-alertas.php'; ?>

<section class="k-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="k-table">
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th class="!text-left">Cliente</th>
                    <th>Telefone</th>
                    <th>Data</th>
                    <th>Itens</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($pedidos === []): ?>
                    <tr>
                        <td colspan="8" class="!py-10 text-gray-500">Nenhum pedido registrado ainda.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <td class="font-semibold text-gray-800">#<?= (int) $pedido['id'] ?></td>
                            <td class="!text-left font-medium text-gray-800"><?= e($pedido['cliente']) ?></td>
                            <td class="whitespace-nowrap"><?= e($pedido['telefone']) ?></td>
                            <td class="whitespace-nowrap text-xs"><?= date('d/m/Y H:i', strtotime((string) $pedido['created_at'])) ?></td>
                            <td><?= (int) $pedido['total_itens'] ?></td>
                            <td class="whitespace-nowrap font-medium text-gray-800">R$ <?= number_format((float) $pedido['total'], 2, ',', '.') ?></td>
                            <td>
                                <span class="k-badge <?= $classes[$pedido['status']] ?? 'k-badge-neutral' ?>">
                                    <?= e(Pedido::STATUS[$pedido['status']] ?? $pedido['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="pedido-detalhe.php?id=<?= (int) $pedido['id'] ?>" class="k-icon-btn" title="Ver pedido" aria-label="Ver pedido #<?= (int) $pedido['id'] ?>">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/partials/admin-layout-fim.php'; ?>
