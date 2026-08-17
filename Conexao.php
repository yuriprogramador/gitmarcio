<?php

class Conexao {
    private static $conexao = null;

    public static function getConexao() {
        if (self::$conexao == null) {
            self::$conexao = new PDO("mysql:host=localhost;dbname=loja_virtual;charset=utf8", "root", "");
            self::$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$conexao;
    }
}