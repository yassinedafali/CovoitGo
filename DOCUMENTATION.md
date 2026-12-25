# Documentation technique — CovoitGo

## 1. Présentation

CovoitGo est un projet d'application web de covoiturage. La version examinée permet à un visiteur de consulter les trajets enregistrés et de rechercher un trajet à partir de sa ville de départ et de sa destination.

Cette documentation correspond aux fichiers présents dans l'archive remise. Elle distingue les éléments réellement implémentés des fonctionnalités qui restent à développer.

## 2. Technologies

- **PHP** : traitement côté serveur.
- **MySQL 8.4** : stockage des données.
- **MySQLi** : connexion et requêtes PHP/MySQL dans le code actuel.
- **HTML** : structure des pages.
- **Tailwind CSS** : mise en forme via CDN.
- **Docker** : exécution locale du serveur MySQL.

**Compatibilité avec le brief :** le code remis utilise MySQLi. Le brief pédagogique mentionne PDO, tandis que la feuille de route évoque MySQLi. Il faut confirmer avec l'encadrant quelle interface est exigée pour l'évaluation. Cette documentation ne prétend pas que PDO est déjà utilisé.

## 3. Architecture des fichiers

```text
CovoitGo/
├── config/
│   └── database.php
├── docs/
│   ├── mermaid-diagram.png
│   └── uml daigrame .png
├── index.php
├── trips.php
└── README.md
```

### `config/database.php`

Ce fichier crée la connexion MySQLi à la base `covoitgo`. Les paramètres actuels concernent un serveur local sur le port `3306`.

Les identifiants ne doivent pas être conservés en clair dans un dépôt Git public. Il faut les déplacer vers des variables d'environnement ou une configuration locale ignorée par Git, puis changer tout mot de passe qui a déjà été exposé.

### `index.php`

Cette page contient :
- la navigation principale ;
- la présentation du service ;
- un formulaire de recherche ;
- deux champs : ville de départ et ville d'arrivée.

Le formulaire envoie les valeurs vers `trips.php` avec la méthode `GET`.

### `trips.php`

Cette page :
- lit les paramètres `departure` et `destination` ;
- prépare une requête SQL avec `LIKE` ;
- lie les deux valeurs avec `bind_param("ss", ...)` ;
- exécute la requête ;
- affiche les trajets sous forme de cartes.

Les cartes présentent la ville de départ, la destination, la date, l'heure, le nombre de places disponibles et le prix.

Le lien « Réserver » pointe actuellement vers `#` : aucune réservation n'est déclenchée par ce bouton dans le code fourni.

## 4. Modèle de données

La base MySQL locale s'appelle `covoitgo`. Elle contient quatre tables.

### 4.1 Table `users`

| Colonne | Type | Contraintes observées |
|---|---|---|
| `id` | `INT` | Clé primaire, auto-incrémentée |
| `name` | `VARCHAR(100)` | NOT NULL |
| `eamil` | `VARCHAR(100)` | NOT NULL, UNIQUE |
| `phone` | `VARCHAR(20)` | NULL autorisé |
| `password` | `VARCHAR(150)` | NULL autorisé |

Attention : le nom réel de la colonne est `eamil`. C'est une faute de frappe dans le schéma actuel. Ne pas écrire `email` dans une requête sans corriger d'abord la base et le code de manière coordonnée.

### 4.2 Table `trips`

| Colonne | Type | Contraintes observées |
|---|---|---|
| `id` | `INT` | Clé primaire, auto-incrémentée |
| `driver_id` | `INT` | NOT NULL, clé étrangère vers `users.id` |
| `departure` | `VARCHAR(100)` | NOT NULL |
| `destination` | `VARCHAR(100)` | NULL autorisé |
| `date` | `DATE` | NOT NULL |
| `time` | `TIME` | NOT NULL |
| `price` | `DECIMAL(10,2)` | NOT NULL |
| `available_seats` | `INT` | NOT NULL, CHECK supérieur ou égal à zéro |

### 4.3 Table `reservations`

| Colonne | Type | Contraintes observées |
|---|---|---|
| `id` | `INT` | Clé primaire, auto-incrémentée |
| `user_id` | `INT` | NOT NULL, clé étrangère vers `users.id` |
| `trip_id` | `INT` | NOT NULL, clé étrangère vers `trips.id` |
| `seats` | `INT` | NULL autorisé, CHECK supérieur ou égal à zéro |
| `statut` | `ENUM` | NOT NULL : `Confirmed`, `Pending`, `Cancelled` |

