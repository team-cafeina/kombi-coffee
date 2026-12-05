<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');

$user = $auth->user();
$produtoModel = new Produto($pdo);
$categorias = $produtoModel->categorias();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$produto = null;

if ($id > 0) {
    $produto = $produtoModel->find($id);

    if ($produto === null) {
        flash('error', 'Produto não encontrado.');
        redirect('produtos.php');
    }
}

$erros = [];

$form = [
    'nome' => (string) ($produto['nome'] ?? ''),
    'sku' => (string) ($produto['sku'] ?? ''),
    'categoria_id' => (string) ($produto['categoria_id'] ?? ''),
    'descricao' => (string) ($produto['descricao'] ?? ''),
    'preco_venda' => $produto !== null
        ? number_format((float) $produto['preco_venda'], 2, ',', '')
        : '',
    'preco_custo' => $produto !== null
        ? number_format((float) $produto['preco_custo'], 2, ',', '')
        : '',
    'estoque' => (string) ($produto['estoque'] ?? '0'),
    'estoque_minimo' => (string) ($produto['estoque_minimo'] ?? '5'),
    'status' => (string) ($produto['status'] ?? 'disponivel'),
    'imagem' => (string) ($produto['imagem'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nome'] = trim((string) ($_POST['nome'] ?? ''));
    $form['sku'] = strtoupper(trim((string) ($_POST['sku'] ?? '')));
    $form['categoria_id'] = trim((string) ($_POST['categoria_id'] ?? ''));
    $form['descricao'] = trim((string) ($_POST['descricao'] ?? ''));
    $form['preco_venda'] = trim((string) ($_POST['preco_venda'] ?? ''));
    $form['preco_custo'] = trim((string) ($_POST['preco_custo'] ?? ''));
    $form['estoque'] = trim((string) ($_POST['estoque'] ?? ''));
    $form['estoque_minimo'] = trim((string) ($_POST['estoque_minimo'] ?? ''));
    $form['status'] = trim((string) ($_POST['status'] ?? ''));
    $form['imagem'] = trim((string) ($_POST['imagem'] ?? ''));

    // Upload opcional: sobrescreve o campo de texto com o caminho do arquivo enviado.
    if (
        isset($_FILES['imagem_arquivo'])
        && is_array($_FILES['imagem_arquivo'])
        && ($_FILES['imagem_arquivo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
    ) {
        $arquivo = $_FILES['imagem_arquivo'];

        if (($arquivo['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $erros[] = 'Falha ao enviar a imagem. Tente novamente.';
        } elseif (($arquivo['size'] ?? 0) > 2 * 1024 * 1024) {
            $erros[] = 'A imagem deve ter no máximo 2 MB.';
        } else {
            $info = new finfo(FILEINFO_MIME_TYPE);
            $mime = (string) $info->file($arquivo['tmp_name']);
            $extensoes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            if (!isset($extensoes[$mime])) {
                $erros[] = 'Formato inválido. Use uma imagem JPG, PNG ou WebP.';
            } else {
                $pasta = dirname(__DIR__, 2) . '/assets/images/produtos';

                if (!is_dir($pasta) && !mkdir($pasta, 0775, true) && !is_dir($pasta)) {
                    $erros[] = 'Não foi possível criar a pasta de imagens.';
                } else {
                    $nomeArquivo = 'produto-' . bin2hex(random_bytes(8)) . '.' . $extensoes[$mime];

                    if (move_uploaded_file($arquivo['tmp_name'], $pasta . '/' . $nomeArquivo)) {
                        $form['imagem'] = 'assets/images/produtos/' . $nomeArquivo;
                    } else {
                        $erros[] = 'Não foi possível salvar a imagem enviada.';
                    }
                }
            }
        }
    }

    $token = (string) ($_POST['csrf_token'] ?? '');

    $categoriaId = filter_var($form['categoria_id'], FILTER_VALIDATE_INT);
    $precoVenda = filter_var(str_replace(',', '.', $form['preco_venda']), FILTER_VALIDATE_FLOAT);
    $precoCusto = filter_var(str_replace(',', '.', $form['preco_custo']), FILTER_VALIDATE_FLOAT);
    $estoque = filter_var($form['estoque'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $estoqueMinimo = filter_var($form['estoque_minimo'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        $erros[] = 'Sessão expirada. Recarregue a página e tente novamente.';
    }

    if ($form['nome'] === '') {
        $erros[] = 'Informe o nome do produto.';
    }

    if ($form['sku'] === '') {
        $erros[] = 'Informe o SKU do produto.';
    }

    $categoriaIds = array_map(
        static fn (array $categoria): int => (int) $categoria['id'],
        $categorias
    );

    if ($categoriaId === false || !in_array((int) $categoriaId, $categoriaIds, true)) {
        $erros[] = 'Selecione uma categoria válida.';
    }

    if ($precoVenda === false || $precoVenda < 0) {
        $erros[] = 'Informe um preço de venda válido.';
    }

    if ($precoCusto === false || $precoCusto < 0) {
        $erros[] = 'Informe um preço de custo válido.';
    }

    if ($estoque === false) {
        $erros[] = 'Informe um estoque válido (número inteiro maior ou igual a zero).';
    }

    if ($estoqueMinimo === false) {
        $erros[] = 'Informe um estoque mínimo válido (número inteiro maior ou igual a zero).';
    }

    $statusPermitidos = ['disponivel', 'indisponivel', 'esgotado'];

    if (!in_array($form['status'], $statusPermitidos, true)) {
        $erros[] = 'Selecione um status válido.';
    }

    if ($form['sku'] !== '') {
        $existente = $produtoModel->findBySku($form['sku']);

        if ($existente !== null && (int) $existente['id'] !== $id) {
            $erros[] = 'Já existe um produto com esse SKU.';
        }
    }

    if ($erros === []) {
        $dados = [
            'categoria_id' => (int) $categoriaId,
            'sku' => $form['sku'],
            'nome' => $form['nome'],
            'descricao' => $form['descricao'] !== '' ? $form['descricao'] : null,
            'preco_venda' => (float) $precoVenda,
            'preco_custo' => (float) $precoCusto,
            'estoque' => (int) $estoque,
            'estoque_minimo' => (int) $estoqueMinimo,
            'status' => $form['status'],
            'imagem' => $form['imagem'] !== '' ? $form['imagem'] : null,
        ];

        try {
            if ($id > 0) {
                $produtoModel->update($id, $dados);
                flash('success', 'Produto atualizado com sucesso.');
            } else {
                $produtoModel->create($dados);
                flash('success', 'Produto cadastrado com sucesso.');
            }

            redirect('produtos.php');
        } catch (PDOException $exception) {
            $erros[] = 'Não foi possível salvar o produto. Verifique se o SKU já existe.';
        }
    }
}

$srcImagem = trim($form['imagem']);
if ($srcImagem !== '' && preg_match('#^https?://#i', $srcImagem) !== 1) {
    $srcImagem = '../../' . ltrim($srcImagem, '/');
}

$pageTitle = $id > 0 ? 'Editar produto' : 'Novo produto';
$activeMenu = 'produtos';
$breadcrumb = [['label' => 'Produtos', 'href' => 'produtos.php'], ['label' => $pageTitle]];
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<form
    method="post"
    action="produto-form.php<?= $id > 0 ? '?id=' . $id : '' ?>"
    enctype="multipart/form-data"
>
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

    <?php require __DIR__ . '/partials/admin-alertas.php'; ?>

    <div class="grid grid-cols-1 gap-8 xl:grid-cols-5">
        <!-- Dados do produto -->
        <div class="k-card p-6 xl:col-span-3">
            <h2 class="text-lg font-semibold text-gray-800"><?= e($pageHeading) ?></h2>
            <p class="mb-6 text-xs text-gray-500">
                <?= $id > 0 ? 'Atualize as informações do produto.' : 'Preencha as informações do produto para cadastrá-lo no sistema.' ?>
            </p>

            <div class="grid grid-cols-1 gap-x-5 gap-y-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nome" class="k-label">Nome do produto</label>
                    <input type="text" class="k-input" id="nome" name="nome" value="<?= e($form['nome']) ?>" required>
                </div>

                <div>
                    <label for="sku" class="k-label">Código (SKU)</label>
                    <input type="text" class="k-input" id="sku" name="sku" value="<?= e($form['sku']) ?>" placeholder="Ex.: CAF-003" required>
                </div>

                <div>
                    <label for="categoria_id" class="k-label">Categoria</label>
                    <select class="k-input" id="categoria_id" name="categoria_id" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= (int) $categoria['id'] ?>" <?= (string) $categoria['id'] === (string) $form['categoria_id'] ? 'selected' : '' ?>>
                                <?= e($categoria['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="preco_custo" class="k-label">Preço de custo (R$)</label>
                    <input type="text" inputmode="decimal" class="k-input" id="preco_custo" name="preco_custo" value="<?= e($form['preco_custo']) ?>" placeholder="0,00">
                </div>

                <div>
                    <label for="preco_venda" class="k-label">Preço de venda (R$)</label>
                    <input type="text" inputmode="decimal" class="k-input" id="preco_venda" name="preco_venda" value="<?= e($form['preco_venda']) ?>" placeholder="0,00" required>
                </div>

                <div>
                    <label for="estoque" class="k-label">Quantidade em estoque</label>
                    <input type="number" min="0" class="k-input" id="estoque" name="estoque" value="<?= e($form['estoque']) ?>" required>
                </div>

                <div>
                    <label for="estoque_minimo" class="k-label">Estoque mínimo</label>
                    <input type="number" min="0" class="k-input" id="estoque_minimo" name="estoque_minimo" value="<?= e($form['estoque_minimo']) ?>" required>
                </div>

                <div>
                    <label for="status" class="k-label">Status</label>
                    <select class="k-input" id="status" name="status" required>
                        <option value="disponivel" <?= $form['status'] === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
                        <option value="indisponivel" <?= $form['status'] === 'indisponivel' ? 'selected' : '' ?>>Indisponível</option>
                        <option value="esgotado" <?= $form['status'] === 'esgotado' ? 'selected' : '' ?>>Esgotado</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="descricao" class="k-label">Descrição</label>
                    <textarea class="k-input" id="descricao" name="descricao" rows="3"><?= e($form['descricao']) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Imagem -->
        <div class="flex flex-col gap-4 xl:col-span-2">
            <div class="relative flex min-h-[260px] flex-1 flex-col items-center justify-center rounded-xl border-2 border-dashed border-kombi-brown/50 bg-white p-6 text-center shadow-sm transition hover:bg-kombi-page/60">
                <input type="file" id="imagem_arquivo" name="imagem_arquivo" accept="image/jpeg,image/png,image/webp"
                       class="absolute inset-0 h-full w-full cursor-pointer opacity-0" aria-label="Selecionar imagem do produto">

                <img id="previewImagem" src="<?= e($srcImagem) ?>" alt="Prévia da imagem do produto"
                     class="mb-4 max-h-36 rounded-lg object-contain <?= $srcImagem === '' ? 'hidden' : '' ?>">

                <svg id="iconeUpload" class="mb-4 h-12 w-12 text-gray-500 <?= $srcImagem !== '' ? 'hidden' : '' ?>" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h9l3 3v15H6V3Zm6 6v7m0-7-3 3m3-3 3 3"/>
                </svg>
                <p class="text-sm font-semibold text-gray-800">Adicionar imagem do produto</p>
                <p id="nomeArquivo" class="mt-1 text-xs text-gray-500">Arraste e solte uma imagem aqui<br>ou clique para selecionar (JPG, PNG ou WebP, até 2 MB)</p>
                <span class="k-btn-outline pointer-events-none mt-5 !py-2 text-xs">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 16-5-5-9 9"/></svg>
                    Selecionar imagem
                </span>
            </div>

            <div>
                <label for="imagem" class="k-label">Ou informe o caminho da imagem</label>
                <input type="text" class="k-input" id="imagem" name="imagem" value="<?= e($form['imagem']) ?>" placeholder="assets/images/produtos/exemplo.jpg">
            </div>
        </div>
    </div>

    <div class="mt-8 flex justify-end gap-4 border-t border-gray-200 pt-5">
        <a href="produtos.php" class="k-btn-cancel min-w-[110px]">Cancelar</a>
        <button type="submit" class="k-btn-primary min-w-[130px]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm6 6 2 2 4-4"/></svg>
            Salvar
        </button>
    </div>
</form>

<script>
document.getElementById('imagem_arquivo').addEventListener('change', function () {
    const arquivo = this.files[0];
    if (!arquivo) {
        return;
    }
    const preview = document.getElementById('previewImagem');
    preview.src = URL.createObjectURL(arquivo);
    preview.classList.remove('hidden');
    document.getElementById('iconeUpload').classList.add('hidden');
    document.getElementById('nomeArquivo').textContent = arquivo.name;
});
</script>

<?php require __DIR__ . '/partials/admin-layout-fim.php'; ?>
