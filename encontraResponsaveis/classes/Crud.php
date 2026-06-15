<?php
class Crud
{
    private PDO $conn;
    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }
    public function inserirEstudante(string $nome,string $curso,int $ano_ingresso): bool {
        $sql = "INSERT INTO estudante(nome,curso,ano_ingresso) VALUES (:nome,:curso,:ano_ingresso)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':nome',$nome);
        $stmt->bindValue(':curso',$curso);
        $stmt->bindValue(':ano_ingresso',$ano_ingresso);
        return $stmt->execute();
    }

    public function listarEstudantes(): array
    {
        $sql = "SELECT id,nome,curso,ano_ingresso FROM estudante ORDER BY nome ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

public function atualizarEstudante(int $id, string $nome, string $curso, int $ano_ingresso): bool
{
    $sql = "UPDATE estudante 
            SET nome = :nome, 
                curso = :curso, 
                ano_ingresso = :ano_ingresso
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':curso', $curso);
    $stmt->bindValue(':ano_ingresso', $ano_ingresso, PDO::PARAM_INT);

    return $stmt->execute();
}

  public function excluirEstudante(int $id): bool
{
    $sql = "DELETE FROM estudante WHERE id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    return $stmt->execute();
}

    public function pesquisarEstudantes(string $termo): array
{
    $sql = "SELECT id, nome, curso, ano_ingresso
            FROM estudante
            WHERE nome LIKE :termo
               OR curso LIKE :termo
               OR ano_ingresso LIKE :termo
            ORDER BY nome";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':termo', "%$termo%");
    $stmt->execute();

    return $stmt->fetchAll();
}
public function buscarEstudantePorId(int $id): ?object
{
    $sql = "SELECT id, nome, curso, ano_ingresso 
            FROM estudante 
            WHERE id = :id 
            LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $resultado = $stmt->fetch();

    return $resultado ?: null;
}
public function inserirResponsavel(int $estudante_id, string $nome, string $telefone, string $parentesco): bool
{
    $sql = "INSERT INTO responsavel(estudante_id, nome, telefone, parentesco)
            VALUES (:estudante_id, :nome, :telefone, :parentesco)";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':estudante_id', $estudante_id, PDO::PARAM_INT);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':telefone', $telefone);
    $stmt->bindValue(':parentesco', $parentesco);

    return $stmt->execute();
}

public function listarResponsaveis(): array
{
    $sql = "SELECT 
                responsavel.id,
                responsavel.nome,
                responsavel.telefone,
                responsavel.parentesco,
                estudante.nome AS estudante_nome
            FROM responsavel
            INNER JOIN estudante ON responsavel.estudante_id = estudante.id
            ORDER BY responsavel.nome";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

public function pesquisarResponsaveis(string $termo): array
{
    $sql = "SELECT 
                responsavel.id,
                responsavel.nome,
                responsavel.telefone,
                responsavel.parentesco,
                estudante.nome AS estudante_nome
            FROM responsavel
            INNER JOIN estudante ON responsavel.estudante_id = estudante.id
            WHERE responsavel.nome LIKE :termo
               OR responsavel.telefone LIKE :termo
               OR responsavel.parentesco LIKE :termo
               OR estudante.nome LIKE :termo
            ORDER BY responsavel.nome";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':termo', "%$termo%");
    $stmt->execute();

    return $stmt->fetchAll();
}
public function buscarResponsavelPorId(int $id): ?object
{
    $sql = "SELECT id, estudante_id, nome, telefone, parentesco
            FROM responsavel
            WHERE id = :id
            LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $resultado = $stmt->fetch();

    return $resultado ?: null;
}

public function atualizarResponsavel(int $id, int $estudante_id, string $nome, string $telefone, string $parentesco): bool
{
    $sql = "UPDATE responsavel
            SET estudante_id = :estudante_id,
                nome = :nome,
                telefone = :telefone,
                parentesco = :parentesco
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->bindValue(':estudante_id', $estudante_id, PDO::PARAM_INT);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':telefone', $telefone);
    $stmt->bindValue(':parentesco', $parentesco);

    return $stmt->execute();
}

public function excluirResponsavel(int $id): bool
{
    $sql = "DELETE FROM responsavel WHERE id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    return $stmt->execute();
}
public function buscarTelefoneResponsavel(int $id): ?object
{
    $sql = "SELECT telefone
            FROM responsavel
            WHERE id = :id
            LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $resultado = $stmt->fetch();

    return $resultado ?: null;
}
}