# Véhicloc - Application de location de voitures

Application web de location de voitures développée avec **Symfony 7** dans le cadre d'un exercice de formation.

## 📋 Description du projet

Véhicloc est une plateforme de location de voitures basée à Saint-Étienne. L'application permet de :

- **Consulter** la liste des véhicules disponibles à la location
- **Visualiser** les détails d'un véhicule (description, prix, caractéristiques)
- **Ajouter** de nouveaux véhicules via un formulaire
- **Supprimer** des véhicules existants

## 🛠️ Technologies utilisées

- **Framework** : Symfony 7
- **Base de données** : MySQL 8.0
- **Moteur de templates** : Twig
- **ORM** : Doctrine
- **Serveur local** : Symfony CLI / XAMPP

## 📁 Structure du projet

```
exercice_P8/
├── assets/                     # Assets front-end (CSS, JS)
│   └── styles/
│       └── app.css
├── config/                     # Configuration Symfony
│   ├── packages/               # Configuration des bundles
│   └── routes/                 # Configuration des routes
├── migrations/                 # Migrations Doctrine
├── public/                     # Dossier public (point d'entrée)
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css       # Styles CSS
│   │   ├── icons/              # Icônes du site
│   │   └── img/                # Images du site
│   └── index.php
├── src/
│   ├── Controller/
│   │   └── VoituresController.php   # Contrôleur principal
│   ├── Entity/
│   │   └── Voiture.php              # Entité Voiture
│   ├── Form/
│   │   └── VoitureType.php          # Formulaire de création
│   └── Repository/
│       └── VoitureRepository.php    # Repository Doctrine
├── templates/
│   ├── base.html.twig               # Template de base (header/footer)
│   ├── accueil.html.twig            # Page d'accueil (liste des voitures)
│   ├── voiture.html.twig            # Page de détail d'une voiture
│   └── nouvelle-voiture.html.twig   # Formulaire d'ajout
├── data_voitures.sql                # Données de test SQL
├── .env                             # Variables d'environnement
├── composer.json                    # Dépendances PHP
└── README.md
```

## ⚙️ Installation

### Prérequis

- PHP 8.2 ou supérieur
- Composer
- MySQL 8.0
- Symfony CLI (recommandé)

### Étapes d'installation

1. **Cloner le repository**
   ```bash
   git clone https://github.com/gregmelo/exercice_p8.git
   cd exercice_p8
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configurer la base de données**
   
   Modifier le fichier `.env` ou créer un fichier `.env.local` :
   ```env
   DATABASE_URL="mysql://root@127.0.0.1:3306/vehicloc?serverVersion=8.0.32&charset=utf8mb4"
   ```

4. **Créer la base de données**
   ```bash
   symfony console doctrine:database:create
   ```

5. **Mettre à jour le schéma**
   ```bash
   symfony console doctrine:schema:update --force
   ```

6. **Charger les données de test** (optionnel)
   ```bash
   mysql -u root vehicloc < data_voitures.sql
   ```

7. **Lancer le serveur de développement**
   ```bash
   symfony server:start
   ```

8. **Accéder à l'application**
   
   Ouvrir [http://localhost:8000](http://localhost:8000) dans votre navigateur.

## 🗺️ Routes de l'application

| Route | Nom | Description |
|-------|-----|-------------|
| `/` | `app_accueil` | Page d'accueil avec la liste des voitures |
| `/voiture/{id}` | `app_voiture_detail` | Page de détail d'une voiture |
| `/voiture/ajouter` | `app_voiture_ajouter` | Formulaire d'ajout d'une voiture |
| `/voiture/{id}/supprimer` | `app_voiture_supprimer` | Suppression d'une voiture |

## 🚗 Entité Voiture

L'entité `Voiture` contient les champs suivants :

| Champ | Type | Description |
|-------|------|-------------|
| `id` | int | Identifiant unique (auto-incrémenté) |
| `nom` | string (255) | Nom du véhicule |
| `description` | text | Description détaillée |
| `prixQuotidient` | float | Prix de location par jour (€) |
| `prixMensuel` | float | Prix de location par mois (€) |
| `places` | int | Nombre de places |
| `manuelle` | bool | Type de boîte (true = manuelle, false = automatique) |

## 📝 Formulaire d'ajout

Le formulaire de création d'une voiture inclut les validations suivantes :

- **Nom** : obligatoire, max 255 caractères
- **Description** : obligatoire
- **Prix mensuel** : obligatoire, doit être positif
- **Prix journalier** : obligatoire, doit être positif
- **Nombre de places** : sélection de 1 à 9
- **Boîte de vitesse** : choix entre Manuelle et Automatique

## 🎨 Templates Twig

L'application utilise l'héritage de templates Twig :

- `base.html.twig` : structure globale (header, footer, navigation)
- Les autres templates étendent `base.html.twig` et définissent le bloc `body`

### Filtres Twig utilisés

- `number_format` : formatage des prix
- `u.truncate` : troncature de texte avec ellipsis (nécessite `twig/string-extra`)

## 🔧 Commandes utiles

```bash
# Lancer le serveur
symfony server:start

# Vider le cache
symfony console cache:clear

# Voir les routes
symfony console debug:router

# Mettre à jour le schéma BDD
symfony console doctrine:schema:update --force

# Créer une migration
symfony console make:migration

# Exécuter les migrations
symfony console doctrine:migrations:migrate
```

## 📦 Dépendances principales

- `symfony/framework-bundle` : Framework Symfony
- `doctrine/orm` : ORM Doctrine
- `doctrine/doctrine-bundle` : Intégration Doctrine/Symfony
- `twig/twig` : Moteur de templates
- `twig/string-extra` : Filtres Twig supplémentaires
- `symfony/form` : Composant de formulaires
- `symfony/validator` : Composant de validation

## 👤 Auteur

**Gregory Melo**

---

*Projet réalisé dans le cadre d'un exercice de formation Symfony.*
