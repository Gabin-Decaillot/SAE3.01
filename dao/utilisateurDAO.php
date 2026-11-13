<?php

require_once(__DIR__ . "/../database/connexion.php");
require_once(__DIR__ . "/../model/utilisateur.class.php");

class UtilisateurDAO {
    private static string $select = "SELECT id_utilisateur, nom, prenom, email, login, password_hash, code_role, actif FROM utilisateur";

    public static function getById(int $id): Utilisateur | null {
        $res = Connexion::execSQL(self::$select . " WHERE id_utilisateur=:id", [":id" => $id]);
        $users = self::loadResult($res);

        if (count($users) > 0)
            return $users[0];

        return null;
    }

    public static function getAll(): array {
        return self::loadResult(Connexion::execSQL(self::$select));
    }

    private static function loadResult(array $res): array {
        $users = [];

        foreach($res as $row) {
            $user = new Utilisateur(
                $row["id_utilisateur"],
                $row["nom"],
                $row["prenom"],
                $row["email"],
                $row["login"],
                $row["password"],
                $row["role"],
                $row["actif"]
            );
            $users[] = $user;
        }

        return $users;
    }

    public static function tryLogin(string $login, string $password): Utilisateur | null {
        $res = Connexion::execSQL(self::$select . " WHERE `login` LIKE :login;", 
                                [
                                    ":login" => $login
                                ]);
        
        $user = null;
        if (count($res) > 0) {
            $row = $res[0];

            if (password_verify($password, $row["password_hash"])) {
                unset($password);
                $user = new Utilisateur(
                    $row["id_utilisateur"],
                    $row["nom"],
                    $row["prenom"],
                    $row["email"],
                    $row["login"],
                    $row["password_hash"],
                    Role::tryFrom($row["code_role"]),
                    $row["actif"]);

            }

        }

        return $user;
    }

    public static function existeLogin(string $login): bool {
        var_dump($login);
        $res = Connexion::execSQL("SELECT id_utilisateur FROM utilisateur WHERE `login` LIKE :login;", [":login" => $login]);
        return count($res) > 0;
    }

    public static function insert(Utilisateur $user): void {
        var_dump($user);
        echo $user->getRole()->value;
        Connexion::execSQL("INSERT INTO utilisateur (`nom`, `prenom`, `email`, `login`, `password_hash`, `code_role`, `actif`)
                            VALUES (:nom, :prenom, :email, :login, :password, 'op', '1');",
                            [
                                ":nom" => $user->getNom(),
                                ":prenom" => $user->getPrenom(),
                                ":email" => $user->getEmail(),
                                ":login" => $user->getLogin(),
                                ":password" => $user->getPassword()
                            ]);
    }
}