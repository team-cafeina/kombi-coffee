<?php
session_start();

$pageTitle = 'Novo Produto - KOMBI Coffee';
$activeMenu = 'produtos';

$erros = [];
$sucesso = false;

$dados = [
    'nome' => '',
    'codigo_barras' => '',
    'categoria' => '',
    'preco_custo' => '',
    'preco_venda' => '',
    'quantidade' => '',
    'estoque_minimo' => '',
    'unidade' => 'un',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados['nome'] = trim($_POST['nome'] ?? '');
    $dados['codigo_barras'] = trim($_POST['codigo_barras'] ?? '');
    $dados['categoria'] = trim($_POST['categoria'] ?? '');
    $dados['preco_custo'] = trim($_POST['preco_custo'] ?? '');
    $dados['preco_venda'] = trim($_POST['preco_venda'] ?? '');
    $dados['quantidade'] = trim($_POST['quantidade'] ?? '');
    $dados['estoque_minimo'] = trim($_POST['estoque_minimo'] ?? '');
    $dados['unidade'] = trim($_POST['unidade'] ?? 'un');

    if ($dados['nome'] === '') {
        $erros[] = 'O nome do produto é obrigatório.';
    }
    if ($dados['categoria'] === '') {
        $erros[] = 'Selecione uma categoria.';
    }
    if ($dados['preco_venda'] === '') {
        $erros[] = 'Informe o preço de venda.';
    }

    // Validação opcional de imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $extensoesPermitidas, true)) {
            $erros[] = 'Formato de imagem inválido. Utilize JPG, PNG ou WEBP.';
        }
    }

    if (empty($erros)) {
        // Aqui entra o INSERT via PDO no seu banco de dados
        $sucesso = true;
    }
}

require __DIR__ . '/../partials/admin-head.php';
?>

