<?php
require_once 'Conexao.php';

class Categoria {
    public $id;
    public $nome;
    public $descricao;

    public function salvar() {
        $db = Conexao::getConexao();

        if ($this->id == null) {
            $sql = "INSERT INTO categorias (nome, descricao) VALUES (:nome, :descricao)";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':descricao', $this->descricao);
            $stmt->execute();
            $this->id = $db->lastInsertId();
        } else {
            $sql = "UPDATE categorias SET nome = :nome, descricao = :descricao WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':descricao', $this->descricao);
            $stmt->bindValue(':id', $this->id);
            $stmt->execute();
        }
    }

    public static function buscarTodos() {
        $db = Conexao::getConexao();
        $stmt = $db->query("SELECT * FROM categorias");
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Categoria');
    }
}