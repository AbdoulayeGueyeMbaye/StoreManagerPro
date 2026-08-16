<?php
namespace App\Model\Repository;

use App\Core\Database;
use App\Model\Entity\Produit;
use PDO;

final class ProduitRepository
{
    public function __construct(private ?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?Produit
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM produits WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM produits ORDER BY nom");
        return array_map(fn($row) => $this->hydrate($row), $stmt->fetchAll());
    }

    public function updateQuantite(int $produitId, int $nouvelleQuantite): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE produits SET quantite = :qte WHERE id = :id"
        );
        $stmt->execute(['qte' => $nouvelleQuantite, 'id' => $produitId]);
    }

    private function hydrate(array $row): Produit
    {
        return new Produit(
            (int) $row['id'],
            $row['reference'],
            $row['nom'],
            (float) $row['prixachat'] ?? (float) $row['prixAchat'],
            (float) $row['prixvente'] ?? (float) $row['prixVente'],
            (int) $row['quantite'],
            (int) ($row['seuilalerte'] ?? $row['seuilAlerte'] ?? 5)
        );
    }
}