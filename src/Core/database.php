<?php
namespace App\Core;

use PDO;
use PDOException;


final class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;
    private string $driverUsed = 'unknown';

    private const PG_CONFIG = [
        'host' => '127.0.0.1',
        'port' => '5432',
        'dbname' => 'storemanager',
        'user' => 'abdellah',
        'password' => 'Agm1996',
        'charset' => 'utf8'
    ];

    private const SQLITE_PATH = __DIR__ . '/../../database/storemanager.db';

    private function __construct()
    {
        $this->connectWithFallback();
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function getDriver(): string
    {
        return $this->driverUsed;
    }

    
    private function connectWithFallback(): void
    {
        // 1. TENTATIVE POSTGRESQL
        try {
            $dsn = sprintf(
                "pgsql:host=%s;port=%s;dbname=%s;options='--client_encoding=%s'",
                self::PG_CONFIG['host'],
                self::PG_CONFIG['port'],
                self::PG_CONFIG['dbname'],
                self::PG_CONFIG['charset']
            );

            $this->pdo = new PDO(
                $dsn,
                self::PG_CONFIG['user'],
                self::PG_CONFIG['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            $this->driverUsed = 'pgsql';
            
        } catch (PDOException $e) {
            // 2. FALLBACK SQLITE
            try {
                $sqliteDir = dirname(self::SQLITE_PATH);
                if (!is_dir($sqliteDir)) {
                    mkdir($sqliteDir, 0755, true);
                }

                $this->pdo = new PDO(
                    'sqlite:' . self::SQLITE_PATH,
                    null,
                    null,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );

                $this->pdo->exec('PRAGMA foreign_keys = ON;');
                $this->pdo->exec('PRAGMA journal_mode = WAL;');

                $this->driverUsed = 'sqlite';

               
                $this->initializeSqliteIfEmpty();

            } catch (PDOException $e2) {
                throw new \RuntimeException(
                    "Impossible de se connecter à aucune base. PG Error: {$e->getMessage()} | SQLite Error: {$e2->getMessage()}"
                );
            }
        }
    }

    
    private function initializeSqliteIfEmpty(): void
    {
        $result = $this->pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='utilisateurs'")->fetch();
        
        if (!$result) {
           
             $schemaPath = __DIR__ . '/../../database/schema_sqlite.sql';
            if (file_exists($schemaPath)) {
                $sql = file_get_contents($schemaPath);
                $this->pdo->exec($sql);
            }
        }
    }

    
    public function isFallback(): bool
    {
        return $this->driverUsed === 'sqlite';
    }

    
    private function __clone() {}
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }

    
    public static function query(string $sql, array $params = []): array
    {
        $stmt = self::getInstance()->getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}