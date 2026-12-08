# 🦁 Zoo'Land : site de gestion d'un zoo (PHP + Oracle)

Application web pour **gérer les données d'un zoo** (animaux, enclos, soins, personnel, boutiques…) avec un **contrôle d'accès selon le rôle** de l'utilisateur.
Projet réalisé en binôme dans le cadre d'une SAE (Situation d'Apprentissage et d'Évaluation) en Licence Informatique à l'UPJV.

## Fonctionnalités

- Connexion par identifiant et mot de passe, session obligatoire pour accéder au site
- Mots de passe **hachés** (`password_hash` / `password_verify`), modification du mot de passe
- 5 rôles avec des droits différents : directeur, soigneur, réparateur, responsable boutique, employé de boutique
- Afficher, rechercher, ajouter, modifier et supprimer des lignes dans les tables autorisées
- Page de **requêtes complexes** pour obtenir des informations croisées
- Base de données conçue de A à Z : MCD, schéma relationnel, une trentaine de tables, jeu de données d'exemple

## Technologies

- PHP (OCI8), HTML, CSS
- Base de données Oracle, SQL
- Modélisation Merise (MCD / MLD)

## Structure

| Dossier / fichier | Rôle |
|---|---|
| `base-de-donnees/` | Scripts SQL : création, remplissage, suppression, requêtes d'exemple |
| `site/bd.sql`, `site/drop.sql` | Création / suppression des tables utilisées par le site |
| `site/public_html/index.php` | Page de connexion |
| `site/public_html/dashboard.php` | Menu principal après connexion |
| `site/public_html/afficher.php` | Affichage et recherche dans les tables |
| `site/public_html/ajouter.php` | Ajout d'une ligne |
| `site/public_html/rechercher_modifier_supprimer.php` | Recherche, modification, suppression |
| `site/public_html/complexe.php` | Requêtes complexes |
| `site/public_html/commun.php` | Fonctions communes (connexion, rôles, hachage) |

## Lancer le projet

1. Avoir un serveur web avec PHP et l'extension **OCI8**, et un accès à une base **Oracle**
2. Exécuter `site/bd.sql` sur la base pour créer et remplir les tables
3. Copier `site/public_html/myparam.inc.example.php` en `myparam.inc.php` et y mettre vos identifiants Oracle
4. Ouvrir `index.php` dans le navigateur

Comptes de démonstration (données fictives du jeu d'essai) :

| Rôle | Identifiant | Mot de passe |
|---|---|---|
| Directeur de zoo | PE01 | pass123 |
| Soigneur | PE02 | pass456 |
| Réparateur | PE03 | pass789 |
| Responsable boutique | PE04 | pass321 |
| Employé de boutique | PE05 | pass654 |

## Auteurs

- Ayoub INSSI
- Melissa (binôme)

L3 Informatique, UPJV
