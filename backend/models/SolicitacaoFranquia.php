<?php

declare(strict_types=1);

/** Solicitações enviadas pelo formulário público de franquias. */
final class SolicitacaoFranquia
{
    public const STATUS = [
        'nova' => 'Nova',
        'em_atendimento' => 'Em atendimento',
        'concluida' => 'Concluída',
    ];

    public function __construct(private PDO $pdo)
    {
    }

    public function criar(string $nome, string $email, string $mensagem): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO solicitacoes_franquia (nome, email, mensagem)
             VALUES (:nome, :email, :mensagem)'
        );
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'mensagem' => $mensagem,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function all(): array
    {
        return $this->pdo
            ->query('SELECT id, nome, email, mensagem, status, created_at
                     FROM solicitacoes_franquia
                     ORDER BY created_at DESC, id DESC')
            ->fetchAll();
    }

    public function atualizarStatus(int $id, string $status): bool
    {
        if (!array_key_exists($status, self::STATUS)) {
            throw new InvalidArgumentException('Status inválido.');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE solicitacoes_franquia SET status = :status WHERE id = :id'
        );

        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM solicitacoes_franquia WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
