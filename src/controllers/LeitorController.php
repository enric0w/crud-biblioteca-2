<?php

class LeitorController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function createLeitor($nome, $email, $telefone) {
        $query = "INSERT INTO leitores (nome, email, telefone) VALUES (:nome, :email, :telefone)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefone', $telefone);
        return $stmt->execute();
    }

    public function readLeitores($filter = null, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $query = "SELECT * FROM leitores";
        if ($filter) {
            $query .= " WHERE nome LIKE :filter";
        }
        $query .= " LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($query);
        if ($filter) {
            $filter = "%$filter%";
            $stmt->bindParam(':filter', $filter);
        }
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateLeitor($id_leitor, $nome, $email, $telefone) {
        $query = "UPDATE leitores SET nome = :nome, email = :email, telefone = :telefone WHERE id_leitor = :id_leitor";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_leitor', $id_leitor);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefone', $telefone);
        return $stmt->execute();
    }

    public function deleteLeitor($id_leitor) {
        $query = "DELETE FROM leitores WHERE id_leitor = :id_leitor";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_leitor', $id_leitor);
        return $stmt->execute();
    }

    public function filterLeitores($filter) {
        $query = "SELECT * FROM leitores WHERE nome LIKE :filter";
        $stmt = $this->db->prepare($query);
        $filter = "%$filter%";
        $stmt->bindParam(':filter', $filter);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}