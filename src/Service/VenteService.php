<?php
namespace App\Service;

use App\Model\Repository\ClientRepository;
use App\Model\Repository\ProduitRepository;
use App\Model\Repository\VenteRepository;
use PDO;
use PDOException;

final class VenteService
{
    public function __construct(
        private PDO $pdo,
        private ProduitRepository $produitRepo,
        private ClientRepository $clientRepo,
        private VenteRepository $venteRepo
    ) {}

    public function validerVente(
        int $clientId,
        array $lignesPanier,   
        float $montantPaye,
        string $modeReglement,
        int $userId
    ): int {
        $client = $this->clientRepo->findById($clientId);
        if (!$client) {
            throw new \RuntimeException("Client introuvable");
        }

        $total = 0.0;
        $produits = [];

        foreach ($lignesPanier as $ligne) {
            $produit = $this->produitRepo->findById((int) $ligne['produit_id']);
            if (!$produit || $produit->getQuantite() < (int) $ligne['quantite']) {
                throw new \RuntimeException("Stock insuffisant pour {$produit?->getNom()}");
            }
            $total += $produit->getPrixVente() * (int) $ligne['quantite'];
            $produits[] = [$produit, (int) $ligne['quantite']];
        }

        $reste = $total - $montantPaye;
        if ($reste > 0 && !$client->peutEmprunter($reste)) {
            throw new \RuntimeException("Limite de crédit dépassée");
        }

        try {
            $this->pdo->beginTransaction();

            $commandeId = $this->venteRepo->createCommande(
                $clientId, $total, $montantPaye, $modeReglement, $userId
            );

            foreach ($produits as [$produit, $qte]) {
                $this->venteRepo->addLigne($commandeId, $produit->getId(), $qte, $produit->getPrixVente());
                $produit->decrementerStock($qte);
                $this->produitRepo->updateQuantite($produit->getId(), $produit->getQuantite());
                $this->venteRepo->logMouvementStock($produit->getId(), 'SORTIE', $qte, $userId, $commandeId);
            }

            if ($reste > 0) {
                $this->clientRepo->ajouterDette($clientId, $reste);
            }

            $this->pdo->commit();
            return $commandeId;

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}