<?php

namespace src\Model\Repository;

use src\Core\Database;
use src\Model\Entity\Dette;
use PDO;

final class DetteRepository
{
    public function __construct(private ?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?Dette
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, client_id, montant, date, motif, statut 
             FROM dettes 
             WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    
    public function findByClient(int $clientId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, client_id, montant, date, motif, statut 
             FROM dettes 
             WHERE client_id = :client_id 
             ORDER BY date DESC"
        );
        $stmt->execute(['client_id' => $clientId]);
        $stmt->setFetchMode(PDO::FETCH_ASSOC);

        return array_map(fn(array $row): Dette => $this->hydrate($row), $stmt->fetchAll());
    }

    
    public function findEnCoursByClient(int $clientId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, client_id, montant, date, motif, statut 
             FROM dettes 
             WHERE client_id = :client_id AND statut != 'Soldée'
             ORDER BY date DESC"
        );
        $stmt->execute(['client_id' => $clientId]);
        $stmt->setFetchMode(PDO::FETCH_ASSOC);

        return array_map(fn(array $row): Dette => $this->hydrate($row), $stmt->fetchAll());
    }

    
    public function getTotalDettesEnCours(int $clientId): float
    {
        $stmt = $this->pdo->prepare(
            "SELECT COALESCE(SUM(montant), 0) as total 
             FROM dettes 
             WHERE client_id = :client_id AND statut != 'Soldée'"
        );
        $stmt->execute(['client_id' => $clientId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return (float) $row['total'];
    }

    public function save(Dette $dette): void
    {
        if ($dette->getId() === null) {
            $this->insert($dette);
        } else {
            $this->update($dette);
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM dettes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function create(int $clientId, float $montant, string $date, string $motif): Dette
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO dettes (client_id, montant, date, motif, statut) 
             VALUES (:client_id, :montant, :date, :motif, 'En cours')"
        );
        $stmt->execute([
            'client_id' => $clientId,
            'montant' => $montant,
            'date' => $date,
            'motif' => $motif,
        ]);

        return new Dette(
            (int) $this->pdo->lastInsertId(),
            $clientId,
            $montant,
            $date,
            $motif,
            "En cours"
        );
    }

    private function insert(Dette $dette): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO dettes (client_id, montant, date, motif, statut) 
             VALUES (:client_id, :montant, :date, :motif, :statut)"
        );
        $stmt->execute([
            'client_id' => $dette->getClientId(),
            'montant' => $dette->getMontant(),
            'date' => $dette->getDate(),
            'motif' => $dette->getMotif(),
            'statut' => $dette->getStatut(),
        ]);

        $dette->setId((int) $this->pdo->lastInsertId());
    }

    private function update(Dette $dette): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE dettes 
             SET client_id = :client_id, montant = :montant, date = :date, 
                 motif = :motif, statut = :statut 
             WHERE id = :id"
        );
        $stmt->execute([
            'id' => $dette->getId(),
            'client_id' => $dette->getClientId(),
            'montant' => $dette->getMontant(),
            'date' => $dette->getDate(),
            'motif' => $dette->getMotif(),
            'statut' => $dette->getStatut(),
        ]);
    }

    private function hydrate(array $row): Dette
    {
        return new Dette(
            isset($row['id']) ? (int) $row['id'] : null,
            (int) $row['client_id'],
            (float) $row['montant'],
            $row['date'],
            $row['motif'],
            $row['statut'] ?? 'En cours'
        );
    }
}