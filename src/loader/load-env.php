<?php

class DotEnv {
    public function load(string $envPath): void {
        if(file_exists($envPath)) {
            $envData = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            echo $envPath;
            foreach($envData as $ligne) {
                $ligne = trim($ligne);
                if ($ligne[0] == "#") continue;
                $pair = explode("=", $ligne);
                $_ENV[$pair[0]] = $pair[1];
            }
            
        }
        else {
            throw new Exception("Erreur: ENV inexistant.");
        }
    }
}
