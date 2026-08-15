<?php

namespace src\Model\Entity;

final class CommandeAchat
{
    public function __construct(
        private ?int $id,
        private string $reference,
        private string $date,
        private float $totalHT,
        private string $statut
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getTotalHT(): float
    {
        return $this->totalHT;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function modifierTotal(float $montant): void
    {
        if ($montant < 0) {
            throw new \InvalidArgumentException(
                "Le total HT ne peut pas être négatif"
            );
        }

        $this->totalHT = $montant;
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
}