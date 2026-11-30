# TP 7 — Conception et CRUD multi-entités

Application Web de gestion d'un **centre de formation** (formations, étudiants et modules) réalisée dans le
cadre du TP 7 de la Licence **Développement Web Full Stack & DevOps**.

**Stack :** PHP 8 · PDO · MySQL / MariaDB · XAMPP · HTML5 / CSS3

---

## Aperçu

| Accueil | Liste des étudiants (relation affichée) |
|---|---|
| ![Accueil](docs/captures/05-accueil.png) | ![Étudiants](docs/captures/07-etudiants-liste-relation.png) |

| Diagramme entité-association | Base `tp7_crud` (phpMyAdmin) |
|---|---|
| ![Diagramme](docs/captures/01-diagramme-entite-association.png) | ![phpMyAdmin](docs/captures/02-phpmyadmin-base-tp7_crud.png) |

Toutes les captures sont dans [`docs/captures/`](docs/captures).

---

## Contexte et règles métier

- le centre propose plusieurs **formations** ;
- chaque **étudiant** est rattaché à une seule formation ;
- une formation peut accueillir plusieurs étudiants (**1,N**) ;
- chaque formation contient plusieurs **modules** ;
- chaque module appartient à une seule formation (**1,N**).

## Modèle de données

| Table | Clé primaire | Attributs | Clé étrangère |
|---|---|---|---|
| `formations` | `id_formation` | `intitule`, `niveau`, `duree_mois`, `frais` | — |
| `etudiants`  | `id_etudiant`  | `nom`, `prenom`, `email`, `id_formation` | → `formations(id_formation)` |
| `modules`    | `id_module`    | `libelle`, `volume_heures`, `id_formation` | → `formations(id_formation)` |

Les clés étrangères utilisent `ON DELETE RESTRICT ON UPDATE CASCADE` : une formation encore liée à des
étudiants ou des modules ne peut pas être supprimée (intégrité référentielle).

Le diagramme est disponible dans [`_docs/diagramme.svg`](_docs/diagramme.svg).

---

## 1. Installation

### 1.1 Placer le projet

```bash
# Le projet doit être dans le dossier web de XAMPP
cd C:\xampp\htdocs
git clone https://github.com/Abdelmounaim12345/tp7-crud.git
```

### 1.2 Démarrer les services

```bash
# Depuis le panneau de contrôle XAMPP : démarrer Apache + MySQL
# ou en ligne de commande :
C:\xampp\apache\bin\httpd.exe
C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --standalone
```

### 1.3 Créer la base de données

```bash
# Import du script SQL (création des 3 tables + données de test)
cd C:\xampp\htdocs\tp7-crud
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database/tp7_crud.sql
```

Équivalent via **phpMyAdmin** : `Importer` → `database/tp7_crud.sql`.

### 1.4 Configurer la connexion

La connexion PDO se configure dans [`database/connexion.php`](database/connexion.php) :

```
hôte       : 127.0.0.1
base       : tp7_crud
utilisateur: root
mot de passe : (vide par défaut sous XAMPP)
```

### 1.5 Lancer l'application

```bash
# Avec Apache (recommandé)
start http://localhost/tp7-crud/

# Ou avec le serveur PHP intégré (développement)
C:\xampp\php\php.exe -S 127.0.0.1:8080 -t C:\xampp\htdocs
# puis http://127.0.0.1:8080/tp7-crud/
```

---

## 2. Vérification de la base (ligne de commande)

```bash
# Ouvrir le client MySQL
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4

# Dans l'invite mysql>
```

```sql
SHOW DATABASES;
USE tp7_crud;
SHOW TABLES;
```

Résultat attendu :

```
+--------------------+
| Tables_in_tp7_crud |
+--------------------+
| etudiants          |
| formations         |
| modules            |
+--------------------+
```

```sql
-- Structure des tables
DESCRIBE formations;
DESCRIBE etudiants;
DESCRIBE modules;
```

```sql
-- Contrôle des clés étrangères
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME,
       REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'tp7_crud' AND REFERENCED_TABLE_NAME IS NOT NULL;
```

