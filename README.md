# 🏠 Gestion Immobilière - Plateforme de Gestion de Biens Immobiliers

Une application web moderne construite avec **Laravel 12**, **Tailwind CSS**, et **Alpine.js**. Cette plateforme permet de gérer l'ensemble des activités d'une agence immobilière, en connectant les **Administrateurs**, les **Agents immobiliers**, et les **Clients**.

Elle intègre également une API RESTful versionnée (`/api/v1`) protégée par Laravel Sanctum pour des intégrations externes ou mobiles.

---

## 🚀 Fonctionnalités Principales

### 🖥️ Rôles & Accès
L'application gère 3 rôles distincts avec des tableaux de bord et des autorisations spécifiques :

1. **👑 Administrateur**
   - **Tableau de Bord** : Vue d'ensemble de l'activité globale de l'agence.
   - **Gestion des Utilisateurs** : Création, modification, activation/désactivation des comptes (Admin, Agent, Client).
   - **Gestion des Biens** : Administration complète du catalogue de biens (création, modification, suppression).
   - **Suivi des Demandes & Visites** : Visualisation globale de toutes les visites planifiées et demandes soumises.
   - **Suivi des Transactions** : Suivi des ventes, locations et commissions de l'agence.

2. **💼 Agent Immobilier**
   - **Tableau de Bord** : Indicateurs de performance personnels et statistiques de ventes/locations.
   - **Gestion de Portefeuille** : Consultation et édition des biens immobiliers assignés.
   - **Gestion des Clients** : Suivi des clients attitrés et de leur historique de recherche.
   - **Gestion des Demandes** : Réception des demandes d'informations ou de visites formulées par les clients.
   - **Gestion des Visites** : Programmation et suivi des visites avec comptes-rendus/remarques.
   - **Gestion des Transactions** : Enregistrement des transactions (ventes/locations), calcul automatique de la commission d'agence et association des documents contractuels.

3. **👥 Client**
   - **Espace Personnel** : Suivi de ses demandes et de ses visites programmées.
   - **Catalogue Public & Filtrage** : Recherche avancée de biens immobiliers par type (maison, appartement, etc.), type de transaction (vente, location), budget, surface, et quartier.
   - **Soumission de Demandes** : Possibilité de soumettre une demande d'intérêt ou de visite directement depuis la fiche d'un bien.
   - **Mes Transactions & Factures** : Accès aux transactions passées et téléchargement des factures au format PDF.

---

## 🛠️ Stack Technique

- **Backend** : PHP 8.2+ / [Laravel 12](https://laravel.com)
- **Frontend** : Blade Templates, [Tailwind CSS 3](https://tailwindcss.com), [Alpine.js](https://alpinejs.dev), Axios
- **Base de données** : SQLite / MySQL
- **Sécurité / API** : [Laravel Sanctum](https://laravel.com/docs/sanctum) (Authentification par Token)
- **Tests** : PHPUnit 11

---

## 📐 Architecture de la Base de Données

Le schéma relationnel repose sur les entités principales suivantes :

- **`User`** : Gère les utilisateurs (Admin, Agent, Client) avec des attributs spécifiques comme le rôle, le budget, les préférences de recherche, l'état d'activation du compte, et l'agent référent (`referent_agent_id`).
- **`Bien`** : Contient les propriétés avec des détails de prix, surface, type, type de transaction, quartier, géolocalisation GPS (latitude/longitude), statut (`disponible`, `vendu`, `loue`, `archive`) et image principale.
- **`BienPhoto`** : Galerie d'images secondaires associées à un bien.
- **`Demande`** : Les requêtes d'intérêt initiées par les clients pour un bien spécifique.
- **`Visite`** : Les rendez-vous planifiés associés à une demande, avec statut (`planifiee`, `effectuee`, `annulee`) et remarques (rapport de visite).
- **`Transaction`** : Les actes de vente ou de location finalisés incluant le montant final, la commission d'agence, les documents associés sous format JSON et la date de la transaction.

---

## 🌐 API REST (`/api/v1`)

L'application propose des points de terminaison d'API protégés par **Sanctum** :

| Méthode | Route | Description | Accès |
| :--- | :--- | :--- | :--- |
| **POST** | `/api/v1/login` | Authentification et génération de token | Public |
| **GET** | `/api/v1/biens` | Liste des biens filtrable | Protégé |
| **POST** | `/api/v1/biens` | Ajouter un bien immobilier | Protégé |
| **GET** | `/api/v1/biens/{bien}` | Détails d'un bien | Protégé |
| **POST** | `/api/v1/biens/{bien}/photos` | Uploader des photos pour un bien | Protégé |
| **GET** | `/api/v1/clients` | Liste des clients de l'agent connecté | Protégé |
| **POST** | `/api/v1/visites` | Planifier une visite | Protégé |
| **PUT** | `/api/v1/visites/{visite}` | Mettre à jour une visite (statut, remarques) | Protégé |
| **POST** | `/api/v1/transactions` | Enregistrer une transaction | Protégé |
| **GET** | `/api/v1/dashboard` | Statistiques globales & performance des agents | Protégé |

---

## ⚙️ Installation et Configuration

### 1. Prérequis
Assurez-vous d'avoir installé sur votre machine :
- PHP (>= 8.2)
- Composer
- Node.js & NPM
- Un serveur de base de données (SQLite par défaut ou MySQL)

### 2. Cloner le projet
```bash
git clone <url-du-depot>
cd Gestion_immobiliere
```

### 3. Installation automatisée
Un script de configuration rapide est configuré dans le `composer.json` :
```bash
composer run setup
```
Ce script exécutera automatiquement :
- L'installation des dépendances PHP (`composer install`)
- La copie du fichier d'environnement (`.env`)
- La génération de la clé d'application (`php artisan key:generate`)
- L'exécution des migrations de base de données (`php artisan migrate --force`)
- L'installation des dépendances frontend (`npm install`)
- La compilation des assets de production (`npm run build`)

### 4. Peupler la base de données (Données de Démo)
Pour tester l'application avec des rôles et des données pré-configurés, exécutez le seeder de démonstration :
```bash
php artisan db:seed
```

### 5. Comptes de Test
Après avoir exécuté le seeder, vous pouvez utiliser les comptes suivants pour vous connecter (mot de passe : `password`) :

- 👑 **Administrateur** : `admin@immo.com`
- 💼 **Agents** : `agent1@immo.com` / `agent2@immo.com`
- 👥 **Clients** : `client1@immo.com` / `client2@immo.com`

### 6. Lancer le serveur de développement
Pour démarrer simultanément le serveur de développement Laravel Artisan, l'écoute des files d'attente (queues), les logs Pail et le serveur de développement Vite, lancez la commande :
```bash
composer run dev
```

---

## 🧪 Tests

Des tests unitaires et d'intégration couvrent l'application (comptes utilisateurs, facturation de transactions, API, profils).
Pour lancer la suite de tests, utilisez la commande :
```bash
composer test
```
