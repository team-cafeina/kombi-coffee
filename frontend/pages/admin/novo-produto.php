<?php

declare(strict_types=1);

/** Rota antiga mantida para encaminhar ao formulário integrado atual. */
require_once __DIR__ . '/../../../backend/config/bootstrap.php';

$auth = new Auth($pdo);
$auth->requireLogin('../login.php');

redirect('produto-form.php');
