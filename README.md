 # Rapport de Projet

## Application de Gestion de Commandes avec Laravel

---

## 1. Introduction

Dans le cadre de ce projet, nous avons développé une application web de gestion des commandes en utilisant le framework **Laravel** et une base de données **MySQL**.

L’objectif principal est de permettre la gestion complète des commandes, incluant la création, la modification, la suppression et l’affichage des données liées aux clients et aux produits.

---

##  2. Objectifs du projet

Les principaux objectifs sont :

* Concevoir une base de données relationnelle
* Implémenter un système CRUD (Create, Read, Update, Delete)
* Utiliser les relations Eloquent de Laravel
* Gérer la validation des formulaires
* Mettre en place une authentification sécurisée
* Générer des statistiques sur les commandes
* Implémenter des événements pour le suivi des modifications

---

## 🛠️ 3. Technologies utilisées

* **Laravel** : Framework PHP pour le développement web
* **MySQL** : Système de gestion de base de données
* **Blade** : Moteur de templates Laravel
* **PHP** : Langage backend
* **HTML/CSS** : Interface utilisateur

---

##  4. Conception de la base de données

La base de données contient les tables suivantes :

### 🔹 Table `clients`

* id
* nom
* email

### 🔹 Table `produits`

* id
* nom
* prix

### 🔹 Table `commandes`

* id
* client_id (clé étrangère)
* date

### 🔹 Table `details_commandes`

* id
* commande_id (clé étrangère)
* produit_id (clé étrangère)
* quantite

---

##  5. Relations entre les tables

* Un **client** peut avoir plusieurs commandes (1 → N)
* Une **commande** appartient à un seul client (N → 1)
* Une **commande** contient plusieurs produits via `details_commandes`
* Un **produit** peut apparaître dans plusieurs commandes

---

##  6. Fonctionnalités principales

###  Gestion des commandes

* Ajouter une commande
* Modifier une commande
* Supprimer une commande
* Afficher la liste des commandes avec pagination

###  Gestion des détails de commande

* Ajouter des produits à une commande
* Afficher les produits d’une commande

###  Authentification

* Protection des routes avec middleware `auth`

###  Validation

* Vérification des champs obligatoires
* Validation des formats (date, etc.)

---

##  7. Interface utilisateur

L’interface est développée avec Blade et comprend :

* Une page de liste des commandes
* Un formulaire d’ajout
* Un formulaire de modification
* Un système de pagination (10 éléments par page)
* Une interface simple et intuitive

---

##  8. Données de test (Seeders)

Des seeders ont été utilisés pour insérer des données de test dans les tables :

* Clients fictifs
* Produits avec prix
* Commandes associées

---

##  9. Statistiques

Des requêtes ont été implémentées pour :

* Calculer le nombre de commandes par client
* Calculer le chiffre d’affaires par produit

---

##  10. Gestion des événements

Un événement Laravel a été utilisé pour :

* Suivre les modifications des commandes
* Enregistrer l’historique des actions

---

##  11. Difficultés rencontrées

* Gestion des relations entre les tables
* Manipulation des données liées (produits dans commandes)
* Validation des formulaires complexes
* Organisation du code (MVC)

---

##  12. Améliorations possibles

* Ajouter un système de rôles (admin / utilisateur)
* Créer une API REST
* Ajouter un tableau de bord avec graphiques
* Améliorer le design avec Bootstrap ou Tailwind
* Implémenter des notifications en temps réel

---

##  13. Conclusion

Ce projet a permis de mettre en pratique les concepts fondamentaux de Laravel, notamment :

* Le modèle MVC
* Les relations Eloquent
* Les migrations et seeders
* La validation et la sécurité

Il constitue une base solide pour le développement d’applications web professionnelles.            transformer ce rapport en PDF prêt à rendre 


