<?php

namespace src\Model\Entity;

final class Client
{
    public function __construct(
        private ?int $id,
        private string $nom,
        private string $telephone,
        private string $email,
        private float $solde = 0
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getSolde(): float
    {
        return $this->solde;
    }

    public function aUneDette(): bool
    {
        return $this->solde > 0;
    }

    public function ajouterDette(float $montant): void
    {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant doit être supérieur à 0");
        }

        $this->solde += $montant;
    }

    public function effectuerPaiement(float $montant): void
    {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant doit être supérieur à 0");
        }

        if ($montant > $this->solde) {
            throw new \InvalidArgumentException("Le paiement dépasse la dette du client");
        }

        $this->solde -= $montant;
    }
}