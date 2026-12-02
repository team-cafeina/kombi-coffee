<?php
session_start();

$pageTitle = 'Controle de Estoque - KOMBI Coffee';
$activeMenu = 'produtos';

// Processamento de entrada rápida de estoque (POST)
$mensagemSucesso = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'entrada_rapida') {
    $skuEntrada = trim($_POST['sku'] ?? '');
    $qtdEntrada = max(1, (int)($_POST['quantidade'] ?? 1));
    $mensagemSucesso = "Entrada de +{$qtdEntrada} unidade(s) registrada para o SKU {$skuEntrada}.";
}

// Filtros via GET
$busca = trim($_GET['busca'] ?? '');
$categoriaFiltro = $_GET['categoria'] ?? '';
$statusFiltro = $_GET['status'] ?? '';
$paginaAtual = max(1, (int)($_GET['pagina'] ?? 1));

// Dados mockados fiéis ao protótipo Dashboard - 5 (substituir por consulta PDO)
$produtos = [
    [
        'id' => 1,
        'nome' => 'Nome do produto',
        'descricao' => 'Descrição',
        'sku' => '000-000-00',
        'categoria' => 'Utilidades',
        'quantidade' => 45,
        'minimo' => 15,
        'status' => 'Em estoque',
    ],
    [
        'id' => 2,
        'nome' => 'Nome do produto',
        'descricao' => 'Descrição',
        'sku' => '000-000-00',
        'categoria' => 'Utilidades',
        'quantidade' => 8,
        'minimo' => 10,
        'status' => 'Baixo',
    ],
    [
        'id' => 3,
        'nome' => 'Nome do produto',
        'descricao' => 'Descrição',
        'sku' => '000-000-00',
        'categoria' => 'Utilidades',
        'quantidade' => 3,
        'minimo' => 10,
        'status' => 'Crítico',
    ],
    [
        'id' => 4,
        'nome' => 'Nome do produto',
        'descricao' => 'Descrição',
        'sku' => '000-000-00',
        'categoria' => 'Utilidades',
        'quantidade' => 45,
        'minimo' => 15,
        'status' => 'Em estoque',
    ],
    [
        'id' => 5,
        'nome' => 'Nome do produto',
        'descricao' => 'Descrição',
        'sku' => '000-000-00',
        'categoria' => 'Utilidades',
        'quantidade' => 45,
        'minimo' => 15,
        'status' => 'Em estoque',
    ],
];

// Aplicação de filtros em memória
$produtosFiltrados = array_filter($produtos, function ($item) use ($busca, $categoriaFiltro, $statusFiltro) {
    if ($busca !== '') {
        $termo = mb_strtolower($busca);
        $matchNome = str_contains(mb_strtolower($item['nome']), $termo);
        $matchSku = str_contains(mb_strtolower($item['sku']), $termo);
        if (!$matchNome && !$matchSku) return false;
    }
    if ($categoriaFiltro !== '' && $item['categoria'] !== $categoriaFiltro) {
        return false;
    }
    if ($statusFiltro !== '' && $item['status'] !== $statusFiltro) {
        return false;
    }
    return true;
});

function getStatusBadgeClasses(string $status): string {
    return match ($status) {
        'Em estoque' => 'bg-kombi-moss/15 text-kombi-moss border border-kombi-moss/30',
        'Baixo'      => 'bg-kombi-mustard/20 text-kombi-brown border border-kombi-mustard/40',
        'Crítico'    => 'bg-kombi-terracotta/15 text-kombi-terracotta border border-kombi-terracotta/30',
        default      => 'bg-gray-100 text-gray-700',
    };
}

require __DIR__ . '/../partials/admin-head.php';
?>

