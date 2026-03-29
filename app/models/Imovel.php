<?php
class Imovel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(string $busca = '', int $limit = 0, int $offset = 0): array
    {
        $params = [];
        $where  = '';

        if (!empty($busca)) {
            $where    = 'WHERE i.logradouro LIKE :busca OR i.bairro LIKE :busca OR p.nome LIKE :busca';
            $params[':busca'] = '%' . $busca . '%';
        }

        $sql = "SELECT i.*, p.nome AS proprietario_nome
                FROM imoveis i
                INNER JOIN pessoas p ON p.id = i.pessoa_id
                {$where}
                ORDER BY i.logradouro ASC";

        if ($limit > 0) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }

        if ($limit > 0) {
            $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT i.*, p.nome AS proprietario_nome
             FROM imoveis i
             INNER JOIN pessoas p ON p.id = i.pessoa_id
             WHERE i.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function count(string $busca = ''): int
    {
        if (!empty($busca)) {
            $stmt = $this->db->prepare(
                'SELECT COUNT(*) FROM imoveis i
                 INNER JOIN pessoas p ON p.id = i.pessoa_id
                 WHERE i.logradouro LIKE :busca OR i.bairro LIKE :busca OR p.nome LIKE :busca'
            );
            $stmt->execute([':busca' => '%' . $busca . '%']);
        } else {
            $stmt = $this->db->query('SELECT COUNT(*) FROM imoveis');
        }
        return (int)$stmt->fetchColumn();
    }

    public function create(array $dados): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO imoveis (logradouro, numero, bairro, complemento, pessoa_id)
             VALUES (:logradouro, :numero, :bairro, :complemento, :pessoa_id)'
        );
        $stmt->execute([
            ':logradouro'  => $dados['logradouro'],
            ':numero'      => $dados['numero'],
            ':bairro'      => $dados['bairro'],
            ':complemento' => $dados['complemento'] ?: null,
            ':pessoa_id'   => $dados['pessoa_id'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $dados): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE imoveis
             SET logradouro = :logradouro, numero = :numero, bairro = :bairro,
                 complemento = :complemento, pessoa_id = :pessoa_id
             WHERE id = :id'
        );
        return $stmt->execute([
            ':logradouro'  => $dados['logradouro'],
            ':numero'      => $dados['numero'],
            ':bairro'      => $dados['bairro'],
            ':complemento' => $dados['complemento'] ?: null,
            ':pessoa_id'   => $dados['pessoa_id'],
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM imoveis WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
