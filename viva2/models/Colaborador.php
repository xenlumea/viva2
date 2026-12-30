<?php

class Colaborador
{
    public $id;
    public $nome;
    public $email;
    public $senha;
    public $master;
}


interface ColaboradorDAOInterface
{
    public function buildColaborador(array $dados): Colaborador;
    public function create();
    public function selectAll(): array;
    public function selectById();
    public function selectByEmail(string $email): Colaborador|null;
    public function selectByNomeOrEmail(string $nome, string $email): array;
    public function update();
    public function delete();
}
