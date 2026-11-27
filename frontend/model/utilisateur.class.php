<?php

require_once(__DIR__ . "/../enum/role.php");

class Utilisateur {
    public function __construct(
        private int $id,
        private string $nom,
        private string $prenom,
        private string $email,
        private string $login,
        private string $password,
        private Role $role,
        private bool $actif
    ) { }

    public function getId(): int {
        return $this->id;
    }

    public function setId(int $val): void {
        $this->id = $val;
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

    public function getLogin(): string {
        return $this->login;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function getRole(): Role {
        return $this->role;
    }

    public function getActif(): bool {
        return $this->actif;
    }

    public function toArray(): array {
        return [
            "id_utilisateur" => $this->getId(),
            "nom" => $this->getNom(),
            "prenom" => $this->getPrenom(),
            "email" => $this->getEmail(),
            "login" => $this->getLogin(),
            "password_hash" => $this->getPassword(),
            "code_role" => $this->getRole(),
            "actif" => $this->getActif(),
        ];
    }
}