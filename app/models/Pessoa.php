<?php
class Pessoa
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
            $where    = 'WHERE nome LIKE :busca OR cpf LIKE :busca';
            $params[':busca'] = '%' . $busca . '%';
        }

        $sql = "SELECT * FROM pessoas {$where} ORDER BY nome ASC";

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
        $stmt = $this->db->prepare('SELECT * FROM pessoas WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByCpf(string $cpf): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM pessoas WHERE cpf = ? LIMIT 1');
        $stmt->execute([$cpf]);
        return $stmt->fetch();
    }

    public function count(string $busca = ''): int
    {
        if (!empty($busca)) {
            $stmt = $this->db->prepare(
                'SELECT COUNT(*) FROM pessoas WHERE nome LIKE :busca OR cpf LIKE :busca'
            );
            $stmt->execute([':busca' => '%' . $busca . '%']);
        } else {
            $stmt = $this->db->query('SELECT COUNT(*) FROM pessoas');
        }
        return (int)$stmt->fetchColumn();
    }

    public function create(array $dados): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pessoas (nome, data_nascimento, cpf, sexo, telefone, email)
             VALUES (:nome, :data_nascimento, :cpf, :sexo, :telefone, :email)'
        );
        $stmt->execute([
            ':nome'            => $dados['nome'],
            ':data_nascimento' => $dados['data_nascimento'],
            ':cpf'             => $dados['cpf'],
            ':sexo'            => $dados['sexo'],
            ':telefone'        => $dados['telefone'] ?: null,
            ':email'           => $dados['email']    ?: null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $dados): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE pessoas
             SET nome = :nome, data_nascimento = :data_nascimento, cpf = :cpf,
                 sexo = :sexo, telefone = :telefone, email = :email
             WHERE id = :id'
        );
        return $stmt->execute([
            ':nome'            => $dados['nome'],
            ':data_nascimento' => $dados['data_nascimento'],
            ':cpf'             => $dados['cpf'],
            ':sexo'            => $dados['sexo'],
            ':telefone'        => $dados['telefone'] ?: null,
            ':email'           => $dados['email']    ?: null,
            ':id'              => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM pessoas WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function formatarCpf(string $cpf): string
    {
        $cpf = preg_replace('/\D/', '', $cpf);
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $cpf);
    }
}
