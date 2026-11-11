<?php

require_once("../database/connexion.php");
require_once("../modele/utilisateur.php");

class UtilsateurDAO {
    private static Connexion $db = Connexion::getBD();
    private static string $select = "SELECT id_utilisateur, nom, prenom, email, login, role FROM utilisateur";
    public static readonly int $NOT_FOUND_ID = -2;

    public static function getById(int $id): Utilisateur {
        $res = self::$db::execSQL(self::$select . " WHERE id_utilisateur=:id", [":id" => $id]);
        $users = self::loadResult($res);

        $user = new Utilisateur(self::$NOT_FOUND_ID, "", "", "", "", "", Role::OP);
        if (count($users) > 0)
            $user = $users[0];

        return $user;
    }

    public static function getAll(): array {
        return self::loadResult(self::$db::execSQL(self::$select));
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
                $row["role"]
            );
            $users[] = $user;
        }

        return $users;
    }

    public static function insert(Utilisateur $user): void {
        self::$db::execSQL("INSERT INTO utilisateur (nom, prenom, email, login, role
                            VALUES (:nom, :prenom, :email, :login, :password, :role",
                            [
                                ":nom" => $user->getNom(),
                                ":prenom" => $user->getPrenom(),
                                ":email" => $user->getEmail(),
                                ":login" => $user->getLogin(),
                                ":password" => $user->getPassword(),
                                ":role" => $user->getRole()
                            ]);
    }
}