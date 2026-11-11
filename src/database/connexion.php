<?php

class Connexion {
    private static PDO $bd = null;

    public static function getBD(): PDO {
        if (Connexion::$bd !== null) return Connexion::$bd;

        try {
            Connexion::$bd = new PDO($_ENV['DB_SGBD'] . ":host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PASS']);
            return Connexion::$bd;
        }
        catch (Exception $e) {
            die($e->getMessage());
        }
    }
    
    public static function execSQL(string $req, array $params = []): array {
        $res = Connexion::$bd->prepare($req, $params);
        $res->execute();
        return $res->fetchAll();
    }
}