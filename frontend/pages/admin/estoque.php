<?php

declare(strict_types=1);

/** Controle de estoque: indicadores, filtros, lista de produtos e movimentações. */

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');
$user = $auth->user();

$produtoModel = new Produto($pdo);
$movimentoModel = new MovimentoEstoque($pdo);

$produtos = $produtoModel->all();
$categorias = (new Categoria($pdo))->all();
$totais = $movimentoModel->totais();
$estoqueBaixo = $produtoModel->lowStock();
$movimentacoes = $movimentoModel->recentes(8);
$success = get_flash('success');
$error = get_flash('error');

/** Situação do estoque de um produto: em_estoque, baixo ou critico. */
function situacaoEstoque(array $produto): string
{
    $estoque = (int) $produto['estoque'];
    $minimo = (int) $produto['estoque_minimo'];

    if ($estoque === 0 || $estoque <= intdiv($minimo, 2)) {
        return 'critico';
    }

    return $estoque <= $minimo ? 'baixo' : 'em_estoque';
}

$situacoes = [
    'em_estoque' => ['label' => 'Em estoque', 'classe' => 'k-badge-ok'],
    'baixo' => ['label' => 'Baixo', 'classe' => 'k-badge-warn'],
    'critico' => ['label' => 'Crítico', 'classe' => 'k-badge-danger'],
];

// Filtros via GET
$busca = trim((string) ($_GET['busca'] ?? ''));
$categoriaFiltro = (int) ($_GET['categoria'] ?? 0);
$statusFiltro = (string) ($_GET['status'] ?? '');

$produtosFiltrados = array_values(array_filter(
    $produtos,
    static function (array $produto) use ($busca, $categoriaFiltro, $statusFiltro): bool {
        if ($busca !== '') {
            $termo = mb_strtolower($busca);
            if (!str_contains(mb_strtolower($produto['nome']), $termo)
                && !str_contains(mb_strtolower($produto['sku']), $termo)) {
                return false;
            }
        }

        if ($categoriaFiltro > 0 && (int) $produto['categoria_id'] !== $categoriaFiltro) {
            return false;
        }

        $situacao = situacaoEstoque($produto);
        if ($statusFiltro === 'alerta') {
            return $situacao !== 'em_estoque';
        }

        return $statusFiltro === '' || $situacao === $statusFiltro;
    }
));

// Paginação
$porPagina = 10;
$totalFiltrados = count($produtosFiltrados);
$totalPaginas = max(1, (int) ceil($totalFiltrados / $porPagina));
$paginaAtual = min($totalPaginas, max(1, (int) ($_GET['pagina'] ?? 1)));
$produtosPagina = array_slice($produtosFiltrados, ($paginaAtual - 1) * $porPagina, $porPagina);

/** Monta a URL mantendo os filtros atuais. */
function urlEstoque(array $mudancas): string
{
    $parametros = array_merge($_GET, $mudancas);
    $parametros = array_filter($parametros, static fn ($valor) => $valor !== '' && $valor !== null && $valor !== 0);

    return 'estoque.php' . ($parametros !== [] ? '?' . http_build_query($parametros) : '');
}

$activeMenu = 'estoque';
$pageTitle = 'Controle de Estoque';
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<?php require __DIR__ . '/partials/admin-alertas.php'; ?>

<!-- Indicadores -->
<section class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
    <div class="k-card flex items-center gap-4 p-5">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-kombi-moss">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/>
                <path stroke-linejoin="round" d="M3 7.5 12 12l9-4.5M12 12v9M7.5 5.25l9 4.5"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-700">Total de itens</p>
            <p class="mt-1 text-3xl font-semibold text-gray-600"><?= number_format($totais['unidades'], 0, ',', '.') ?></p>
        </div>
    </div>

    <div class="k-card flex items-center gap-4 p-5">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-400">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" d="M14.5 9.5c-.4-.9-1.4-1.5-2.5-1.5-1.4 0-2.5.8-2.5 2s1.1 1.7 2.5 2 2.5.8 2.5 2-1.1 2-2.5 2c-1.1 0-2.1-.6-2.5-1.5M12 6.5V8m0 8v1.5"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-700">Valor em estoque</p>
            <p class="mt-1 text-3xl font-semibold text-emerald-400">R$ <?= number_format($totais['valor_venda'], 2, ',', '.') ?></p>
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

