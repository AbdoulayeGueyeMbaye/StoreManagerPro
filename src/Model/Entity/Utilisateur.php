<?php

namespace src\Model\Entity;

final class Utilisateur
{
    public function __construct(
        private ?int $id,
        private string $nom,
        private string $email,
        private string $password,
        private string $role
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function changerMotDePasse(string $password): void
    {
        if (empty(trim($password))) {
            throw new \InvalidArgumentException(
                "Le mot de passe ne peut pas être vide"
            );
        }

        $this->password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );
    }

    public function changerRole(string $role): void
    {
        if (empty(trim($role))) {
            throw new \InvalidArgumentException(
                "Le rôle ne peut pas être vide"
            );
        }

        $this->role = $role;
    }

    public function verifierMotDePasse(string $password): bool
    {
        return password_verify($password, $this->password);
    }
}