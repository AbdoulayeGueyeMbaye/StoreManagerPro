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


