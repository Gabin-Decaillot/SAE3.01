<?php

require_once(__DIR__ . "/../enum/role.php");

class Utilisateur {
    public function __construct(
        private int $id,
        private string $nom,
        private string $prenom,
        private string $email,
        private string $login,
        private Role $role
    ) { }

    public function getId(): int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getRole(): Role {
        return $this->role;
    }
}