<?php
require_once 'Conexao.php';

class Usuario {
    public $id;
    public $nome;
    public $email;
    public $senha;

    // Função de Salvar (Active Record)
    public function salvar() {
        $db = Conexao::getConexao();

        if ($this->id == null) {
            // Se não tem ID, insere no banco
            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':email', $this->email);
            $stmt->bindValue(':senha', $this->senha);
            $stmt->execute();
            $this->id = $db->lastInsertId();
        } else {
            // Se já tem ID, atualiza
            $sql = "UPDATE usuarios SET nome = :nome, email = :email, senha = :senha WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nome', $this->nome);
            $stmt->bindValue(':email', $this->email);
            $stmt->bindValue(':senha', $this->senha);
            $stmt->bindValue(':id', $this->id);
            $stmt->execute();
        }
    }

    // Função para buscar todos
    public static function buscarTodos() {
        $db = Conexao::getConexao();
        $stmt = $db->query("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Usuario');
    }

    // Função para deletar
    public function deletar() {
        $db = Conexao::getConexao();
        $stmt = $db->prepare("DELETE FROM usuarios WHERE id = :id");
        $stmt->bindValue(':id', $this->id);
        $stmt->execute();
    }
}