<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>LOGIN PAGE</h1>
    <form action="login.php" method="POST">
        <label for="login">Login</label>
        <input type="text" name="login" id="login" value="<?= isset($_POST["login"]) ? $_POST["login"] : "" ?>">
        <br>
        <label for="password">Password</label>
        <input type="text" name="password" id="login" value="<?= isset($_POST["password"]) ? $_POST["password"] : "" ?>">

        <br>
        <?php
            if(isset($msgRetour)) echo "<p>" . $msgRetour . "</p>";
        ?>
        <br>
        <input type="submit" value="Valider">
        <a href="register.php">Pas de compte ? Créez en un.</a>
    </form>
</body>
</html>