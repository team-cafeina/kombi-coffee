<?php

declare(strict_types=1);

/** Detalhe de um pedido e alteração de status. */

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');
$user = $auth->user();

$pedidoId = (int) (filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
$pedidoModel = new Pedido($pdo);
$pedido = $pedidoModel->find($pedidoId);

if ($pedido === null) {
    flash('error', 'Pedido não encontrado.');
    redirect('pedidos.php');
}

$itens = $pedidoModel->itens($pedidoId);
$success = get_flash('success');
$error = get_flash('error');

$pageTitle = 'Pedido #' . $pedidoId;
$activeMenu = 'pedidos';
$breadcrumb = [['label' => 'Pedidos', 'href' => 'pedidos.php'], ['label' => $pageTitle]];
$pageSubtitle = 'Feito em ' . date('d/m/Y H:i', strtotime((string) $pedido['created_at']));
$headerActions = [['label' => '← Todos os pedidos', 'href' => 'pedidos.php', 'variant' => 'outline']];
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<?php require __DIR__ . '/partials/admin-alertas.php'; ?>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <section class="k-card overflow-hidden lg:col-span-2">
        <div class="border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-800">Itens do pedido</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="k-table">
                <thead>
                    <tr>
                        <th class="!text-left">Produto</th>
                        <th>SKU</th>
                        <th>Qtd.</th>
                        <th>Preço unitário</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itens as $item): ?>
                        <tr>
                            <td class="!text-left font-medium text-gray-800"><?= e($item['produto']) ?></td>
                            <td class="whitespace-nowrap text-xs"><?= e($item['sku']) ?></td>
                            <td><?= (int) $item['quantidade'] ?></td>
                            <td class="whitespace-nowrap">R$ <?= number_format((float) $item['preco_unitario'], 2, ',', '.') ?></td>
                            <td class="whitespace-nowrap">R$ <?= number_format((float) $item['preco_unitario'] * (int) $item['quantidade'], 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="border-t border-gray-200 bg-gray-50/70">
                        <th colspan="4" class="px-4 py-3.5 text-right font-semibold text-gray-800">Total</th>
                        <th class="whitespace-nowrap px-4 py-3.5 text-center text-base font-semibold text-kombi-moss">
                            R$ <?= number_format((float) $pedido['total'], 2, ',', '.') ?>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <div class="space-y-6">
        <section class="k-card p-5">
            <h2 class="mb-3 font-semibold text-gray-800">Cliente</h2>
            <p class="mb-1 font-medium text-gray-800"><?= e($pedido['cliente']) ?></p>
            <?php if (trim((string) $pedido['telefone']) !== ''): ?>
                <p class="mb-1 text-sm text-gray-600">Telefone: <?= e($pedido['telefone']) ?></p>
            <?php endif; ?>
            <?php if (trim((string) $pedido['email']) !== ''): ?>
                <p class="mb-1 text-sm text-gray-600">E-mail: <?= e($pedido['email']) ?></p>
            <?php endif; ?>
            <?php if (trim((string) $pedido['endereco']) !== ''): ?>
                <p class="mb-1 text-sm text-gray-600">Endereço: <?= e($pedido['endereco']) ?></p>
            <?php endif; ?>
            <?php if (trim((string) $pedido['observacoes']) !== ''): ?>
                <p class="mt-3 rounded-lg bg-gray-50 p-3 text-sm text-gray-600">
                    <strong class="text-gray-800">Observações:</strong> <?= e($pedido['observacoes']) ?>
                </p>
            <?php endif; ?>
        </section>

        <section class="k-card p-5">
            <h2 class="mb-3 font-semibold text-gray-800">Status do pedido</h2>
            <form method="post" action="pedido-status.php" class="space-y-3">
                <input type="hidden" name="pedido_id" value="<?= (int) $pedido['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="k-input">
                    <?php foreach (Pedido::STATUS as $valor => $rotulo): ?>
                        <option value="<?= e($valor) ?>" <?= $pedido['status'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="k-btn-primary w-full">Atualizar status</button>
            </form>
        </section>
    </div>
</div>

<?php require __DIR__ . '/partials/admin-layout-fim.php'; ?>
