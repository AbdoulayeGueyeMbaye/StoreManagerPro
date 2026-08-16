<?php

namespace App\Model\Repository;

use App\Core\Database;
use App\Model\Entity\Remboursement;
use PDO;

final class RemboursementRepository
{
    public function __construct(private ?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getInstance()->getConnection();
    }

    
    public function findById(int $id): ?Remboursement
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, montant, date, motif, statut 
             FROM remboursements 
             WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    
    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            "SELECT id, montant, date, motif, statut 
             FROM remboursements 
             ORDER BY date DESC"
        );
        $stmt->setFetchMode(PDO::FETCH_ASSOC);

        return array_map(fn(array $row): Remboursement => $this->hydrate($row), $stmt->fetchAll());
    }

   
    public function findByStatut(string $statut): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, montant, date, motif, statut 
             FROM remboursements 
             WHERE statut = :statut 
             ORDER BY date DESC"
        );
        $stmt->execute(['statut' => $statut]);
        $stmt->setFetchMode(PDO::FETCH_ASSOC);

        return array_map(fn(array $row): Remboursement => $this->hydrate($row), $stmt->fetchAll());
    }

    
    public function findEffectues(): array
    {
        return $this->findByStatut("Effectué");
    }

    
    public function findEnAttente(): array
    {
        return $this->findByStatut("En attente");
    }

    
    public function save(Remboursement $remboursement): void
    {
        if ($remboursement->getId() === null) {
            $this->insert($remboursement);
        } else {
            $this->update($remboursement);
        }
    }

    
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM remboursements WHERE id = :id");
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    
    public function create(float $montant, string $date, string $motif, string $statut = "En attente"): Remboursement
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO remboursements (montant, date, motif, statut) 
             VALUES (:montant, :date, :motif, :statut)"
        );
        $stmt->execute([
            'montant' => $montant,
            'date' => $date,
            'motif' => $motif,
            'statut' => $statut,
        ]);

        $id = (int) $this->pdo->lastInsertId();

        return new Remboursement($id, $montant, $date, $motif, $statut);
    }

    private function insert(Remboursement $r): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO remboursements (montant, date, motif, statut) 
             VALUES (:montant, :date, :motif, :statut)"
        );
        $stmt->execute([
            'montant' => $r->getMontant(),
            'date' => $r->getDate(),
            'motif' => $r->getMotif(),
            'statut' => $r->getStatut(),
        ]);

        $r->setId((int) $this->pdo->lastInsertId());
    }

    private function update(Remboursement $r): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE remboursements 
             SET montant = :montant, date = :date, motif = :motif, statut = :statut 
             WHERE id = :id"
        );
        $stmt->execute([
            'id' => $r->getId(),
            'montant' => $r->getMontant(),
            'date' => $r->getDate(),
            'motif' => $r->getMotif(),
            'statut' => $r->getStatut(),
        ]);
    }

    private function hydrate(array $row): Remboursement
    {
        return new Remboursement(
            isset($row['id']) ? (int) $row['id'] : null,
            (float) $row['montant'],
            $row['date'],
            $row['motif'],
            $row['statut']
        );
    }
}