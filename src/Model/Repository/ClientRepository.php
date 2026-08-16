<?php

namespace src\Model\Repository;

use src\Core\Database;
use src\Model\Entity\Client;
use PDO;

final class ClientRepository
{
    public function __construct(private ?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getInstance()->getConnection();
    }

    
    public function findById(int $id): ?Client
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, nom, telephone, email, solde 
             FROM clients 
             WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    
    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            "SELECT id, nom, telephone, email, solde 
             FROM clients 
             ORDER BY nom"
        );
        $stmt->setFetchMode(PDO::FETCH_ASSOC);

        return array_map(fn(array $row): Client => $this->hydrate($row), $stmt->fetchAll());
    }

    
    public function findByTelephone(string $telephone): ?Client
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, nom, telephone, email, solde 
             FROM clients 
             WHERE telephone = :telephone"
        );
        $stmt->execute(['telephone' => $telephone]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    
    public function findByEmail(string $email): ?Client
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, nom, telephone, email, solde 
             FROM clients 
             WHERE email = :email"
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    
    public function findByDette(): array
    {
        $stmt = $this->pdo->query(
            "SELECT id, nom, telephone, email, solde 
             FROM clients 
             WHERE solde > 0 
             ORDER BY solde DESC"
        );
        $stmt->setFetchMode(PDO::FETCH_ASSOC);

        return array_map(fn(array $row): Client => $this->hydrate($row), $stmt->fetchAll());
    }

    
    public function save(Client $client): void
    {
        if ($client->getId() === null) {
            $this->insert($client);
        } else {
            $this->update($client);
        }
    }

    
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM clients WHERE id = :id");
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    
    public function updateSolde(int $clientId, float $nouveauSolde): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE clients SET solde = :solde WHERE id = :id"
        );
        $stmt->execute(['solde' => $nouveauSolde, 'id' => $clientId]);

        return $stmt->rowCount() > 0;
    }

   
    public function create(string $nom, string $telephone, string $email, float $solde = 0): Client
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO clients (nom, telephone, email, solde) 
             VALUES (:nom, :telephone, :email, :solde)"
        );
        $stmt->execute([
            'nom' => $nom,
            'telephone' => $telephone,
            'email' => $email,
            'solde' => $solde,
        ]);

        $id = (int) $this->pdo->lastInsertId();

        return new Client($id, $nom, $telephone, $email, $solde);
    }

    private function insert(Client $client): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO clients (nom, telephone, email, solde) 
             VALUES (:nom, :telephone, :email, :solde)"
        );
        $stmt->execute([
            'nom' => $client->getNom(),
            'telephone' => $client->getTelephone(),
            'email' => $client->getEmail(),
            'solde' => $client->getSolde(),
        ]);

        $client->setId((int) $this->pdo->lastInsertId());
    }

    private function update(Client $client): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE clients 
             SET nom = :nom, telephone = :telephone, email = :email, solde = :solde 
             WHERE id = :id"
        );
        $stmt->execute([
            'id' => $client->getId(),
            'nom' => $client->getNom(),
            'telephone' => $client->getTelephone(),
            'email' => $client->getEmail(),
            'solde' => $client->getSolde(),
        ]);
    }

    private function hydrate(array $row): Client
    {
        return new Client(
            isset($row['id']) ? (int) $row['id'] : null,
            $row['nom'],
            $row['telephone'],
            $row['email'],
            (float) ($row['solde'] ?? 0.0)
        );
    }
}