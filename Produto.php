<?php
require_once 'Conexao.php';

class Produto {
    public $id;
    public $nome;
    public $preco;
    public $categoria_id;

    public function salvar() {
        $db = Conexao::getConexao();

        if ($this->id == null) {
            $sql = "INSERT INTO produtos (nome, preco, categoria_id) VALUES (:nome, :preco, :categoria_id)";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':preco', $this->preco);
            $stmt->bindValue(':categoria_id', $this->categoria_id);
            $stmt->execute();
            $this->id = $db->lastInsertId();
        } else {
            $sql = "UPDATE produtos SET nome = :nome, preco = :preco, categoria_id = :categoria_id WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':preco', $this->preco);
            $stmt->bindValue(':categoria_id', $this->categoria_id);
            $stmt->bindValue(':id', $this->id);
            $stmt->execute();
        }
    }

    public static function buscarTodos() {
        $db = Conexao::getConexao();
        $stmt = $db->query("SELECT * FROM produtos");
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Produto');
    }
}