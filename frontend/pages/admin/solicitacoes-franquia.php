<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');
$solicitacoes = (new SolicitacaoFranquia($pdo))->all();
$success = get_flash('success');
$error = get_flash('error');

$pageTitle = 'Interessados em franquia';
$activeMenu = 'franquias';
$pageSubtitle = 'Mensagens enviadas pelo formulário público da KOMBI Coffee.';
require __DIR__ . '/partials/admin-layout-inicio.php';
?>

<?php require __DIR__ . '/partials/admin-alertas.php'; ?>

<section class="k-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="k-table">
            <thead>
                <tr>
                    <th class="!text-left">Contato</th>
                    <th class="!text-left">Mensagem</th>
                    <th>Recebida em</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($solicitacoes === []): ?>
                    <tr><td colspan="5" class="!py-10 text-gray-500">Ainda não há solicitações de franquia.</td></tr>
                <?php else: ?>
                    <?php foreach ($solicitacoes as $solicitacao): ?>
                        <tr>
                            <td class="!text-left">
                                <p class="font-semibold text-gray-800"><?= e($solicitacao['nome']) ?></p>
                                <a class="text-kombi-moss hover:underline" href="mailto:<?= e($solicitacao['email']) ?>"><?= e($solicitacao['email']) ?></a>
                            </td>
                            <td class="!text-left whitespace-normal"> <?= nl2br(e($solicitacao['mensagem'])) ?></td>
                            <td class="whitespace-nowrap"><?= date('d/m/Y H:i', strtotime((string) $solicitacao['created_at'])) ?></td>
                            <td>
                                <form method="post" action="solicitacao-franquia-acao.php" class="flex items-center gap-2">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $solicitacao['id'] ?>">
                                    <input type="hidden" name="acao" value="status">
                                    <select name="status" class="k-input min-w-40" aria-label="Status da solicitação de <?= e($solicitacao['nome']) ?>">
                                        <?php foreach (SolicitacaoFranquia::STATUS as $valor => $rotulo): ?>
                                            <option value="<?= e($valor) ?>" <?= $solicitacao['status'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="k-btn-secondary">Salvar</button>
                                </form>
                            </td>
                            <td>
                                <form method="post" action="solicitacao-franquia-acao.php" onsubmit="return confirm('Excluir esta solicitação?');">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $solicitacao['id'] ?>">
                                    <input type="hidden" name="acao" value="excluir">
                                    <button type="submit" class="k-icon-btn" aria-label="Excluir solicitação de <?= e($solicitacao['nome']) ?>" title="Excluir solicitação">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/partials/admin-layout-fim.php'; ?>
