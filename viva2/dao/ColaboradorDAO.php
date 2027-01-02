<?php

require_once("models/Colaborador.php");

class ColaboradorDAO implements ColaboradorDAOInterface
{

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function buildColaborador(array $dados): Colaborador
    {
        $colaborador = new Colaborador();
        $colaborador->id = $dados['id'] ?? null;
        $colaborador->nome = $dados['nome'] ?? null;
        $colaborador->email = $dados['email'] ?? null;
        $colaborador->senha = $dados['senha'] ?? null;
        $colaborador->master = $dados['master'] ?? null;

        return $colaborador;
    }

    public function selectAll(): array
    {
        $steatement = $this->pdo->query('select * from colaborador order by nome;');
        $colaboradores_result = $steatement->fetchAll(PDO::FETCH_ASSOC);

        $colaboradores = [];
        foreach ($colaboradores_result as $dados) {
            $colaboradores[] = $this->buildColaborador($dados);
        }
        return $colaboradores;
    }

    public function selectById($id): Colaborador | null
    {
        $steatement = $this->pdo->prepare('SELECT * FROM colaborador WHERE ID = :id ');
        $steatement->bindParam(":id", $id);
        $steatement->execute();

        $dados = $steatement->fetch(PDO::FETCH_ASSOC);

        if (count($dados) > 0) {
            return $this->buildColaborador($dados);
        } else {
            return null;
        }
    }
    public function selectByEmail(string $email): Colaborador|null
    {
        $query = "select id, nome, email, senha, master from colaborador where email = :email";

        $steatement = $this->pdo->prepare($query);
        $steatement->bindParam(":email", $email);
        $steatement->execute();

        $result = $steatement->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            return $this->buildColaborador($result);
        } else {
            return null;
        }
    }

    public function selectByNomeOrEmail(string $nome, string $email): array
    {
        $nome = "%{$nome}%";
        $email = "%{$email}%";

        $query = "select * from colaborador where nome like :nome or email like :email order by nome";
        $steatement = $this->pdo->prepare($query);
        $steatement->bindParam(":nome", $nome);
        $steatement->bindParam(":email", $email);
        $steatement->execute();

        $colaboradores_result = $steatement->fetchAll(PDO::FETCH_ASSOC);

        $colaboradores = [];
        foreach ($colaboradores_result as $dados) {
            $colaboradores[] = $this->buildColaborador($dados);
        }
        return $colaboradores;
    }

    public function insert(Colaborador $colaborador): Colaborador | null
    {

        $query = "insert into colaborador (nome,email,master,senha) values (:nome , :email , :master , :senha) ";
        $steatement = $this->pdo->prepare($query);
        $steatement->bindParam(":nome", $colaborador->nome);
        $steatement->bindParam(":email", $colaborador->email);
        $steatement->bindParam(":master", $colaborador->master);
        $steatement->bindParam(":senha", $colaborador->senha);
        $steatement->execute();

        $lastInsertedId = $this->pdo->lastInsertId();
        return $this->selectById($lastInsertedId);
    }
    public function update() {}
    public function delete() {}
}