<!-- Filtros e ações -->
<section class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <form method="get" action="estoque.php" class="grid w-full grid-cols-2 gap-3 sm:flex sm:w-auto sm:flex-wrap sm:items-center sm:gap-4">
        <?php if ($busca !== ''): ?>
            <input type="hidden" name="busca" value="<?= e($busca) ?>">
        <?php endif; ?>

        <label class="relative block w-full rounded-lg border border-gray-200 bg-white px-3 py-1.5 shadow-sm focus-within:border-kombi-moss sm:w-48">
            <span class="block text-[11px] font-semibold text-gray-800">Categoria</span>
            <select name="categoria" onchange="this.form.submit()" class="w-full appearance-none bg-transparent pr-6 text-xs text-gray-500 focus:outline-none">
                <option value="">Todas as categorias</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= (int) $categoria['id'] ?>" <?= $categoriaFiltro === (int) $categoria['id'] ? 'selected' : '' ?>><?= e($categoria['nome']) ?></option>
                <?php endforeach; ?>
            </select>
            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
        </label>

        <label class="relative block w-full rounded-lg border border-gray-200 bg-white px-3 py-1.5 shadow-sm focus-within:border-kombi-moss sm:w-48">
            <span class="block text-[11px] font-semibold text-gray-800">Status</span>
            <select name="status" onchange="this.form.submit()" class="w-full appearance-none bg-transparent pr-6 text-xs text-gray-500 focus:outline-none">
                <option value="">Todos os status</option>
                <option value="em_estoque" <?= $statusFiltro === 'em_estoque' ? 'selected' : '' ?>>Em estoque</option>
                <option value="alerta" <?= $statusFiltro === 'alerta' ? 'selected' : '' ?>>Baixo ou crítico</option>
                <option value="baixo" <?= $statusFiltro === 'baixo' ? 'selected' : '' ?>>Baixo</option>
                <option value="critico" <?= $statusFiltro === 'critico' ? 'selected' : '' ?>>Crítico</option>
            </select>
            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
        </label>

        <noscript><button type="submit" class="k-btn-outline">Filtrar</button></noscript>

        <?php if ($busca !== '' || $categoriaFiltro > 0 || $statusFiltro !== ''): ?>
            <a href="estoque.php" class="col-span-2 text-xs font-medium text-kombi-moss hover:underline">
                Limpar filtros<?= $busca !== '' ? ' (busca: "' . e($busca) . '")' : '' ?>
            </a>
        <?php endif; ?>
    </form>

    <div class="grid w-full grid-cols-2 gap-3 sm:flex sm:w-auto sm:flex-wrap sm:items-center sm:gap-4">
        <button type="button" class="k-btn-primary !px-3 sm:!px-5" onclick="abrirMovimento('entrada')">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0-4-4m4 4 4-4M4 19h16"/></svg>
            Entrada<span class="hidden sm:inline"> de Estoque</span>
        </button>
        <button type="button" class="k-btn-outline !px-3 sm:!px-5" onclick="abrirMovimento('saida')">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15V4m0 0L8 8m4-4 4 4M4 19h16"/></svg>
            Saída<span class="hidden sm:inline"> de Estoque</span>
        </button>
    </div>
</section>

