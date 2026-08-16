<?php

namespace App\Model\Entity;

final class Produit {
 
    public function __construct(
        private ?int $id,
        private string $reference,
        private string $nom,
        private float $prixAchat,
        private float $prixVente,
        private int $quantite, 
        private int $seuilAlerte = 5

) {}

    public function getId(): ?int {
        return $this->id;
    }
    public function getNom(): string {
        return $this->nom;
    }
    public function getPrixVente(): float {
        return $this->PrixVente;
    }
    public function getQuantite(): int {
        return $this->quantite;
    }

    public function estEnRupture (): bool {
        return $this->quantite <= 0;
    }

    public function estSousSeuil (): bool {
        return $this->quantite <= $this->seuilAlerte;
    }

    public function decrementerStock(int $qte):void {

        if ($qte <= 0 || $qte > $this->quantite) {
           throw new \InvalidArgumentException("Stock insuffisant");
        }

        $this->quantite -=$qte;
    }

    public function incrementerStock(int $qte):void {

    if ($qte <= 0) {
        throw new \InvalidArgumentException("Quantite invalide");
    }

    $this->quantite += $qte;
    }
}