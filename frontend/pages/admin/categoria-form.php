<?php

declare(strict_types=1);

/** Cadastro e edição de categoria. */

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');
$user = $auth->user();

$categoriaModel = new Categoria($pdo);

$id = (int) (filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
$categoria = null;

if ($id > 0) {
    $categoria = $categoriaModel->find($id);

    if ($categoria === null) {
        flash('error', 'Categoria não encontrada.');
        redirect('categorias.php');
    }
}

$nome = (string) ($categoria['nome'] ?? '');
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    $nome = trim((string) ($_POST['nome'] ?? ''));

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        $erros[] = 'Sessão expirada. Recarregue a página e tente novamente.';
    }

    if ($nome === '') {
        $erros[] = 'Informe o nome da categoria.';
    }

    if (mb_strlen($nome) > 60) {
        $erros[] = 'O nome deve ter no máximo 60 caracteres.';
    }

    if ($erros === []) {
        try {
            if ($id > 0) {
                $categoriaModel->update($id, $nome);
                flash('success', 'Categoria atualizada com sucesso.');
            } else {
                $categoriaModel->create($nome);
                flash('success', 'Categoria cadastrada com sucesso.');
            }

            redirect('categorias.php');
        } catch (PDOException $erro) {
            $erros[] = 'Já existe uma categoria com esse nome.';
        }
    }
}

$pageTitle = $id > 0 ? 'Editar categoria' : 'Nova categoria';
$activeMenu = 'categorias';
$breadcrumb = [['label' => 'Categorias', 'href' => 'categorias.php'], ['label' => $pageTitle]];
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<form method="post" action="categoria-form.php<?= $id > 0 ? '?id=' . $id : '' ?>" class="flex min-h-full flex-col">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

    <div class="max-w-xl">
        <?php require __DIR__ . '/partials/admin-alertas.php'; ?>

        <div class="k-card p-6">
            <h2 class="text-lg font-semibold text-gray-800"><?= e($pageHeading) ?></h2>
            <p class="mb-6 text-xs text-gray-500">Ex.: Cafés, Bebidas Frias, Salgados, Doces.</p>

            <label for="nome" class="k-label">Nome da categoria</label>
            <input type="text" id="nome" name="nome" value="<?= e($nome) ?>" maxlength="60"
                   placeholder="Ex.: Bolos e tortas" required class="k-input">
        </div>
    </div>

    <div class="mt-8 flex justify-end gap-4 border-t border-gray-200 pt-5">
        <a href="categorias.php" class="k-btn-cancel min-w-[110px]">Cancelar</a>
        <button type="submit" class="k-btn-primary min-w-[130px]">Salvar</button>
    </div>
</form>

<?php require __DIR__ . '/partials/admin-layout-fim.php'; ?>