<!-- Tabela de produtos -->
<section class="k-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="k-table">
            <thead>
                <tr>
                    <th class="!text-left">Produto</th>
                    <th>SKU</th>
                    <th>Categoria</th>
                    <th>Quantidade</th>
                    <th>Estoque mínimo</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($produtosPagina === []): ?>
                    <tr>
                        <td colspan="7" class="!py-10 text-gray-500">Nenhum produto encontrado com os filtros informados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($produtosPagina as $produto): ?>
                        <?php
                        $situacao = $situacoes[situacaoEstoque($produto)];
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
                            <td class="text-xs font-medium text-gray-800"><?= (int) $produto['estoque'] ?></td>
                            <td class="text-xs"><?= (int) $produto['estoque_minimo'] ?></td>
                            <td><span class="k-badge <?= $situacao['classe'] ?>"><?= $situacao['label'] ?></span></td>
                            <td>
                                <div class="inline-flex items-center gap-2">
                                    <a href="produto-form.php?id=<?= (int) $produto['id'] ?>" class="k-icon-btn" title="Editar produto" aria-label="Editar <?= e($produto['nome']) ?>">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.9 4.6 2.5 2.5M4 20l1-4L16.2 4.8a1.8 1.8 0 0 1 2.5 0l.5.5a1.8 1.8 0 0 1 0 2.5L8 19l-4 1Z"/>
                                        </svg>
                                    </a>
                                    <button type="button" class="k-icon-btn" title="Saída de estoque" aria-label="Saída de estoque de <?= e($produto['nome']) ?>"
                                            onclick="abrirMovimento('saida', <?= (int) $produto['id'] ?>)">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 12h14"/></svg>
                                    </button>
                                    <button type="button" class="k-icon-btn" title="Entrada de estoque" aria-label="Entrada de estoque de <?= e($produto['nome']) ?>"
                                            onclick="abrirMovimento('entrada', <?= (int) $produto['id'] ?>)">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Rodapé / paginação -->
    <div class="flex flex-col items-center justify-between gap-4 border-t border-gray-100 px-5 py-4 sm:flex-row">
        <p class="text-xs text-gray-700">
            <?php if ($totalFiltrados === 0): ?>
                Nenhum item
            <?php else: ?>
                Mostrando <?= ($paginaAtual - 1) * $porPagina + 1 ?> a <?= min($paginaAtual * $porPagina, $totalFiltrados) ?> de <?= $totalFiltrados ?> itens
            <?php endif; ?>
        </p>

        <?php if ($totalPaginas > 1): ?>
            <nav class="inline-flex items-center gap-2" aria-label="Paginação">
                <a href="<?= e(urlEstoque(['pagina' => max(1, $paginaAtual - 1)])) ?>" aria-label="Página anterior"
                   class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 text-gray-500 hover:bg-gray-50 <?= $paginaAtual === 1 ? 'pointer-events-none opacity-40' : '' ?>">‹</a>
                <?php for ($pagina = 1; $pagina <= $totalPaginas; $pagina++): ?>
                    <a href="<?= e(urlEstoque(['pagina' => $pagina])) ?>"
                       <?= $pagina === $paginaAtual ? 'aria-current="page"' : '' ?>
                       class="inline-flex h-8 w-8 items-center justify-center rounded-md text-xs font-medium <?= $pagina === $paginaAtual ? 'bg-kombi-moss text-white' : 'border border-gray-200 text-gray-500 hover:bg-gray-50' ?>"><?= $pagina ?></a>
                <?php endfor; ?>
                <a href="<?= e(urlEstoque(['pagina' => min($totalPaginas, $paginaAtual + 1)])) ?>" aria-label="Próxima página"
                   class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 text-gray-500 hover:bg-gray-50 <?= $paginaAtual === $totalPaginas ? 'pointer-events-none opacity-40' : '' ?>">›</a>
            </nav>
        <?php endif; ?>
    </div>
</section>

