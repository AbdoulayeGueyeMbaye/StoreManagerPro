# Nom & Prénom : MBAYE ABDOULAYE GUEYE 
# Projet : StoreManager Pro (ERP PHP/POO)

# Phase 1
Heure de realisation de 20h jusqu'à 23h
Notamment l'application presente 4 acteurs raison pour laquel j'ai eu 4 diagrammes de usecase pour chacun 
.
Le premier c'est pour le Admin boutique qui apres avoir se connecter peut acceder au menu: consulter le Dashboard, faire des approvisionnements, consulter les fournisseurs, faire des ventes, gerer les dettes et produits. Et enfin il peut se deconnecter.

Le second c'est pour le chargé de vente: Une fois connecter il peut acceder aussi aux ventes, à la gestion et suivi des dettes.

le trosieme c'est pour chargé de stock: Il peut se connecter et acceder aux approvisionnements, receptionner, consulter les produits et creer un compte client.

Et le dernier: Inventaire: une fois se connecter il peut consulter le Catalogue (produits, clients, fournisseurs) Création et consultation du catalogue produits/tiers, sans accès aux ventes, dettes ni approvisionnements.

J'ai aussi le diagramme de classe qui compte plus de 10 classes et de relations d'association q'on peut noter sur les ligne de ventes et les lignes d'achats.
Les captures d'ecran des diagrammmes sont dans le dossier /docs/captureEcran

# Difficultes
J'ai rencontrer des difficultes sur les includes et les extends parfois je me perds sur ces deux concepts.

# Schéma SQL PostgreSQL / SQLite
Pour les schema j'ai creer une base de donnée nommée storemanager sur PostgrSql et j'ai creer toutes les tables que j'ai eu dans le diagramme de classe. Toutes les tables sont dans storemanager.sql.

Et pour SQLite c'est la premiere fois que j'utilise cette SGBD qui est plus leger que Postgresql et ne necessite pas de server. je l'ai installer sur le terminal par la commande sudo apt install SQLite3 par la suite j'ai creer les tables sur le terminal.

# Singleton Database & Fallback

# Phase 2 POO & Ventes 
# Entite POO 
Cette phase nous permet de creer les entity pour tous les classes exemple la table produits devient une classe produits, les colonnes deviennent des attributs, et les lignes deviennent des objets.

Apres voir creer la classe Produit avec le contructeur et les attributs qui sont private qui nous permettent de gerer 
## l'encapsulation
 c'est à dire que les données ne peuvent pas etre modifiées que dans cette classe produit. 
Et aussi qu'on met final Class produit veut dire que la classe produit ne peut pas etre herité.

# Model/Repository
C'est le pont entre l'application et la base de donnée c'est ici que se passe les requettes preparées et le mapping. On transforme les lignes SQL n objet. On a plusieurs Repository par exemple ProduitRepository.php avec la classe 
Explication du code de ProduitRepository.php: Apres avoir recuperer la base de donnée avec use PDO, on declare la classe final ProduitRepository avec le constructeur avec deux possibilités si le PDO existe on utilise sinon on utilise le Database. La methode findID() permet de trouver un prosuit par son ID. Si le prosuit existe on le recupere avec $row. 
FindAll() recupere tous les produits, la methode updateQuantite() modifie la quantite. Et en fin la methode hydrate() nous permet de transformer les ligne SQl en objet.
