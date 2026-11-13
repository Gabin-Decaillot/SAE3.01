<?php

class Auth {
    public static string $hashAlgo = PASSWORD_BCRYPT;

    public static function passwordValidation(string $password): bool {
        return strlen($password) >= 8 && preg_match('/[0-9]+/', $password);
    }
}