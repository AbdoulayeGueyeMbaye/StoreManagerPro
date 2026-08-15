<?php

namespace src\Model\Entity;

final class Fournisseur
{
    public function __construct(
        private ?int $id,
        private string $nom,
        private string $contact,
        private string $adresse
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getContact(): string
    {
        return $this->contact;
    }

    public function getAdresse(): string
    {
        return $this->adresse;
    }
}