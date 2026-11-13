<?php

require_once(__DIR__ . "/../loader/load-env.php");

class Connexion {
    private static ?PDO $bd = null;

    public static function getBD(): PDO {
        if (self::$bd !== null) return self::$bd;

        try {
            self::$bd = new PDO($_ENV['DB_SGBD'] . ":host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PASS']);
            return self::$bd;
        }
        catch (Exception $e) {
            die($e->getMessage());
        }
    }
    
    public static function execSQL(string $req, array $params = []): array {
        $res = self::getBD()->prepare($req);
        $res->execute($params);
        return $res->fetchAll();
    }
}