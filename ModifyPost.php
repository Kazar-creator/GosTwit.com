<?php
session_start();
require_once 'DbConnector.php';
$connection = new DbConnector('localhost', 'root', 'root', 'itsumbria_coding');
 
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if($_SESSION['role'] === 'moderator' || $_SESSION['role'] === 'superadmin'){
 
 
    $errorMessage = "";
 
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
        // Verifica token multidimensionale: $_SESSION['tokens']['modify']
        if (!isset($_POST['tokenModify']) || $_POST['tokenModify'] !== $_SESSION['tokens']['modify']) {
            header('Location: error.html');
            exit;
        }
 
        $content = $_POST['message'];
 
        if (empty($content)) {
            $errorMessage;
        } else {
            
            $post2Edit = $_POST["post_id"];
 
            $statement = $connection->prepare("
                UPDATE posts
                SET content = :content
                WHERE id = :post_id
                  AND deleted_at IS NULL
            ");
 
            $statement->bindParam(':content', $content);
            $statement->bindParam(':post_id', $post2Edit);
 
            $statement->execute();
 
            $results = $statement->fetch(PDO::FETCH_ASSOC);
 
            // Invalida solo il token di modifica
            unset($_SESSION['tokens']['modify']);
 
            header('Location: index.php');
            exit;
        }
    }
 
}
?>
