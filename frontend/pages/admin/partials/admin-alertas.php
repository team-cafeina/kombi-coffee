<?php

/**
 * Alertas padrão do painel. Usa, se existirem: $success, $error (string|null) e $erros (array de strings).
 */
?>
<?php if (!empty($success)): ?>
    <div class="mb-6 flex items-center justify-between gap-3 rounded-lg border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700" role="alert">
        <span><?= htmlspecialchars($success) ?></span>
        <button type="button" onclick="this.parentElement.remove()" class="text-lg leading-none opacity-60 hover:opacity-100" aria-label="Fechar">&times;</button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="mb-6 flex items-center justify-between gap-3 rounded-lg border border-red-100 bg-red-50 px-4 py-3 text-sm font-medium text-red-600" role="alert">
        <span><?= htmlspecialchars($error) ?></span>
        <button type="button" onclick="this.parentElement.remove()" class="text-lg leading-none opacity-60 hover:opacity-100" aria-label="Fechar">&times;</button>
    </div>
<?php endif; ?>

<?php if (!empty($erros)): ?>
    <div class="mb-6 rounded-lg border border-red-100 bg-red-50 p-4 text-sm text-red-600" role="alert">
        <ul class="list-disc space-y-1 pl-5">
            <?php foreach ($erros as $erroItem): ?>
                <li><?= htmlspecialchars($erroItem) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
