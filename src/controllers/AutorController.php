<?php

class AutorController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function createAutor($nome, $nacionalidade, $ano_nascimento) {
        $query = "INSERT INTO autores (nome, nacionalidade, ano_nascimento) VALUES (:nome, :nacionalidade, :ano_nascimento)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':nacionalidade', $nacionalidade);
        $stmt->bindParam(':ano_nascimento', $ano_nascimento);
        return $stmt->execute();
    }

    public function readAutors($filter = null) {
        $query = "SELECT * FROM autores";
        if ($filter) {
            $query .= " WHERE nome LIKE :filter";
        }
        $stmt = $this->db->prepare($query);
        if ($filter) {
            $filter = "%$filter%";
            $stmt->bindParam(':filter', $filter);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateAutor($id_autor, $nome, $nacionalidade, $ano_nascimento) {
        $query = "UPDATE autores SET nome = :nome, nacionalidade = :nacionalidade, ano_nascimento = :ano_nascimento WHERE id_autor = :id_autor";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_autor', $id_autor);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':nacionalidade', $nacionalidade);
        $stmt->bindParam(':ano_nascimento', $ano_nascimento);
        return $stmt->execute();
    }

    public function deleteAutor($id_autor) {
        $query = "DELETE FROM autores WHERE id_autor = :id_autor";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id_autor', $id_autor);
        return $stmt->execute();
    }
}