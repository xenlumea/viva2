<?php

class Colaborador
{
    public $id = null;
    public $nome;
    public $email;
    public $senha;
    public $master;
}


interface ColaboradorDAOInterface
{
    public function buildColaborador(array $dados): Colaborador;
    public function insert(Colaborador $colaborador): Colaborador | null;
    public function selectAll(): array;
    public function selectById($id): Colaborador | null;
    public function selectByEmail(string $email): Colaborador|null;
    public function selectByNomeOrEmail(string $nome, string $email): array;
    public function update();
    public function delete();
}
