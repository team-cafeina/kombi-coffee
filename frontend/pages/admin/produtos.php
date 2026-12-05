<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');

$user = $auth->user();
$produtoModel = new Produto($pdo);
$produtos = $produtoModel->all();
$success = get_flash('success');
$error = get_flash('error');

$statusLabels = [
    'disponivel' => 'Disponível',
    'indisponivel' => 'Indisponível',
    'esgotado' => 'Esgotado',
];

$statusClasses = [
    'disponivel' => 'k-badge-ok',
    'indisponivel' => 'k-badge-neutral',
    'esgotado' => 'k-badge-danger',
];

$pageTitle = 'Produtos';
$activeMenu = 'produtos';
$pageSubtitle = 'Gerencie o cardápio da Kombi Coffee.';
$headerActions = [['label' => '+ Novo produto', 'href' => 'produto-form.php']];
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<?php require __DIR__ . '/partials/admin-alertas.php'; ?>

<section class="k-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="k-table">
            <thead>
                <tr>
                    <th class="!text-left">Produto</th>
                    <th>SKU</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($produtos === []): ?>
                    <tr>
                        <td colspan="7" class="!py-10 text-gray-500">Nenhum produto cadastrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($produtos as $produto): ?>
                        <?php
                        $imagem = trim((string) ($produto['imagem'] ?? ''));
                        if ($imagem !== '' && preg_match('#^https?://#i', $imagem) !== 1) {
                            $imagem = '../../' . ltrim($imagem, '/');
                        }
                        ?>
                        <tr>
                            <td class="!text-left">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-white">
                                        <?php if ($imagem !== ''): ?>
                                            <img src="<?= e($imagem) ?>" alt="" class="h-full w-full object-cover">
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-semibold text-gray-800"><?= e($produto['nome']) ?></p>
                                        <p class="max-w-[220px] truncate text-[11px] text-gray-500"><?= e((string) ($produto['descricao'] ?? '')) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap text-xs font-medium text-gray-800"><?= e($produto['sku']) ?></td>
                            <td class="text-xs"><?= e($produto['categoria']) ?></td>
                            <td class="whitespace-nowrap text-xs">R$ <?= number_format((float) $produto['preco_venda'], 2, ',', '.') ?></td>
                            <td class="text-xs font-medium text-gray-800"><?= (int) $produto['estoque'] ?></td>
                            <td>
                                <span class="k-badge <?= $statusClasses[$produto['status']] ?? 'k-badge-neutral' ?>">
                                    <?= e($statusLabels[$produto['status']] ?? $produto['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="inline-flex items-center gap-2">
                                    <a href="produto-form.php?id=<?= (int) $produto['id'] ?>" class="k-icon-btn" title="Editar produto" aria-label="Editar <?= e($produto['nome']) ?>">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.9 4.6 2.5 2.5M4 20l1-4L16.2 4.8a1.8 1.8 0 0 1 2.5 0l.5.5a1.8 1.8 0 0 1 0 2.5L8 19l-4 1Z"/>
                                        </svg>
                                    </a>
                                    <form method="post" action="produto-excluir.php" class="inline"
                                          onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                        <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                        <button type="submit" class="k-icon-btn" title="Excluir produto" aria-label="Excluir <?= e($produto['nome']) ?>">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/partials/admin-layout-fim.php'; ?>
