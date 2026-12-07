<?php
$activeMenu = $activeMenu ?? 'dashboard';

$menuPrincipal = [
    ['key' => 'dashboard', 'href' => 'index.php', 'label' => 'Dashboard',
     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 12l9-4.5M12 12v9"/>'],
    ['key' => 'produtos', 'href' => 'produtos.php', 'label' => 'Produtos',
     'icon' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 11h18M9 4h6l1 3H8l1-3Z"/>'],
    ['key' => 'estoque', 'href' => 'estoque.php', 'label' => 'Estoque',
     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 13h4l1.5 2h5L16 13h4M4 13l2-7h12l2 7v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-5Z"/>'],
    ['key' => 'categorias', 'href' => 'categorias.php', 'label' => 'Categorias',
     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a2 2 0 0 1 1.41.59l7 7a2 2 0 0 1 0 2.82l-7 7a2 2 0 0 1-2.82 0l-7-7A2 2 0 0 1 3 12V7a4 4 0 0 1 4-4Z"/>'],
    ['key' => 'pedidos', 'href' => 'pedidos.php', 'label' => 'Pedidos',
     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 0 0-8 0v4M5 9h14l1 12H4L5 9Z"/>'],
    ['key' => 'franquias', 'href' => 'solicitacoes-franquia.php', 'label' => 'Interessados em franquia',
     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a4 4 0 0 1 8 0v2m-9 0h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Zm2 5 2 2 4-4"/>'],
];
?>
<!-- Overlay Mobile -->
<div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 z-30 hidden bg-black/30 lg:hidden"></div>

<!-- Sidebar Lateral -->
<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-40 flex w-60 -translate-x-full flex-col bg-kombi-page px-4 py-6 transition-transform duration-200 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
    <div class="flex items-center justify-between px-2">
        <a href="index.php" class="text-2xl font-medium tracking-tight text-kombi-moss">KOMBI Coffee</a>
        <button type="button" onclick="toggleSidebar()" class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 lg:hidden" aria-label="Fechar menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <nav class="mt-10 flex-1">
        <p class="mb-4 px-2 text-sm text-gray-600">MENU</p>
        <ul class="space-y-1.5">
            <?php foreach ($menuPrincipal as $item): ?>
                <?php $ativo = $activeMenu === $item['key']; ?>
                <li>
                    <a href="<?= $item['href'] ?>"
                       <?= $ativo ? 'aria-current="page"' : '' ?>
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition <?= $ativo ? 'bg-kombi-moss font-medium text-white shadow-sm' : 'text-gray-600 hover:bg-kombi-moss/10 hover:text-kombi-moss' ?>">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><?= $item['icon'] ?></svg>
                        <span><?= $item['label'] ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="border-t border-gray-300 pt-5">
        <p class="mb-3 px-2 text-sm text-gray-600">GERAL</p>
        <a href="../logout.php"
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-600 transition hover:bg-red-50 hover:text-red-500">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            <span>Sair</span>
        </a>
    </div>
</aside>
