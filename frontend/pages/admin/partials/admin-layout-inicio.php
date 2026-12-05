<?php

/**
 * Abre o layout do painel: <head>, sidebar, barra do topo e <main>.
 * Feche sempre com partials/admin-layout-fim.php.
 *
 * Variáveis aceitas antes do include:
 * - $pageTitle (string)     — título da página (topo e aba do navegador)
 * - $activeMenu (string)    — item ativo da sidebar (dashboard, produtos, estoque, categorias, pedidos)
 * - $breadcrumb (array)     — [['label' => 'Produtos', 'href' => 'produtos.php'], ['label' => 'Novo Produto']]
 * - $pageSubtitle (string)  — texto curto abaixo do topo (opcional)
 * - $headerActions (array)  — botões: [['label' => '+ Novo', 'href' => '...', 'variant' => 'primary|outline']]
 */

$pageHeading = $pageTitle ?? 'Painel';
$breadcrumb = $breadcrumb ?? [['label' => $pageHeading]];
$headerActions = $headerActions ?? [];
$pageSubtitle = $pageSubtitle ?? '';
$pageTitle = $pageHeading . ' — KOMBI Coffee';

$usuarioTopo = $user ?? ($_SESSION['user'] ?? null);
$nomeUsuarioTopo = is_array($usuarioTopo) ? (string) ($usuarioTopo['name'] ?? '') : '';
$iniciaisTopo = '';
foreach (array_slice(preg_split('/\s+/', trim($nomeUsuarioTopo)) ?: [], 0, 2) as $parteNome) {
    $iniciaisTopo .= mb_strtoupper(mb_substr($parteNome, 0, 1));
}

// Pedidos novos (status "recebido") para o sino de notificações.
$pedidosNovosTopo = 0;
if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $pedidosNovosTopo = (int) $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'recebido'")->fetchColumn();
    } catch (PDOException $erroTopo) {
        $pedidosNovosTopo = 0;
    }
}

require __DIR__ . '/admin-head.php';
?>

<div class="flex min-h-screen">
    <?php require __DIR__ . '/admin-sidebar.php'; ?>

    <div class="flex min-w-0 flex-1 p-3 lg:pl-0">
        <div class="k-panel flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between gap-3 border-b border-gray-200 px-4 py-4 sm:px-7">
                <div class="flex min-w-0 flex-1 items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="shrink-0 rounded-lg border border-gray-200 p-2 text-gray-600 lg:hidden" aria-label="Abrir menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="flex min-w-0 flex-wrap items-center gap-1.5 text-lg text-gray-700 sm:text-2xl">
                        <?php foreach ($breadcrumb as $i => $crumb): ?>
                            <?php $ultimo = $i === count($breadcrumb) - 1; ?>
                            <?php if ($i > 0): ?>
                                <span class="hidden text-base text-gray-400 sm:inline" aria-hidden="true">›</span>
                            <?php endif; ?>
                            <?php if (!$ultimo && !empty($crumb['href'])): ?>
                                <a href="<?= htmlspecialchars($crumb['href']) ?>" class="hidden text-gray-500 hover:text-kombi-moss sm:inline"><?= htmlspecialchars($crumb['label']) ?></a>
                            <?php else: ?>
                                <span class="truncate <?= count($breadcrumb) > 1 ? 'font-medium text-kombi-moss' : '' ?>"><?= htmlspecialchars($crumb['label']) ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </h1>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <form action="estoque.php" method="get" class="relative hidden md:block" role="search">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                            </svg>
                        </span>
                        <input type="search" name="busca" placeholder="Buscar" aria-label="Buscar produto"
                               class="w-48 rounded-full border-0 bg-gray-100 py-2 pl-10 pr-4 text-sm text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-kombi-moss/25 lg:w-56">
                    </form>

                    <a href="pedidos.php" class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 text-red-400 transition hover:bg-red-50"
                       title="<?= $pedidosNovosTopo > 0 ? $pedidosNovosTopo . ' pedido(s) novo(s)' : 'Nenhum pedido novo' ?>">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"/>
                        </svg>
                        <?php if ($pedidosNovosTopo > 0): ?>
                            <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-semibold text-white"><?= $pedidosNovosTopo ?></span>
                        <?php endif; ?>
                    </a>

                    <?php if ($nomeUsuarioTopo !== ''): ?>
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-kombi-moss/15 text-sm font-semibold text-kombi-moss"
                              title="<?= htmlspecialchars($nomeUsuarioTopo) ?>">
                            <?= htmlspecialchars($iniciaisTopo) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-7">
                <?php if ($pageSubtitle !== '' || $headerActions !== []): ?>
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($pageSubtitle) ?></p>
                        <?php if ($headerActions !== []): ?>
                            <div class="flex flex-wrap items-center gap-3">
                                <?php foreach ($headerActions as $acao): ?>
                                    <a href="<?= htmlspecialchars($acao['href']) ?>"
                                       class="<?= ($acao['variant'] ?? 'primary') === 'outline' ? 'k-btn-outline' : 'k-btn-primary' ?>">
                                        <?= htmlspecialchars($acao['label']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
