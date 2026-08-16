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
            "SELECT id, dette_id, montant, date, motif, statut 
             FROM remboursements WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    
    public function findByDette(int $detteId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, dette_id, montant, date, motif, statut 
             FROM remboursements 
             WHERE dette_id = :dette_id 
             ORDER BY date DESC"
        );
        $stmt->execute(['dette_id' => $detteId]);
        $stmt->setFetchMode(PDO::FETCH_ASSOC);

        return array_map(fn(array $row): Remboursement => $this->hydrate($row), $stmt->fetchAll());
    }

    
    public function getTotalRembourse(int $detteId): float
    {
        $stmt = $this->pdo->prepare(
            "SELECT COALESCE(SUM(montant), 0) as total 
             FROM remboursements 
             WHERE dette_id = :dette_id AND statut = 'Effectué'"
        );
        $stmt->execute(['dette_id' => $detteId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return (float) $row['total'];
    }

    public function save(Remboursement $r): void
    {
        if ($r->getId() === null) {
            $this->insert($r);
        } else {
            $this->update($r);
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM remboursements WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function insert(Remboursement $r): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO remboursements (dette_id, montant, date, motif, statut) 
             VALUES (:dette_id, :montant, :date, :motif, :statut)"
        );
        $stmt->execute([
            'dette_id' => $r->getDetteId(),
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
             SET dette_id = :dette_id, montant = :montant, date = :date, 
                 motif = :motif, statut = :statut 
             WHERE id = :id"
        );
        $stmt->execute([
            'id' => $r->getId(),
            'dette_id' => $r->getDetteId(),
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
            (int) $row['dette_id'],
            (float) $row['montant'],
            $row['date'],
            $row['motif'],
            $row['statut']
        );
    }
}