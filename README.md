# Touche Pas Au Klaxon

Application de covoiturage interne pour une entreprise.

## Installation

### Prérequis

- PHP 8.0 ou supérieur
- MySQL/MariaDB
- Apache
- XAMPP

### Étapes d'installation

1. **Cloner le projet**

```bash
   git clone [votre-repo]
   cd touche-pas-au-klaxon
```

2. **Créer la base de données**

   - Ouvrir phpMyAdmin : `http://localhost/phpmyadmin`
   - Exécuter le script `database/create_database.sql`
   - Exécuter le script `database/seed_data.sql`

3. **Configurer l'application**

   - Ouvrir `Config/config.php`
   - Vérifier les paramètres de connexion à la base de données
   - Adapter `BASE_URL` si nécessaire

4. **Lancer l'application**
   - Accéder à : `http://localhost/touche-pas-au-klaxon/`

## Comptes de test

### Administrateur

- Email : `alexandre.martin@email.fr`
- Mot de passe : `password123`

### Utilisateur

- Email : `sophie.dubois@email.fr`
- Mot de passe : `password123`

## Structure du projet

```
touche-pas-au-klaxon/
├── App/
│   ├── Controller/     # Contrôleurs
│   └── Model/          # Modèles
├── Config/             # Configuration
├── Core/               # Coeur de l'architecture
├── database/           # Base de données
├── Helpers/            # Fonctions utilitaires
├── public/             # Point d'entrée et assets
├── Routeur/            # Gestion des routes
└── templates/          # Vues HTML
```

## Fonctionnalités

### Utilisateur non connecté

- Consulter la liste des trajets disponibles

### Utilisateur connecté

- Créer un trajet
- Modifier ses trajets
- Supprimer ses trajets
- Voir les détails des trajets (contact)

### Administrateur

- Gérer les utilisateurs (consultation)
- Gérer les agences (CRUD)
- Gérer tous les trajets (consultation, suppression)
- Tableau de bord avec statistiques

## Technologies utilisées

- **Backend** : PHP 8.0+ (Architecture MVC)
- **Base de données** : MySQL/MariaDB
- **Frontend** : HTML5, CSS3, JavaScript
- **Framework CSS** : Bootstrap 5.3
- **Icônes** : Font Awesome 6.4

## Auteur

Projet réalisé dans le cadre d'une formation développeur web.
