<?php
session_start();
require_once 'DbConnector.php';
 
 
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
 
 
$errorMessage = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verifica token multidimensionale: $_SESSION['tokens']['create']
    if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['tokens']['create']) {
        header('Location: error.html');
        exit;
    }
 
    $content = $_POST['message'];
 
    if ($content == "") {
        $errorMessage = true;
    } else {

        date_default_timezone_set('Europe/Rome');
        $date = date('Y-m-d H:i:s');
        $connection = new DbConnector('localhost', 'root', 'root', 'itsumbria_coding');
 
        $statement = $connection->prepare("INSERT INTO posts(user_id, content, creation_date)
                                            VALUES (:user_id, :content, :creation_date)");
        $statement->bindParam(':user_id', $_SESSION['user_id']);
        $statement->bindParam(':content', $content);
        $statement->bindParam(':creation_date', $date);
        $statement->execute();
 
        // Invalida solo il token di creazione (one-time use), gli altri rimangono validi
        unset($_SESSION['tokens']['create']);
 
        header('Location: index.php');
        exit;
    }
}
 
 
?>
