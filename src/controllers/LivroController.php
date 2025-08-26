<?php

class LivroController {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }

    public function createLivro($titulo, $genero, $ano_publicacao, $id_autor) {
        if ($ano_publicacao <= 1500 || $ano_publicacao > date("Y")) {
            throw new Exception("Ano de publicação inválido.");
        }

        $stmt = $this->db->prepare("INSERT INTO livros (titulo, genero, ano_publicacao, id_autor) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $titulo, $genero, $ano_publicacao, $id_autor);
        return $stmt->execute();
    }

    public function readLivros($filter = null, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $query = "SELECT * FROM livros";

        if ($filter) {
            $query .= " WHERE genero = ? OR id_autor = ? OR ano_publicacao = ?";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("sii", $filter, $filter, $filter);
        } else {
            $stmt = $this->db->prepare($query);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateLivro($id_livro, $titulo, $genero, $ano_publicacao, $id_autor) {
        if ($ano_publicacao <= 1500 || $ano_publicacao > date("Y")) {
            throw new Exception("Ano de publicação inválido.");
        }

        $stmt = $this->db->prepare("UPDATE livros SET titulo = ?, genero = ?, ano_publicacao = ?, id_autor = ? WHERE id_livro = ?");
        $stmt->bind_param("ssiii", $titulo, $genero, $ano_publicacao, $id_autor, $id_livro);
        return $stmt->execute();
    }

    public function deleteLivro($id_livro) {
        $stmt = $this->db->prepare("DELETE FROM livros WHERE id_livro = ?");
        $stmt->bind_param("i", $id_livro);
        return $stmt->execute();
    }

    public function filterLivros($genero = null, $autor = null, $ano = null) {
        $query = "SELECT * FROM livros WHERE 1=1";
        $params = [];
        $types = "";

        if ($genero) {
            $query .= " AND genero = ?";
            $params[] = $genero;
            $types .= "s";
        }
        if ($autor) {
            $query .= " AND id_autor = ?";
            $params[] = $autor;
            $types .= "i";
        }
        if ($ano) {
            $query .= " AND ano_publicacao = ?";
            $params[] = $ano;
            $types .= "i";
        }

        $stmt = $this->db->prepare($query);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}