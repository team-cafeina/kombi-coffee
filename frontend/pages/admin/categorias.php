<?php

declare(strict_types=1);

/** Listagem de categorias no painel administrativo. */

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');
$user = $auth->user();

$categorias = (new Categoria($pdo))->all();
$success = get_flash('success');
$error = get_flash('error');

$pageTitle = 'Categorias';
$activeMenu = 'categorias';
$pageSubtitle = 'Organize os produtos do cardápio.';
$headerActions = [['label' => '+ Nova categoria', 'href' => 'categoria-form.php']];
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<?php require __DIR__ . '/partials/admin-alertas.php'; ?>

<section class="k-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="k-table">
            <thead>
                <tr>
                    <th class="!text-left">Categoria</th>
                    <th>Produtos</th>
                    <th>Cadastrada em</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($categorias === []): ?>
                    <tr>
                        <td colspan="4" class="!py-10 text-gray-500">Nenhuma categoria cadastrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categorias as $categoria): ?>
                        <tr>
                            <td class="!text-left">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-white text-kombi-moss">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a2 2 0 0 1 1.41.59l7 7a2 2 0 0 1 0 2.82l-7 7a2 2 0 0 1-2.82 0l-7-7A2 2 0 0 1 3 12V7a4 4 0 0 1 4-4Z"/>
                                        </svg>
                                    </span>
                                    <span class="font-medium text-gray-800"><?= e($categoria['nome']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="k-badge <?= (int) $categoria['total_produtos'] > 0 ? 'k-badge-ok' : 'k-badge-neutral' ?>">
                                    <?= (int) $categoria['total_produtos'] ?> produto(s)
                                </span>
                            </td>
                            <td class="whitespace-nowrap"><?= date('d/m/Y', strtotime((string) $categoria['created_at'])) ?></td>
                            <td>
                                <div class="inline-flex items-center gap-2">
                                    <a href="categoria-form.php?id=<?= (int) $categoria['id'] ?>" class="k-icon-btn" title="Editar categoria" aria-label="Editar <?= e($categoria['nome']) ?>">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.9 4.6 2.5 2.5M4 20l1-4L16.2 4.8a1.8 1.8 0 0 1 2.5 0l.5.5a1.8 1.8 0 0 1 0 2.5L8 19l-4 1Z"/>
                                        </svg>
                                    </a>
                                    <form method="post" action="categoria-excluir.php" class="inline"
                                          onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?');">
                                        <input type="hidden" name="id" value="<?= (int) $categoria['id'] ?>">
                                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                        <button type="submit" class="k-icon-btn" title="Excluir categoria" aria-label="Excluir <?= e($categoria['nome']) ?>">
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
