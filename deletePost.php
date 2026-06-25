<?php
session_start();
require_once 'DbConnector.php';
 
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
 
if($_SESSION['role'] === 'moderator' || $_SESSION['role'] === 'superadmin'){
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
        // Verifica token multidimensionale: $_SESSION['tokens']['delete']
        if (!isset($_POST['tokenDelete']) || $_POST['tokenDelete'] !== $_SESSION['tokens']['delete']) {
            header('Location: error.html');
            exit;
        }
 
        if (!isset($_POST['post_id'])) {
            header('Location: error.html');
            exit;
        }
 
        $post_id = $_POST['post_id'];
 
        $connection = new DbConnector('localhost', 'root', 'root', 'itsumbria_coding');

        // SOFT DELETE
        $statement = $connection->prepare("
            UPDATE posts
            SET deleted_at = NOW()
            WHERE id = :post_id
              AND deleted_at IS NULL
        ");
 
        $statement->bindParam(':post_id', $post_id);
        $statement->execute();

        // Invalida il token usato
        unset($_SESSION['tokens']['delete']);
 
        header('Location: index.php');
        exit;
    }
 
}
?>