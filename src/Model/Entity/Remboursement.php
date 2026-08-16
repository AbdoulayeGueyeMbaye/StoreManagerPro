<?php

namespace App\Model\Entity;

final class Remboursement
{
    public function __construct(
        private ?int $id,
        private float $montant,
        private string $date,
        private string $motif,
        private string $statut
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMontant(): float
    {
        return $this->montant;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getMotif(): string
    {
        return $this->motif;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function modifierMontant(float $montant): void
    {
        if ($montant <= 0) {
            throw new \InvalidArgumentException(
                "Le montant doit être supérieur à 0"
            );
        }

        $this->montant = $montant;
    }

    public function changerStatut(string $statut): void
    {
        if (empty(trim($statut))) {
            throw new \InvalidArgumentException(
                "Le statut ne peut pas être vide"
            );
        }

        $this->statut = $statut;
    }

    public function estEffectue(): bool
    {
        return $this->statut === "Effectué";
    }

    public function setId(int $id): void { $this->id = $id; }

}