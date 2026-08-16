<?php

namespace App\Model\Entity;

final class Dette
{
    public function __construct(
        private ?int $id,
        private int $clientId,
        private float $montant,
        private string $date,
        private string $motif,
        private string $statut = "En cours"
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getClientId(): int
    {
        return $this->clientId;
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

    public function changerStatut(string $statut): void
    {
        if (empty(trim($statut))) {
            throw new \InvalidArgumentException("Le statut ne peut pas être vide");
        }
        $this->statut = $statut;
    }

    public function estSoldee(): bool
    {
        return $this->statut === "Soldée";
    }
}