<!-- Últimas movimentações -->
<section class="k-card mt-7 overflow-hidden">
    <div class="border-b border-gray-100 px-5 py-4">
        <h2 class="font-semibold text-gray-800">Últimas movimentações</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="k-table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th class="!text-left">Produto</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th class="!text-left">Observação</th>
                    <th>Usuário</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($movimentacoes === []): ?>
                    <tr>
                        <td colspan="6" class="!py-10 text-gray-500">Nenhuma movimentação registrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($movimentacoes as $movimento): ?>
                        <tr>
                            <td class="whitespace-nowrap text-xs"><?= date('d/m/Y H:i', strtotime((string) $movimento['created_at'])) ?></td>
                            <td class="!text-left text-xs font-medium text-gray-800"><?= e($movimento['produto']) ?></td>
                            <td>
                                <span class="k-badge <?= $movimento['tipo'] === 'entrada' ? 'k-badge-ok' : 'k-badge-danger' ?>">
                                    <?= $movimento['tipo'] === 'entrada' ? 'Entrada' : 'Saída' ?>
                                </span>
                            </td>
                            <td class="text-xs font-medium text-gray-800"><?= $movimento['tipo'] === 'entrada' ? '+' : '−' ?><?= (int) $movimento['quantidade'] ?></td>
                            <td class="!text-left text-xs text-gray-500"><?= e((string) ($movimento['observacao'] ?? '')) ?: '—' ?></td>
                            <td class="text-xs"><?= e($movimento['usuario']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Modal de entrada/saída -->
<dialog id="modalMovimento" class="w-[calc(100%-2rem)] max-w-md rounded-2xl p-0 shadow-xl backdrop:bg-black/30">
    <form method="post" action="estoque-movimentar.php" class="p-6">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="tipo" id="movimentoTipo" value="entrada">

        <div class="mb-5 flex items-start justify-between">
            <div>
                <h2 id="movimentoTitulo" class="text-lg font-semibold text-gray-800">Entrada de Estoque</h2>
                <p class="text-xs text-gray-500">O saldo do produto é atualizado na hora.</p>
            </div>
            <button type="button" onclick="document.getElementById('modalMovimento').close()" class="text-xl leading-none text-gray-400 hover:text-gray-600" aria-label="Fechar">&times;</button>
        </div>

        <div class="space-y-4">
            <div>
                <label for="movimentoProduto" class="k-label">Produto</label>
                <select id="movimentoProduto" name="produto_id" required class="k-input">
                    <option value="">Selecione...</option>
                    <?php foreach ($produtos as $produto): ?>
                        <option value="<?= (int) $produto['id'] ?>"><?= e($produto['nome']) ?> (<?= (int) $produto['estoque'] ?> em estoque)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="movimentoQuantidade" class="k-label">Quantidade</label>
                <input type="number" id="movimentoQuantidade" name="quantidade" min="1" value="1" required class="k-input">
            </div>
            <div>
                <label for="movimentoObservacao" class="k-label">Observação <span class="font-normal text-gray-400">(opcional)</span></label>
                <input type="text" id="movimentoObservacao" name="observacao" maxlength="255" placeholder="Ex.: reposição do fornecedor" class="k-input">
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <button type="button" onclick="document.getElementById('modalMovimento').close()" class="k-btn-cancel">Cancelar</button>
            <button type="submit" id="movimentoSalvar" class="k-btn-primary">Registrar entrada</button>
        </div>
    </form>
</dialog>

<script>
function abrirMovimento(tipo, produtoId) {
    const entrada = tipo === 'entrada';
    document.getElementById('movimentoTipo').value = tipo;
    document.getElementById('movimentoTitulo').textContent = entrada ? 'Entrada de Estoque' : 'Saída de Estoque';
    document.getElementById('movimentoSalvar').textContent = entrada ? 'Registrar entrada' : 'Registrar saída';
    document.getElementById('movimentoProduto').value = produtoId ? String(produtoId) : '';
    document.getElementById('movimentoQuantidade').value = 1;
    document.getElementById('modalMovimento').showModal();
}
</script>

<?php require __DIR__ . '/partials/admin-layout-fim.php'; ?>
