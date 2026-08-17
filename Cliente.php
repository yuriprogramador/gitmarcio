<?php
require_once 'Conexao.php';

class Cliente {
    public $id;
    public $nome;
    public $cpf;
    public $telefone;

    public function salvar() {
        $db = Conexao::getConexao();

        if ($this->id == null) {
            $sql = "INSERT INTO clientes (nome, cpf, telefone) VALUES (:nome, :cpf, :telefone)";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':cpf', $this->cpf);
            $stmt->bindValue(':telefone', $this->telefone);
            $stmt->execute();
            $this->id = $db->lastInsertId();
        } else {
            $sql = "UPDATE clientes SET nome = :nome, cpf = :cpf, telefone = :telefone WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':cpf', $this->cpf);
            $stmt->bindValue(':telefone', $this->telefone);
            $stmt->bindValue(':id', $this->id);
            $stmt->execute();
        }
    }

    public static function buscarTodos() {
        $db = Conexao::getConexao();
        $stmt = $db->query("SELECT * FROM clientes");
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Cliente');
    }
}