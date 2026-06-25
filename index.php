<?php
    require_once 'DbConnector.php';
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }

    $role = $_SESSION['role'];

    // Array multidimensionale dei token: ogni azione ha il suo token CSRF
    if (!isset($_SESSION['tokens']) || !is_array($_SESSION['tokens'])) {
        $_SESSION['tokens'] = [];
    }
    if (empty($_SESSION['tokens']['create'])) {
        $_SESSION['tokens']['create'] = md5(uniqid(rand(), true));
    }
    if (empty($_SESSION['tokens']['modify'])) {
        $_SESSION['tokens']['modify'] = md5(uniqid(rand(), true));
    }
    if (empty($_SESSION['tokens']['delete'])) {
        $_SESSION['tokens']['delete'] = md5(uniqid(rand(), true));
    }

    $connection = new DbConnector('localhost', 'root', 'root', 'itsumbria_coding');

    // paginazione
    $postsPerPage = 7;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $postsPerPage;

    // conta il totale dei post NON eliminati (soft delete: deleted_at IS NULL)
    $count = $connection->prepare("SELECT COUNT(*) FROM posts WHERE deleted_at IS NULL");
    $count->execute();
    $totalPosts = $count->fetchColumn();
    $totalPages = ceil($totalPosts / $postsPerPage);

    // recupera solo i post NON eliminati della pagina corrente
    $statement = $connection->prepare("SELECT posts.id, posts.content, posts.creation_date, users.username
                                        FROM posts, users
                                        WHERE posts.user_id = users.id
                                          AND posts.deleted_at IS NULL
                                        ORDER BY posts.creation_date DESC
                                        LIMIT :limit OFFSET :offset");
    $statement->bindValue(':limit', $postsPerPage, PDO::PARAM_INT);
    $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
    $statement->execute();
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);
    
?>

<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <link rel="stylesheet" href="stylepost.css">
    </head>
    <body class="div1">
        <h1 class="text">GOS TWIT.com</h1>
        <h6 class="title">Powered by KAT</h6>
        <div class="div1">
            <form method="post" action="createPost.php">
                <!-- Token CSRF specifico per la creazione -->
                <input type="hidden" name="token" value="<?php echo $_SESSION['tokens']['create'];?>">
                <textarea class="textarea" name="message" rows="6" required placeholder="What are you thinking about?"></textarea>
                <button class="button">Send your Posts</button>
            </form>
        </div>
        <div>
            <?php foreach ($results as $spot): ?>
                <div class="post">
                    <div class="post-username"><?php echo htmlspecialchars($spot['username']); ?></div>
                    <div><?php echo htmlspecialchars($spot['content']); ?></div>
                    <div class="post-datetime"><?php echo htmlspecialchars($spot['creation_date']); ?></div>
                </div>       
                <?php 

                if($role === 'moderator'){

                    echo '<div>
                        <form method="post" action="modifyPost.php">
                            <!-- Token CSRF specifico per la modifica -->
                            <input type="hidden" name="tokenModify" value="'.$_SESSION['tokens']['modify'].'"/>
                            <input type="hidden" name="post_id" value="'.$spot['id'].'"/>
                            <textarea class="textarea" name="message" rows="3" required placeholder="Modify post"></textarea>
                            <button style="width: 70px" class="button">Modify</button>
                        </form>
                    </div>';

                } else if($role === 'superadmin'){

                    echo '<div>
                        <form method="post" action="modifyPost.php">
                            <!-- Token CSRF specifico per la modifica -->
                            <input type="hidden" name="tokenModify" value="'.$_SESSION['tokens']['modify'].'"/>
                            <input type="hidden" name="post_id" value="'.$spot['id'].'"/>
                            <textarea class="textarea" name="message" rows="3" required placeholder="Modify post"></textarea>
                            <button style="width: 70px; float: right;" class="button">Modify</button>
                        </form>
                        <form method="post" action="deletePost.php" style="overflow: hidden;">
                            <!-- Token CSRF specifico per l\'eliminazione -->
                            <input type="hidden" name="tokenDelete" value="'.$_SESSION['tokens']['delete'].'"/>
                            <input type="hidden" name="post_id" value="'.$spot['id'].'"/>
                            <button style="width: 70px; float: right;" class="button">Delete</button>
                        </form>
                    </div>';
                }
                endforeach;
            ?>
        </div>

        <!-- paginazione -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>">Back</a>
            <?php endif; ?>

            <?php echo  $page; ?> of <?php echo $totalPages; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>">Next</a>
            <?php endif; ?>

        </div>
        <div style="width: 70px">
            <form method="post" action="logout.php">
                <button class="logoutbtn">Logout</button>
            </form>
        </div>
    </body>
</html>