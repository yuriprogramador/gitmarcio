<?php
require_once 'Usuario.php';
require_once 'Cliente.php';
require_once 'Categoria.php';
require_once 'Produto.php';
require_once 'Pedido.php';

// 1. Cadastra Usuário (e-mail único dinâmico)
$u = new Usuario();
$u->nome = "João da Silva";
$u->email = "joao" . rand(1, 9999) . "@email.com";
$u->senha = "123456";
$u->salvar();

// 2. Cadastra Cliente (CPF único dinâmico para não gerar erros ao dar F5)
$cli = new Cliente();
$cli->nome = "Maria Oliveira";
$cli->cpf = rand(100, 999) . "." . rand(100, 999) . "." . rand(100, 999) . "-" . rand(10, 99);
$cli->telefone = "11999999999";
$cli->salvar();

// 3. Cadastra Categoria
$cat = new Categoria();
$cat->nome = "Eletrônicos";
$cat->descricao = "Aparelhos e eletrônicos";
$cat->salvar();

// 4. Cadastra Produto vinculado à Categoria
$p = new Produto();
$p->nome = "Mouse Gamer";
$p->preco = 150.00;
$p->categoria_id = $cat->id;
$p->salvar();

// 5. Cadastra Pedido vinculado ao Cliente
$ped = new Pedido();
$ped->cliente_id = $cli->id;
$ped->data_pedido = date('Y-m-d');

// Adiciona o produto ao pedido e salva na relação N..N
$ped->adicionarItem($p->id, 2, 150.00);
$ped->salvar();

echo "Tudo cadastrado com sucesso via Active Record!";