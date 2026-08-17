<?php
require_once 'Conexao.php';

class Pedido {
    public $id;
    public $data_pedido;
    public $valor_total = 0;
    public $cliente_id;
    public $itens = []; // Lista de produtos do pedido

    public function adicionarItem($produto_id, $quantidade, $preco_unitario) {
        $this->itens[] = [
            'produto_id' => $produto_id,
            'quantidade' => $quantidade,
            'preco_unitario' => $preco_unitario
        ];
        // Soma no total do pedido
        $this->valor_total += ($quantidade * $preco_unitario);
    }

    public function salvar() {
        $db = Conexao::getConexao();

        // 1. Salva o pedido principal
        $sql = "INSERT INTO pedidos (data_pedido, valor_total, cliente_id) VALUES (:data_pedido, :valor_total, :cliente_id)";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':data_pedido', $this->data_pedido);
        $stmt->bindValue(':valor_total', $this->valor_total);
        $stmt->bindValue(':cliente_id', $this->cliente_id);
        $stmt->execute();

        // Pega o ID do pedido que acabou de ser criado
        $this->id = $db->lastInsertId();

        // 2. Salva cada item na tabela itens_pedido
        foreach ($this->itens as $item) {
            $sqlItem = "INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) 
                        VALUES (:pedido_id, :produto_id, :quantidade, :preco_unitario)";
            $stmtItem = $db->prepare($sqlItem);
            $stmtItem->bindValue(':pedido_id', $this->id);
            $stmtItem->bindValue(':produto_id', $item['produto_id']);
            $stmtItem->bindValue(':quantidade', $item['quantidade']);
            $stmtItem->bindValue(':preco_unitario', $item['preco_unitario']);
            $stmtItem->execute();
        }
    }
}