```sql
-- Vérification des données et des relations (jointures)
SELECT e.id_etudiant, e.nom, e.prenom, f.intitule AS formation
FROM etudiants e
INNER JOIN formations f ON f.id_formation = e.id_formation
ORDER BY e.nom;

SELECT m.libelle, m.volume_heures, f.intitule AS formation
FROM modules m
INNER JOIN formations f ON f.id_formation = m.id_formation;

SELECT COUNT(*) AS nb_formations FROM formations;
SELECT COUNT(*) AS nb_etudiants  FROM etudiants;
SELECT COUNT(*) AS nb_modules    FROM modules;
```

```sql
-- Test de l'intégrité référentielle : doit être REFUSÉ
DELETE FROM formations WHERE id_formation = 1;
-- ERROR 1451 (23000): Cannot delete or update a parent row:
-- a foreign key constraint fails (fk_etudiant_formation)
```

---

## 3. Vérification de l'environnement PHP

```bash
# Version de PHP
C:\xampp\php\php.exe -v

# Extensions nécessaires (pdo_mysql obligatoire)
C:\xampp\php\php.exe -m | findstr /I "pdo mysql"

# Test de la connexion PDO depuis la ligne de commande
cd C:\xampp\htdocs\tp7-crud
C:\xampp\php\php.exe -r "require 'database/connexion.php'; echo 'Connexion PDO OK - ' . $pdo->query('SELECT COUNT(*) FROM formations')->fetchColumn() . ' formations', PHP_EOL;"
```

Résultat attendu :

```
Connexion PDO OK - 4 formations
```

---

## 4. Structure du projet

```
tp7-crud/
├── index.php                 page d'accueil (3 espaces de gestion)
├── assets/style.css          feuille de style commune
├── includes/
│   ├── header.php            en-tête + menu de navigation
│   └── footer.php
├── database/
│   ├── connexion.php         connexion PDO centralisée
│   └── tp7_crud.sql          création des tables + données de test
├── formations/               index.php  create.php  edit.php  delete.php
├── etudiants/                index.php  create.php  edit.php  delete.php
├── modules/                  index.php  create.php  edit.php  delete.php
├── _docs/diagramme.svg       diagramme entité-association
└── docs/                     captures d'écran
```

```bash
# Afficher l'arborescence du projet
tree /F /A
```

---

## 5. Fonctionnalités

- **Read** : listes avec `SELECT`, `fetchAll(PDO::FETCH_ASSOC)` et `INNER JOIN` pour afficher l'intitulé de
  la formation au lieu de l'identifiant.
- **Create** : formulaires POST, requêtes `INSERT` préparées, listes `<select>` alimentées depuis MySQL.
- **Update** : formulaires préremplis, requêtes `UPDATE` avec clause `WHERE`.
- **Delete** : page de confirmation, `DELETE ... WHERE id = :id` et gestion des erreurs de clé étrangère.
- Validation serveur des données, messages flash et navigation cohérente (accueil ↔ listes ↔ formulaires).

## 6. Sécurité

- Toutes les requêtes sont **préparées** (`prepare()` / `execute()`) : protection contre l'injection SQL.
- `PDO::ATTR_EMULATE_PREPARES => false` : vraies requêtes préparées côté MySQL.
- `PDO::ERRMODE_EXCEPTION` : les erreurs SQL ne sont jamais affichées brutes à l'utilisateur.
- Échappement systématique des sorties avec `htmlspecialchars()`.

---

## 7. Tests réalisés

| Test | Résultat |
|---|---|
| Affichage des trois listes | OK |
| Ajout d'une formation / d'un étudiant / d'un module | OK |
| Formulaire de modification prérempli | OK |
| Modification enregistrée en base | OK |
| Suppression ciblée (`WHERE id`) | OK |
| Suppression d'une formation liée refusée (FK) | OK |
| Navigation accueil ↔ listes ↔ formulaires | OK |

---

## 8. Commandes Git utilisées

```bash
cd C:\xampp\htdocs\tp7-crud

git init -b main
git add -A
git commit -m "TP 7 - Conception et CRUD multi-entites (PHP, PDO, MySQL)"

# Dépôt distant + envoi du code
gh repo create tp7-crud --public --source=. --remote=origin --push

# Ou avec un dépôt déjà créé
git remote add origin https://github.com/Abdelmounaim12345/tp7-crud.git
git push -u origin main

# Vérifications
git status
git log --oneline
git remote -v
```

---

**Auteur :** Abdelmounaim — Licence Développement Web Full Stack & DevOps · 2026/2027
**Enseignant :** M. Nefdaoui Aymane
