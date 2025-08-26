<?php
require_once 'config/database.php';
require_once 'controllers/AutorController.php';
require_once 'controllers/LivroController.php';
require_once 'controllers/LeitorController.php';
require_once 'controllers/EmprestimoController.php';

$autorController = new AutorController();
$livroController = new LivroController();
$leitorController = new LeitorController();
$emprestimoController = new EmprestimoController();


$requestUri = $_SERVER['REQUEST_URI'];

if (strpos($requestUri, '/autores') === 0) {
 
    $autorController->handleRequest($requestUri);
} elseif (strpos($requestUri, '/livros') === 0) {
   
    $livroController->handleRequest($requestUri);
} elseif (strpos($requestUri, '/leitores') === 0) {
 
    $leitorController->handleRequest($requestUri);
} elseif (strpos($requestUri, '/emprestimos') === 0) {
    
    $emprestimoController->handleRequest($requestUri);
} else {
    
    echo "Welcome to the Biblioteca CRUD application!";
}
?>