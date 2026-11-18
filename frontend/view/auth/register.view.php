<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER</title>
</head>
<body>
    <h1>REGISTER PAGE</h1>
    <form action="register.php" method="POST">
        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" value="<?= isset($_POST["nom"]) ? $_POST["nom"] : "" ?>">
        <br>
        <label for="prenom">Prénom</label>
        <input type="text" name="prenom" id="prenom" value="<?= isset($_POST["prenom"]) ? $_POST["prenom"] : "" ?>">
        <br>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?= isset($_POST["email"]) ? $_POST["email"] : "" ?>">
        <br>
        <label for="login">Login</label>
        <input type="text" name="login" id="login" value="<?= isset($_POST["login"]) ? $_POST["login"] : "" ?>">
        <br>
        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password">
        <br>
        <label for="password_verify">Vérification du mot de passe</label>
        <input type="password" name="password_verify" id="password_verify">
        <br><br>

        <?= isset($msgRetour) ? "<p>" . $msgRetour . "</p>" : "" ?>

        <a href="./login.php">Vous avez un compte ? Connectez-vous</a>
        <input type="submit" value="Créer un compte" name="submit">
    </form>
</body>
</html>