<?php

class UsuarioModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function buscarPorUsername($username) {
        $sql = "SELECT * FROM usuarios WHERE username = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}