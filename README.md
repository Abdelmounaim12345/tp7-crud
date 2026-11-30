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

Toutes les captures sont dans [`docs/captures/`](docs/captures) et le rapport complet dans
[`docs/Rapport_TP7_CRUD_PHP_PDO.pdf`](docs/Rapport_TP7_CRUD_PHP_PDO.pdf).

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

## Installation

1. Copier le dossier `tp7-crud` dans `C:\xampp\htdocs`.
2. Démarrer **Apache** et **MySQL** depuis le panneau de contrôle XAMPP.
3. Importer la base :

   ```bash
   mysql -u root < database/tp7_crud.sql
   ```

   ou via **phpMyAdmin → Importer → `database/tp7_crud.sql`**.
4. Ouvrir <http://localhost/tp7-crud/>.

La connexion PDO se configure dans [`database/connexion.php`](database/connexion.php)
(hôte `127.0.0.1`, base `tp7_crud`, utilisateur `root`, mot de passe vide par défaut sous XAMPP).

---

## Structure du projet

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
└── docs/                     captures d'écran + rapport PDF
```

---

## Fonctionnalités

- **Read** : listes avec `SELECT`, `fetchAll(PDO::FETCH_ASSOC)` et `INNER JOIN` pour afficher l'intitulé de
  la formation au lieu de l'identifiant.
- **Create** : formulaires POST, requêtes `INSERT` préparées, listes `<select>` alimentées depuis MySQL.
- **Update** : formulaires préremplis, requêtes `UPDATE` avec clause `WHERE`.
- **Delete** : page de confirmation, `DELETE ... WHERE id = :id` et gestion des erreurs de clé étrangère.
- Validation serveur des données, messages flash et navigation cohérente (accueil ↔ listes ↔ formulaires).

## Sécurité

- Toutes les requêtes sont **préparées** (`prepare()` / `execute()`) : protection contre l'injection SQL.
- `PDO::ATTR_EMULATE_PREPARES => false` : vraies requêtes préparées côté MySQL.
- `PDO::ERRMODE_EXCEPTION` : les erreurs SQL ne sont jamais affichées brutes à l'utilisateur.
- Échappement systématique des sorties avec `htmlspecialchars()`.

---

## Tests réalisés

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

**Auteur :** Abdelmounaim — Licence Développement Web Full Stack & DevOps · 2026/2027
**Enseignant :** M. Nefdaoui Aymane
