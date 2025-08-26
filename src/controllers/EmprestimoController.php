<?php

class EmprestimoController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function createEmprestimo($id_livro, $id_leitor, $data_emprestimo, $data_devolucao) {
     
        $query = "SELECT * FROM emprestimos WHERE id_livro = ? AND data_devolucao IS NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_livro]);
        if ($stmt->rowCount() > 0) {
            return "Livro já está emprestado.";
        }

       
        $query = "SELECT * FROM emprestimos WHERE id_leitor = ? AND data_devolucao IS NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_leitor]);
        if ($stmt->rowCount() >= 3) {
            return "Leitor já possui 3 empréstimos ativos.";
        }

        
        $query = "INSERT INTO emprestimos (id_livro, id_leitor, data_emprestimo, data_devolucao) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id_livro, $id_leitor, $data_emprestimo, $data_devolucao]);
    }

    public function readEmprestimos() {
        $query = "SELECT * FROM emprestimos";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateEmprestimo($id_emprestimo, $data_devolucao) {
        
        $query = "SELECT data_emprestimo FROM emprestimos WHERE id_emprestimo = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_emprestimo]);
        $emprestimo = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($emprestimo && $data_devolucao < $emprestimo['data_emprestimo']) {
            return "Data de devolução não pode ser anterior à data de empréstimo.";
        }

       
        $query = "UPDATE emprestimos SET data_devolucao = ? WHERE id_emprestimo = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$data_devolucao, $id_emprestimo]);
    }

    public function deleteEmprestimo($id_emprestimo) {
        $query = "DELETE FROM emprestimos WHERE id_emprestimo = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id_emprestimo]);
    }

    public function listEmprestimosAtivos() {
        $query = "SELECT * FROM emprestimos WHERE data_devolucao IS NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listEmprestimosConcluidos() {
        $query = "SELECT * FROM emprestimos WHERE data_devolucao IS NOT NULL";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listLivrosEmprestadosPorLeitor($id_leitor) {
        $query = "SELECT * FROM emprestimos WHERE id_leitor = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_leitor]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}