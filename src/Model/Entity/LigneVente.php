<?php

namespace App\Model\Entity;

final class LigneVente
{
    public function __construct(
        private int $quantite,
        private float $prixUnitaire,
        private float $remise = 0
    ) {}

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function getPrixUnitaire(): float
    {
        return $this->prixUnitaire;
    }

    public function getRemise(): float
    {
        return $this->remise;
    }

    public function getSousTotal(): float
    {
        return ($this->quantite * $this->prixUnitaire) - $this->remise;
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

    public function modifierRemise(float $remise): void
    {
        if ($remise < 0) {
            throw new \InvalidArgumentException(
                "La remise ne peut pas être négative"
            );
        }

        $montantBrut = $this->quantite * $this->prixUnitaire;

        if ($remise > $montantBrut) {
            throw new \InvalidArgumentException(
                "La remise ne peut pas dépasser le montant de la ligne"
            );
        }

        $this->remise = $remise;
    }
}