<div class="flex min-h-screen">
    <?php require __DIR__ . '/../partials/admin-sidebar.php'; ?>

    <!-- Área Principal -->
    <div class="flex flex-1 flex-col min-w-0">
        <!-- Topbar Mobile / Busca Global -->
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-kombi-brown/15 bg-kombi-cream/95 px-4 py-4 backdrop-blur sm:px-8">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="rounded-xl border border-kombi-brown/20 bg-white p-2 text-kombi-brown lg:hidden" aria-label="Abrir menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <nav class="flex items-center gap-1.5 text-xs text-kombi-brown/70">
                        <span>Menu</span>
                        <span>&gt;</span>
                        <span class="font-medium text-kombi-brown">Controle de Estoque</span>
                    </nav>
                    <h1 class="text-xl font-semibold text-kombi-brown sm:text-2xl">Controle de Estoque</h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="produto-novo.php"
                   class="inline-flex items-center gap-2 rounded-full bg-kombi-brown px-5 py-2.5 text-sm font-medium text-kombi-cream shadow-sm transition hover:bg-kombi-brown-dark">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Entrada de Estoque</span>
                </a>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-8">
            <?php if ($mensagemSucesso): ?>
                <div class="mb-6 flex items-center justify-between rounded-2xl border border-kombi-moss/40 bg-kombi-moss/15 px-4 py-3 text-sm font-medium text-kombi-brown">
                    <span><?= htmlspecialchars($mensagemSucesso) ?></span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-kombi-brown/70 hover:text-kombi-brown">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Cards de KPIs -->
            <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <!-- Card 1: Total de itens -->
                <div class="flex items-center justify-between rounded-2xl border border-kombi-brown/15 bg-white p-5 shadow-sm">
                    <div>
                        <p class="text-xs font-medium text-kombi-brown/70 uppercase tracking-wide">Total de itens</p>
                        <p class="mt-1.5 text-2xl font-bold text-kombi-brown sm:text-3xl">256</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-kombi-moss/15 text-kombi-moss">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>

                <!-- Card 2: Valor em estoque -->
                <div class="flex items-center justify-between rounded-2xl border border-kombi-brown/15 bg-white p-5 shadow-sm">
                    <div>
                        <p class="text-xs font-medium text-kombi-brown/70 uppercase tracking-wide">Valor em estoque</p>
                        <p class="mt-1.5 text-2xl font-bold text-kombi-brown sm:text-3xl">R$ 128.450,75</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-kombi-brown/10 text-kombi-brown">
                        <span class="text-xl font-bold">$</span>
                    </div>
                </div>

                <!-- Card 3: Itens com estoque baixo -->
                <div class="flex items-center justify-between rounded-2xl border border-kombi-brown/15 bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                    <div>
                        <p class="text-xs font-medium text-kombi-brown/70 uppercase tracking-wide">Itens com estoque baixo</p>
                        <p class="mt-1.5 text-2xl font-bold text-kombi-terracotta sm:text-3xl">18</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-kombi-mustard/20 text-kombi-mustard">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
            </section>

            <!-- Barra de Filtros e Busca -->
            <section class="mb-6 rounded-2xl border border-kombi-brown/15 bg-white p-4 shadow-sm">
                <form method="GET" action="estoque.php" class="grid grid-cols-1 gap-3 md:grid-cols-12">
                    <!-- Campo Buscar -->
                    <div class="relative md:col-span-5">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-kombi-brown/50">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"/>
                                <path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                            </svg>
                        </span>
                        <input type="text"
                               name="busca"
                               value="<?= htmlspecialchars($busca) ?>"
                               placeholder="Buscar produto ou SKU..."
                               class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/40 py-2.5 pr-4 pl-10 text-sm text-kombi-brown placeholder-kombi-brown/50 focus:border-kombi-moss focus:bg-white focus:outline-none">
                    </div>

                    <!-- Filtro Categoria -->
                    <div class="md:col-span-3">
                        <select name="categoria"
                                class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/40 px-3.5 py-2.5 text-sm text-kombi-brown focus:border-kombi-moss focus:bg-white focus:outline-none">
                            <option value="">Todas as categorias</option>
                            <option value="Utilidades" <?= $categoriaFiltro === 'Utilidades' ? 'selected' : '' ?>>Utilidades</option>
                            <option value="Cafés" <?= $categoriaFiltro === 'Cafés' ? 'selected' : '' ?>>Cafés</option>
                            <option value="ICE Lattes" <?= $categoriaFiltro === 'ICE Lattes' ? 'selected' : '' ?>>ICE Lattes</option>
                        </select>
                    </div>

                    <!-- Filtro Status -->
                    <div class="md:col-span-2">
                        <select name="status"
                                class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/40 px-3.5 py-2.5 text-sm text-kombi-brown focus:border-kombi-moss focus:bg-white focus:outline-none">
                            <option value="">Todos os status</option>
                            <option value="Em estoque" <?= $statusFiltro === 'Em estoque' ? 'selected' : '' ?>>Em estoque</option>
                            <option value="Baixo" <?= $statusFiltro === 'Baixo' ? 'selected' : '' ?>>Baixo</option>
                            <option value="Crítico" <?= $statusFiltro === 'Crítico' ? 'selected' : '' ?>>Crítico</option>
                        </select>
                    </div>

                    <!-- Botão Filtrar -->
                    <div class="flex gap-2 md:col-span-2">
                        <button type="submit"
                                class="w-full rounded-xl bg-kombi-moss px-4 py-2.5 text-sm font-medium text-white transition hover:bg-kombi-moss-dark">
                            Filtrar
                        </button>
                    </div>
                </form>
            </section>

            <!-- Tabela de Produtos -->
            <section class="overflow-hidden rounded-2xl border border-kombi-brown/15 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full table-auto border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-kombi-brown/15 bg-kombi-cream/60 text-xs font-semibold tracking-wider text-kombi-brown uppercase">
                                <th class="px-5 py-4">Produto</th>
                                <th class="px-5 py-4">SKU</th>
                                <th class="px-5 py-4">Categoria</th>
                                <th class="px-5 py-4 text-center">Quantidade</th>
                                <th class="px-5 py-4 text-center">Estoque mínimo</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-kombi-brown/10">
                            <?php if (empty($produtosFiltrados)): ?>
                                <tr>
                                    <td colspan="7" class="px-5 py-10 text-center text-sm text-kombi-brown/60">
                                        Nenhum produto encontrado com os filtros informados.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($produtosFiltrados as $item): ?>
                                    <tr class="transition hover:bg-kombi-cream/35">
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-kombi-cream text-kombi-brown border border-kombi-brown/15">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-kombi-brown"><?= htmlspecialchars($item['nome']) ?></p>
                                                    <p class="text-xs text-kombi-brown/65"><?= htmlspecialchars($item['descricao']) ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 font-mono text-xs text-kombi-brown/85">
                                            <?= htmlspecialchars($item['sku']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-kombi-brown/85">
                                            <?= htmlspecialchars($item['categoria']) ?>
                                        </td>
                                        <td class="px-5 py-4 text-center font-semibold text-kombi-brown">
                                            <?= (int)$item['quantidade'] ?>
                                        </td>
                                        <td class="px-5 py-4 text-center text-kombi-brown/75">
                                            <?= (int)$item['minimo'] ?>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium <?= getStatusBadgeClasses($item['status']) ?>">
                                                <?= htmlspecialchars($item['status']) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <!-- Botão Visualizar / Editar -->
                                                <a href="produto-novo.php?id=<?= (int)$item['id'] ?>"
                                                   title="Editar produto"
                                                   class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-kombi-brown/20 bg-white text-kombi-brown transition hover:bg-kombi-cream">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </a>

                                                <!-- Botão + Entrada Rápida -->
                                                <form method="POST" action="estoque.php" class="inline">
                                                    <input type="hidden" name="acao" value="entrada_rapida">
                                                    <input type="hidden" name="sku" value="<?= htmlspecialchars($item['sku']) ?>">
                                                    <input type="hidden" name="quantidade" value="1">
                                                    <button type="submit"
                                                            title="Adicionar +1 ao estoque"
                                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-kombi-moss text-white transition hover:bg-kombi-moss-dark">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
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

                <!-- Rodapé da Tabela / Paginação -->
                <div class="flex flex-col items-center justify-between gap-4 border-t border-kombi-brown/15 bg-kombi-cream/40 px-5 py-4 sm:flex-row">
                    <p class="text-xs text-kombi-brown/75">
                        Mostrando <span class="font-semibold text-kombi-brown">1</span> a <span class="font-semibold text-kombi-brown">5</span> de <span class="font-semibold text-kombi-brown">234</span> itens
                    </p>

                    <nav class="inline-flex items-center gap-1.5" aria-label="Paginação">
                        <a href="?pagina=<?= max(1, $paginaAtual - 1) ?>"
                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-kombi-brown/20 bg-white text-xs font-medium text-kombi-brown transition hover:bg-kombi-cream">
                            &lt;
                        </a>
                        <a href="?pagina=1"
                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-xs font-semibold transition <?= $paginaAtual === 1 ? 'bg-kombi-brown text-kombi-cream' : 'border border-kombi-brown/20 bg-white text-kombi-brown hover:bg-kombi-cream' ?>">
                            1
                        </a>
                        <a href="?pagina=2"
                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-xs font-semibold transition <?= $paginaAtual === 2 ? 'bg-kombi-brown text-kombi-cream' : 'border border-kombi-brown/20 bg-white text-kombi-brown hover:bg-kombi-cream' ?>">
                            2
                        </a>
                        <a href="?pagina=3"
                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-xs font-semibold transition <?= $paginaAtual === 3 ? 'bg-kombi-brown text-kombi-cream' : 'border border-kombi-brown/20 bg-white text-kombi-brown hover:bg-kombi-cream' ?>">
                            3
                        </a>
                        <a href="?pagina=<?= $paginaAtual + 1 ?>"
                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-kombi-brown/20 bg-white text-xs font-medium text-kombi-brown transition hover:bg-kombi-cream">
                            &gt;
                        </a>
                    </nav>
                </div>
            </section>
        </main>
    </div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}
</script>
</body>
</html>