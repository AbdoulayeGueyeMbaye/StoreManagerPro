<?php

namespace src\Model\Entity;

final class LigneAchat
{
    public function __construct(
        private int $quantite,
        private float $prixUnitaire
    ) {}

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function getPrixUnitaire(): float
    {
        return $this->prixUnitaire;
    }

    public function getSousTotal(): float
    {
        return $this->quantite * $this->prixUnitaire;
    }

    public function modifierQuantite(int $quantite): void
    {
        if ($quantite <= 0) {
            throw new \InvalidArgumentException(
                "La quantité doit être supérieure à 0"
            );
        }

        $this->quantite = $quantite;
    }

    public function modifierPrixUnitaire(float $prixUnitaire): void
    {
        if ($prixUnitaire < 0) {
            throw new \InvalidArgumentException(
                "Le prix unitaire ne peut pas être négatif"
            );
        }

        $this->prixUnitaire = $prixUnitaire;
    }
}