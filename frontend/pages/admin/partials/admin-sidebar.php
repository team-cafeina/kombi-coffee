<?php
$activeMenu = $activeMenu ?? 'produtos';
?>
<!-- Overlay Mobile -->
<div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

<!-- Sidebar Lateral -->
<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col justify-between bg-kombi-moss text-white transition-transform duration-200 ease-in-out lg:static lg:translate-x-0">
    <div>
        <!-- Cabeçalho da Marca / Logo -->
        <div class="flex items-center justify-between border-b border-white/15 px-6 py-6">
            <a href="estoque.php" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-kombi-cream text-kombi-brown shadow-sm">
                    <!-- Ícone Grão de Café / Kombi -->
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <ellipse cx="12" cy="12" rx="7" ry="10" transform="rotate(-15 12 12)"/>
                        <path d="M9.5 3.5c2 5.5-1 11.5 2.5 17"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-lg font-bold tracking-wide text-kombi-cream">KOMBI</span>
                    <span class="block text-xs font-normal tracking-widest text-kombi-cream/90 uppercase">Coffee Admin</span>
                </div>
            </a>
            <button type="button" onclick="toggleSidebar()" class="rounded-lg p-1.5 text-kombi-cream hover:bg-white/10 lg:hidden" aria-label="Fechar menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Navegação -->
        <nav class="px-4 py-6">
            <p class="mb-3 px-3 text-[11px] font-semibold tracking-wider text-kombi-cream/70 uppercase">
                Menu
            </p>
            <ul class="space-y-1.5">
                <li>
                    <a href="dashboard.php"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition <?= $activeMenu === 'dashboard' ? 'bg-kombi-cream text-kombi-brown shadow-sm' : 'text-kombi-cream hover:bg-white/10' ?>">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="estoque.php"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition <?= $activeMenu === 'produtos' ? 'bg-kombi-cream text-kombi-brown shadow-sm' : 'text-kombi-cream hover:bg-white/10' ?>">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span>Produtos</span>
                    </a>
                </li>
            </ul>

            <p class="mt-8 mb-3 px-3 text-[11px] font-semibold tracking-wider text-kombi-cream/70 uppercase">
                Geral
            </p>
            <ul class="space-y-1.5">
                <li>
                    <a href="estoque.php"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition <?= $activeMenu === 'estoque' ? 'bg-kombi-cream text-kombi-brown shadow-sm' : 'text-kombi-cream hover:bg-white/10' ?>">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span>Controle de Estoque</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Rodapé Sidebar / Sair -->
    <div class="border-t border-white/15 p-4">
        <a href="../logout.php"
           class="flex w-full items-center justify-center gap-2.5 rounded-xl bg-kombi-terracotta px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:opacity-90">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            <span>Sair</span>
        </a>
    </div>
</aside>