### 4.4 Table `reviews`

| Colonne | Type | Contraintes observées |
|---|---|---|
| `id` | `INT` | Clé primaire, auto-incrémentée |
| `user_id` | `INT` | NOT NULL, clé étrangère vers `users.id` |
| `trip_id` | `INT` | NOT NULL, clé étrangère vers `trips.id` |
| `rating` | `INT` | NOT NULL, CHECK entre 0 et 10 |
| `comment` | `VARCHAR(300)` | NULL autorisé |

## 5. Relations entre les tables

- Un utilisateur peut proposer plusieurs trajets : `trips.driver_id` référence `users.id`.
- Un utilisateur peut effectuer plusieurs réservations : `reservations.user_id` référence `users.id`.
- Un trajet peut recevoir plusieurs réservations : `reservations.trip_id` référence `trips.id`.
- Un utilisateur peut publier plusieurs avis : `reviews.user_id` référence `users.id`.
- Un trajet peut recevoir plusieurs avis : `reviews.trip_id` référence `trips.id`.

Les clés étrangères observées assurent l'intégrité référentielle entre ces tables.

## 6. Fonctionnement de la recherche

Le formulaire de recherche de `index.php` utilise `method="GET"` et transmet les champs `departure` et `destination`.

Dans `trips.php` :
1. Les paramètres sont lus avec `$_GET` et une valeur vide est utilisée si le paramètre n'existe pas.
2. La requête SQL utilise deux conditions `LIKE`.
3. Les marqueurs `?` sont associés aux valeurs avec `bind_param("ss", ...)`.
4. La requête est exécutée.
5. Les résultats sont récupérés avec `fetch_assoc()` et affichés.

L'utilisation d'une requête préparée évite de concaténer directement les valeurs de recherche dans la requête SQL.

## 7. Installation et exécution locale

### Démarrer le conteneur MySQL existant

```bash
sudo docker start mysql-db
sudo docker ps
```

Le conteneur observé utilise `mysql:8.4` et publie le port `3306`.

### Vérifier la base

```bash
sudo docker exec -it mysql-db mysql -u root -p
```

Dans le client MySQL :

```sql
SHOW DATABASES;
USE covoitgo;
SHOW TABLES;
```

Tables présentes : `users`, `trips`, `reservations`, `reviews`.

### Démarrer PHP

Depuis la racine du projet :

```bash
php -S localhost:8000
```

Puis ouvrir `http://localhost:8000/`.

La connexion de `config/database.php` doit correspondre aux paramètres du serveur MySQL local. Ne pas inscrire de mot de passe réel dans cette documentation ou dans un dépôt public.

## 8. Fonctionnalités non présentes dans les fichiers examinés

Les éléments suivants ne sont pas implémentés dans les fichiers PHP fournis :
- inscription et connexion fonctionnelles ;
- création, modification et suppression des trajets ;
- réservation fonctionnelle ;
- ajout d'avis depuis l'interface ;
- gestion de profil ou tableau de bord.

Les tables nécessaires aux réservations et aux avis existent dans la base, mais leur présence ne signifie pas que les fonctionnalités correspondantes sont déjà disponibles dans l'interface.

## 9. Limites et améliorations recommandées

1. Sécuriser la configuration de la base : retirer les identifiants du code versionné, utiliser une configuration locale et changer les mots de passe exposés.
2. Supprimer l'affichage public du message de connexion réussie.
3. Ajouter une gestion des erreurs sans afficher les détails techniques aux visiteurs.
4. Implémenter les fonctionnalités restantes selon les exigences validées.
5. Vérifier l'exigence MySQLi ou PDO auprès de l'encadrant.
6. Corriger le nom `eamil` en `email` seulement en mettant à jour ensemble la base, les requêtes et le code.
7. Ajouter les fichiers de livraison demandés s'ils sont obligatoires : `schema.sql`, `seed.sql`, `queries.sql` et `docker-compose.yml`.

## 10. Diagrammes

Les images de diagrammes fournies dans le projet sont conservées dans le dossier `docs/` :
- `mermaid-diagram.png`
- `uml daigrame .png`