<div class="flex min-h-screen">
    <?php require __DIR__ . '/../partials/admin-sidebar.php'; ?>

    <!-- Área Principal -->
    <div class="flex flex-1 flex-col min-w-0">
        <!-- Header -->
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-kombi-brown/15 bg-kombi-cream/95 px-4 py-4 backdrop-blur sm:px-8">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="rounded-xl border border-kombi-brown/20 bg-white p-2 text-kombi-brown lg:hidden" aria-label="Abrir menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <nav class="flex items-center gap-1.5 text-xs text-kombi-brown/70">
                        <a href="estoque.php" class="hover:underline">Produtos</a>
                        <span>&gt;</span>
                        <span class="font-medium text-kombi-brown">Novo Produto</span>
                    </nav>
                    <h1 class="text-xl font-semibold text-kombi-brown sm:text-2xl">Novo Produto</h1>
                </div>
            </div>

            <!-- Barra de Busca Rápida do Topo -->
            <div class="hidden sm:block">
                <form action="estoque.php" method="GET" class="relative w-64">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-kombi-brown/50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                        </svg>
                    </span>
                    <input type="text"
                           name="busca"
                           placeholder="Buscar..."
                           class="w-full rounded-full border border-kombi-brown/20 bg-white py-2 pr-4 pl-9 text-xs text-kombi-brown placeholder-kombi-brown/50 focus:border-kombi-moss focus:outline-none">
                </form>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-8">
            <div class="mx-auto max-w-4xl">
                <!-- Mensagens de Validação / Sucesso -->
                <?php if (!empty($erros)): ?>
                    <div class="mb-6 rounded-2xl border border-kombi-terracotta/40 bg-kombi-terracotta/10 p-4 text-sm text-kombi-terracotta">
                        <ul class="list-disc pl-5 space-y-1">
                            <?php foreach ($erros as $erro): ?>
                                <li><?= htmlspecialchars($erro) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($sucesso): ?>
                    <div class="mb-6 flex items-center justify-between rounded-2xl border border-kombi-moss/40 bg-kombi-moss/15 p-4 text-sm font-medium text-kombi-brown">
                        <span>Produto cadastrado com sucesso no sistema!</span>
                        <a href="estoque.php" class="underline font-semibold">Voltar para o estoque</a>
                    </div>
                <?php endif; ?>

                <!-- Card do Formulário -->
                <div class="rounded-2xl border border-kombi-brown/15 bg-white p-6 shadow-sm sm:p-8">
                    <div class="mb-6 border-b border-kombi-brown/10 pb-4">
                        <h2 class="text-lg font-semibold text-kombi-brown">Novo Produto</h2>
                        <p class="mt-1 text-sm text-kombi-brown/70">
                            Preencha as informações do produto para cadastrá-lo no sistema.
                        </p>
                    </div>

                    <form method="POST" action="produto-novo.php" enctype="multipart/form-data" class="space-y-6">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <!-- Nome do produto -->
                            <div class="sm:col-span-2">
                                <label for="nome" class="mb-1.5 block text-sm font-medium text-kombi-brown">
                                    Nome do produto
                                </label>
                                <input type="text"
                                       id="nome"
                                       name="nome"
                                       value="<?= htmlspecialchars($dados['nome']) ?>"
                                       placeholder="Ex: Caramel Latte Gelado 300ml"
                                       required
                                       class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/35 px-4 py-2.5 text-sm text-kombi-brown placeholder-kombi-brown/45 focus:border-kombi-moss focus:bg-white focus:outline-none">
                            </div>

                            <!-- Código de barras -->
                            <div>
                                <label for="codigo_barras" class="mb-1.5 block text-sm font-medium text-kombi-brown">
                                    Código de barras
                                </label>
                                <input type="text"
                                       id="codigo_barras"
                                       name="codigo_barras"
                                       value="<?= htmlspecialchars($dados['codigo_barras']) ?>"
                                       placeholder="000-000-00"
                                       class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/35 px-4 py-2.5 text-sm text-kombi-brown placeholder-kombi-brown/45 focus:border-kombi-moss focus:bg-white focus:outline-none">
                            </div>

                            <!-- Categoria -->
                            <div>
                                <label for="categoria" class="mb-1.5 block text-sm font-medium text-kombi-brown">
                                    Categoria
                                </label>
                                <select id="categoria"
                                        name="categoria"
                                        required
                                        class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/35 px-4 py-2.5 text-sm text-kombi-brown focus:border-kombi-moss focus:bg-white focus:outline-none">
                                    <option value="">Selecione uma categoria</option>
                                    <option value="Cafés" <?= $dados['categoria'] === 'Cafés' ? 'selected' : '' ?>>Cafés</option>
                                    <option value="ICE Lattes" <?= $dados['categoria'] === 'ICE Lattes' ? 'selected' : '' ?>>ICE Lattes</option>
                                    <option value="Utilidades" <?= $dados['categoria'] === 'Utilidades' ? 'selected' : '' ?>>Utilidades</option>
                                    <option value="Acompanhamentos" <?= $dados['categoria'] === 'Acompanhamentos' ? 'selected' : '' ?>>Acompanhamentos</option>
                                </select>
                            </div>

                            <!-- Preço de custo -->
                            <div>
                                <label for="preco_custo" class="mb-1.5 block text-sm font-medium text-kombi-brown">
                                    Preço de custo
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-sm font-medium text-kombi-brown/60">R$</span>
                                    <input type="text"
                                           id="preco_custo"
                                           name="preco_custo"
                                           value="<?= htmlspecialchars($dados['preco_custo']) ?>"
                                           placeholder="0,00"
                                           class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/35 py-2.5 pr-4 pl-10 text-sm text-kombi-brown placeholder-kombi-brown/45 focus:border-kombi-moss focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <!-- Preço de venda -->
                            <div>
                                <label for="preco_venda" class="mb-1.5 block text-sm font-medium text-kombi-brown">
                                    Preço de venda
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-sm font-medium text-kombi-brown/60">R$</span>
                                    <input type="text"
                                           id="preco_venda"
                                           name="preco_venda"
                                           value="<?= htmlspecialchars($dados['preco_venda']) ?>"
                                           placeholder="0,00"
                                           required
                                           class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/35 py-2.5 pr-4 pl-10 text-sm text-kombi-brown placeholder-kombi-brown/45 focus:border-kombi-moss focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <!-- Quantidade em estoque -->
                            <div>
                                <label for="quantidade" class="mb-1.5 block text-sm font-medium text-kombi-brown">
                                    Quantidade em estoque
                                </label>
                                <input type="number"
                                       id="quantidade"
                                       name="quantidade"
                                       min="0"
                                       value="<?= htmlspecialchars($dados['quantidade']) ?>"
                                       placeholder="0"
                                       class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/35 px-4 py-2.5 text-sm text-kombi-brown placeholder-kombi-brown/45 focus:border-kombi-moss focus:bg-white focus:outline-none">
                            </div>

                            <!-- Estoque mínimo -->
                            <div>
                                <label for="estoque_minimo" class="mb-1.5 block text-sm font-medium text-kombi-brown">
                                    Estoque mínimo
                                </label>
                                <input type="number"
                                       id="estoque_minimo"
                                       name="estoque_minimo"
                                       min="0"
                                       value="<?= htmlspecialchars($dados['estoque_minimo']) ?>"
                                       placeholder="10"
                                       class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/35 px-4 py-2.5 text-sm text-kombi-brown placeholder-kombi-brown/45 focus:border-kombi-moss focus:bg-white focus:outline-none">
                            </div>

                            <!-- Unidade -->
                            <div class="sm:col-span-2">
                                <label for="unidade" class="mb-1.5 block text-sm font-medium text-kombi-brown">
                                    Unidade
                                </label>
                                <select id="unidade"
                                        name="unidade"
                                        class="w-full rounded-xl border border-kombi-brown/20 bg-kombi-cream/35 px-4 py-2.5 text-sm text-kombi-brown focus:border-kombi-moss focus:bg-white focus:outline-none">
                                    <option value="un" <?= $dados['unidade'] === 'un' ? 'selected' : '' ?>>Unidade (un)</option>
                                    <option value="kg" <?= $dados['unidade'] === 'kg' ? 'selected' : '' ?>>Quilograma (kg)</option>
                                    <option value="g" <?= $dados['unidade'] === 'g' ? 'selected' : '' ?>>Grama (g)</option>
                                    <option value="l" <?= $dados['unidade'] === 'l' ? 'selected' : '' ?>>Litro (L)</option>
                                    <option value="ml" <?= $dados['unidade'] === 'ml' ? 'selected' : '' ?>>Mililitro (ml)</option>
                                    <option value="cx" <?= $dados['unidade'] === 'cx' ? 'selected' : '' ?>>Caixa (cx)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Área de Upload: Adicionar imagem do produto -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-kombi-brown">
                                Adicionar imagem do produto
                            </label>
                            <div id="dropzone"
                                 class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-kombi-brown/25 bg-kombi-cream/35 px-6 py-8 text-center transition hover:border-kombi-moss hover:bg-kombi-cream/60">
                                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-kombi-moss/15 text-kombi-moss">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-kombi-brown">
                                    Arraste e solte uma imagem aqui
                                </p>
                                <p class="mt-1 text-xs text-kombi-brown/65">
                                    ou clique para selecionar
                                </p>

                                <input type="file"
                                       id="imagem"
                                       name="imagem"
                                       accept="image/png, image/jpeg, image/webp"
                                       class="hidden"
                                       onchange="atualizarNomeArquivo(this)">

                                <button type="button"
                                        onclick="document.getElementById('imagem').click()"
                                        class="mt-4 rounded-full border border-kombi-brown/30 bg-white px-5 py-2 text-xs font-semibold text-kombi-brown shadow-sm transition hover:bg-kombi-cream">
                                    Selecionar imagem
                                </button>

                                <p id="nomeArquivoSelecionado" class="mt-2.5 text-xs font-medium text-kombi-moss hidden"></p>
                            </div>
                        </div>

                        <!-- Botões de Ação (Cancelar / Salvar) -->
                        <div class="flex flex-col-reverse items-center justify-end gap-3 border-t border-kombi-brown/10 pt-6 sm:flex-row">
                            <a href="estoque.php"
                               class="w-full rounded-full border border-kombi-brown/25 bg-white px-7 py-2.5 text-center text-sm font-medium text-kombi-brown transition hover:bg-kombi-cream sm:w-auto">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="w-full rounded-full bg-kombi-brown px-8 py-2.5 text-sm font-medium text-kombi-cream shadow-sm transition hover:bg-kombi-brown-dark sm:w-auto">
                                Salvar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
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

function atualizarNomeArquivo(input) {
    const label = document.getElementById('nomeArquivoSelecionado');
    if (input.files && input.files[0]) {
        label.textContent = 'Arquivo selecionado: ' + input.files[0].name;
        label.classList.remove('hidden');
    }
}

// Suporte a arrastar e soltar (Drag & Drop)
const dropzone = document.getElementById('dropzone');
const fileInput = document.getElementById('imagem');

['dragenter', 'dragover'].forEach(evt => {
    dropzone.addEventListener(evt, e => {
        e.preventDefault();
        dropzone.classList.add('border-kombi-moss', 'bg-kombi-cream/80');
    });
});

['dragleave', 'drop'].forEach(evt => {
    dropzone.addEventListener(evt, e => {
        e.preventDefault();
        dropzone.classList.remove('border-kombi-moss', 'bg-kombi-cream/80');
    });
});

dropzone.addEventListener('drop', e => {
    if (e.dataTransfer.files.length) {
        fileInput.files = e.dataTransfer.files;
        atualizarNomeArquivo(fileInput);
    }
});
</script>
</body>
</html>