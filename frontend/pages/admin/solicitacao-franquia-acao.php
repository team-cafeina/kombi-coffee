<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('solicitacoes-franquia.php');
}

$token = (string) ($_POST['csrf_token'] ?? '');
if ($token === '' || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    flash('error', 'Token de segurança inválido. Tente novamente.');
    redirect('solicitacoes-franquia.php');
}

$id = (int) (filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0);
$acao = (string) ($_POST['acao'] ?? '');
$model = new SolicitacaoFranquia($pdo);

try {
    if ($id < 1) {
        throw new InvalidArgumentException('Solicitação inválida.');
    }

    if ($acao === 'status') {
        $model->atualizarStatus($id, (string) ($_POST['status'] ?? ''));
        flash('success', 'Status da solicitação atualizado.');
    } elseif ($acao === 'excluir') {
        $model->excluir($id);
        flash('success', 'Solicitação excluída.');
    } else {
        throw new InvalidArgumentException('Ação inválida.');
    }
} catch (InvalidArgumentException $erro) {
    flash('error', $erro->getMessage());
}

redirect('solicitacoes-franquia.php');
