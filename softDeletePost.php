<?php
require_once 'DbConnector.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$currentRole = $_SESSION['role'];
if ($currentRole != 'superadmin') {
    header('Location: index.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: index.php');
    exit();
}

if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['signature']) {
    header('Location: error.html');
    exit();
}

$post_id = $_POST['post_id'];

if ($post_id == "") {
    header('Location: index.php');
    exit();
}

$connection = new DbConnector('localhost', 'root', 'root', 'itsumbria_coding');
$stmt = $connection->prepare("UPDATE posts SET deleted = 1 WHERE id = :id");
$stmt->bindParam(':id', $post_id);
$stmt->execute();

header('Location: index.php');
exit();
