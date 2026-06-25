<?php
    require_once 'DbConnector.php';

    session_start();
    

    $errorMessageUsername = false;
    $errorMessagePassword = false;
    $hasError = false; 

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];
        
        if ($username == "") {
            $errorMessageUsername = true;
            $hasError = true; 
        }
        
        if ($password == "") {
            $errorMessagePassword = true;
            $hasError = true; 
        }

        if ($confirmPassword != $password) {
            $errorMessagePassword = true;
            $hasError = true; 
        }
    
        if (!$hasError) {
            $connector = new DbConnector('localhost', 'root', 'root', 'itsumbria_coding');
            $statement = $connector->prepare('SELECT * FROM users WHERE username = :username');
            $statement->bindParam(':username', $_POST['username']);
            $statement->execute();
            $result = $statement->fetch(PDO::FETCH_ASSOC);

            if (!empty($result)) {
                $errorMessageUsername = true;
            } else {



                $connection = new DbConnector('localhost', 'root', 'root', 'itsumbria_coding');
                $statement = $connection->prepare("INSERT INTO users(username, password) VALUES (:username, :password)");
                $statement->bindParam(':username', $username);

                $hashPassword = password_hash($password, PASSWORD_BCRYPT);
                $statement->bindParam(':password', $hashPassword);

                $statement->execute();
                header('Location: login.php');
                exit;
            }
        }
    }


    //controlla se è autenticato
?>


<html>
    <head>
        <link rel="stylesheet" href="stylelogin.css">
    </head>
    <body class="login">
        <div class="div2">
            <form method="post">
                <div>
                    <h1 class="title">GOS TWIT.com</h1>
                    
                    <input placeholder="Username" class="text1" type="text" name="username"/>
                    <div>
                        <?php if ($errorMessageUsername) { echo 'Username non valido'; } ?>
                    </div>
                </div>
                <div>
                    <input placeholder="Password" class="text1" type="password" name="password"/>
                    <div>
                        <?php if ($errorMessagePassword) { echo 'Password non valida'; } ?>
                    </div>
                </div>
                 <div>
                    <input placeholder="Repeat Password" class="text1" type="password" name="confirmPassword"/>
                    <div>
                        <?php if ($errorMessagePassword) { echo 'Password non uguale';} ?>
                    </div>
                </div>      
                <div>
                    <button class="text2">Register</button>
                    <?php if ($errorMessageUsername) { echo 'Utente già Registrato';} ?>
                    <div>
                        <label>Sei già registrato?</label>
                    </div>
                    <div>
                        <a href="login.php"> Fai LOGIN QUI </a>
                    </div>
                
                </div>
            </form>
        </div>
    </body>
</html>
