<?php
require_once 'DbConnector.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$currentRole = $_SESSION['role'];
if ($currentRole != 'admin' && $currentRole != 'superadmin') {
    header('Location: index.php');
    exit();
}

$connection = new DbConnector('localhost', 'root', 'root', 'itsumbria_coding');
$errorMessage = false;

// Recupera post_id e token da POST o GET
if (isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];
} elseif (isset($_GET['id'])) {
    $post_id = $_GET['id'];
} else {
    $post_id = '';
}

if (isset($_POST['token'])) {
    $token = $_POST['token'];
} elseif (isset($_GET['token'])) {
    $token = $_GET['token'];
} else {
    $token = '';
}

// Verifica token
if ($token != $_SESSION['signature'] || $post_id == '') {
    header('Location: error.html');
    exit();
}

// Gestione salvataggio
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $content = $_POST['message'];

    if ($content == '') {
        $errorMessage = true;
    } else {
        $statement = $connection->prepare("UPDATE posts SET content = :content WHERE id = :id");
        $statement->bindParam(':content', $content);
        $statement->bindParam(':id', $post_id);
        $statement->execute();
        header('Location: index.php');
        exit();
    }
}

// Carica il post
$statement = $connection->prepare("SELECT posts.id, posts.content, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = :id");
$statement->bindParam(':id', $post_id);
$statement->execute();
$post = $statement->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    header('Location: index.php');
    exit();
}
?>

<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <link rel="stylesheet" href="stylepost.css">
    </head>
    <body class="div1">
        <h1 class="text">GOS TWIT.com</h1>
        <h6 class="title">Modifica post di: <?php echo htmlspecialchars($post['username']); ?></h6>
        <div class="div1">
            <?php if ($errorMessage) { echo '<p style="color:red; text-align:center;">Il messaggio non può essere vuoto.</p>'; } ?>
            <form method="post" action="editPost.php">
                <input type="hidden" name="token"   value="<?php echo $_SESSION['signature']; ?>">
                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                <textarea class="textarea" name="message" rows="6" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                <button class="button">Salva modifiche</button>
            </form>
            <div style="text-align:center; margin-top:10px;">
                <a href="index.php">Torna alla bacheca</a>
            </div>
        </div>
    </body>
</html>