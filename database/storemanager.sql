
CREATE TYPE role_type AS ENUM ('Admin', 'Vente', 'Stock', 'Inventaire');
CREATE TYPE statut_achat AS ENUM ('EN_COURS', 'RECU', 'ANNULE');
CREATE TYPE statut_paiement AS ENUM ('PAYE', 'NON_PAYE', 'PARTIEL');
CREATE TYPE type_mouvement AS ENUM ('ENTREE', 'SORTIE', 'AJUSTEMENT_INVENTAIRE');


CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role role_type NOT NULL DEFAULT 'Vente',
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT NOW()
);


CREATE TABLE fournisseurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    telephone VARCHAR(30),
    email VARCHAR(150),
    adresse TEXT,
    solde DECIMAL(12,2) DEFAULT 0, 
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE clients (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    telephone VARCHAR(30),
    email VARCHAR(150),
    adresse TEXT,
    detteTotale DECIMAL(12,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) UNIQUE NOT NULL,
    description TEXT
);


CREATE TABLE produits (
    id SERIAL PRIMARY KEY,
    reference VARCHAR(50) UNIQUE NOT NULL,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prixAchat DECIMAL(12,2) NOT NULL,
    prixVente DECIMAL(12,2) NOT NULL,
    quantite INTEGER DEFAULT 0, 
    seuilAlerte INTEGER DEFAULT 5, 
    categorie_id INTEGER REFERENCES categories(id) ON DELETE SET NULL,
    fournisseur_id INTEGER REFERENCES fournisseurs(id) ON DELETE SET NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT NOW()
);
CREATE INDEX idx_produits_nom ON produits(nom);
CREATE INDEX idx_produits_categorie ON produits(categorie_id);


CREATE TABLE commandes_achats (
    id SERIAL PRIMARY KEY,
    numero_bl VARCHAR(50) UNIQUE NOT NULL, 
    fournisseur_id INTEGER REFERENCES fournisseurs(id),
    statut statut_achat DEFAULT 'EN_COURS',
    totalAchat DECIMAL(12,2) DEFAULT 0,
    dateCommande DATE DEFAULT CURRENT_DATE,
    dateReception DATE,
    created_by INTEGER REFERENCES utilisateurs(id),
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE lignes_achats (
    id SERIAL PRIMARY KEY,
    commande_achat_id INTEGER REFERENCES commandes_achats(id) ON DELETE CASCADE,
    produit_id INTEGER REFERENCES produits(id),
    quantite INTEGER NOT NULL,
    coutUnitaire DECIMAL(12,2) NOT NULL, 
    totalLigne DECIMAL(12,2) GENERATED ALWAYS AS (quantite * coutUnitaire) STORED
);


CREATE TABLE commandes_ventes (
    id SERIAL PRIMARY KEY,
    numero_facture VARCHAR(50) UNIQUE NOT NULL,
    client_id INTEGER REFERENCES clients(id),
    overall_total DECIMAL(12,2) NOT NULL, 
    montantPaye DECIMAL(12,2) DEFAULT 0,
    statutPaiement statut_paiement DEFAULT 'NON_PAYE',
    modeReglement VARCHAR(50), 
    created_by INTEGER REFERENCES utilisateurs(id),
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE lignes_ventes (
    id SERIAL PRIMARY KEY,
    commande_vente_id INTEGER REFERENCES commandes_ventes(id) ON DELETE CASCADE,
    produit_id INTEGER REFERENCES produits(id),
    quantite INTEGER NOT NULL, 
    prixUnitaire DECIMAL(12,2) NOT NULL,
    totalLigne DECIMAL(12,2) GENERATED ALWAYS AS (quantite * prixUnitaire) STORED
);


CREATE TABLE mouvements_stock (
    id SERIAL PRIMARY KEY,
    produit_id INTEGER REFERENCES produits(id),
    type type_mouvement NOT NULL,
    quantite INTEGER NOT NULL, 
    quantite_avant INTEGER,
    quantite_apres INTEGER,
    reference_type VARCHAR(50), 
    reference_id INTEGER,
    created_by INTEGER REFERENCES utilisateurs(id),
    created_at TIMESTAMP DEFAULT NOW()
);
CREATE INDEX idx_mvt_produit ON mouvements_stock(produit_id);


CREATE TABLE sessions_inventaire (
    id SERIAL PRIMARY KEY,
    date_inventaire DATE DEFAULT CURRENT_DATE,
    statut VARCHAR(20) DEFAULT 'EN_COURS',
    created_by INTEGER REFERENCES utilisateurs(id),
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE lignes_inventaire (
    id SERIAL PRIMARY KEY,
    session_id INTEGER REFERENCES sessions_inventaire(id) ON DELETE CASCADE,
    produit_id INTEGER REFERENCES produits(id),
    quantite_theorique INTEGER,
    quantite_physique INTEGER,
    ecart INTEGER GENERATED ALWAYS AS (quantite_physique - quantite_theorique) STORED,
    justification TEXT
);


CREATE TABLE remboursements (
    id SERIAL PRIMARY KEY,
    client_id INTEGER REFERENCES clients(id),
    commande_vente_id INTEGER REFERENCES commandes_ventes(id),
    montant DECIMAL(12,2) NOT NULL,
    date_remboursement DATE DEFAULT CURRENT_DATE,
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE dettes (
    id SERIAl PRIMARY KEY,
    client_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    date DATE NOT NULL,
    motif TEXT NOT NULL,
    statut VARCHAR(50) DEFAULT 'EN COURS',
    FOREIGN KEY (client_id) REFERENCES clients(id)
);

