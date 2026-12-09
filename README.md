# Trip Planning

Application web de planification de voyages développée avec **Laravel 12**. Elle permet de créer et gérer des voyages, leurs destinations, activités, hébergements et moyens de transport, tout en suivant leur budget. Le projet intègre également une fonctionnalité de génération de voyages assistée par l'IA.

**Repository:** [github.com/Thierryyvan/Trip-Planning](https://github.com/Thierryyvan/Trip-Planning)

> **Projet universitaire réalisé en équipe.** Ce dépôt est une copie personnelle du projet. Les fonctionnalités décrites correspondent au projet ; elles ne signifient pas que chaque partie a été développée individuellement par le propriétaire de ce dépôt.

---

## Fonctionnalités | Features

### Gestion des voyages
- Consulter les voyages publics et rechercher un voyage.
- Créer, consulter, modifier et supprimer ses propres voyages.
- Organiser un voyage autour de destinations, activités, hébergements et transports.
- Calculer automatiquement le coût total à partir des éléments associés.

### Génération assistée par IA
- Générer une proposition de voyage à partir d'une description en langage naturel.
- Utiliser l'API **Mistral AI** pour proposer destinations, activités, hébergements et transports.

### Comptes et administration
- Inscription, connexion et déconnexion.
- Gestion du profil et du mot de passe.
- Vérification d'adresse e-mail et procédure de réinitialisation du mot de passe.
- Espace d'administration protégé pour gérer les voyages et leurs éléments associés.

### Interface
- Pages publiques : accueil, liste et détail des voyages, formulaire de contact.
- Interface web construite avec Blade, Tailwind CSS et Alpine.js.

---

## Stack technique | Tech stack

| Technologie | Utilisation |
|---|---|
| PHP 8.2+ | Langage backend |
| Laravel 12 | Framework backend |
| SQLite | Base de données par défaut |
| Blade | Templates côté serveur |
| Tailwind CSS | Styles |
| Alpine.js | Interactions frontend |
| Vite | Build et serveur frontend |
| Docker / Apache | Environnement conteneurisé |
| Mistral AI | Génération de voyages |
| Unsplash API | Images de destinations |

---

## Installation

### Prérequis

**Avec Docker**
- Docker Desktop ou Docker Engine avec Docker Compose.

**Sans Docker**
- PHP 8.2 ou supérieur et les extensions requises par Laravel.
- Composer.
- Node.js et npm.

### Option 1 — Docker (Apache)

Clonez le dépôt :

```bash
git clone https://github.com/Thierryyvan/Trip-Planning.git
cd Trip-Planning
```

Créez le fichier d'environnement :

```bash
cp .env.example .env
```

Construisez et démarrez le conteneur :

```bash
docker compose up -d --build
```

Le fichier Compose charge les variables de `.env`, conserve la base SQLite et les fichiers de stockage dans des volumes Docker, et ne monte pas le code source de l'hôte dans le conteneur. Les dépendances de développement sont incluses par défaut pour permettre les seeders de démonstration.

Pour une image de production, définissez dans votre environnement `APP_ENV=production`, `APP_DEBUG=false` et `INSTALL_DEV_DEPENDENCIES=false` avant la construction. N'exécutez pas les seeders de démonstration en production.

Générez la clé Laravel et initialisez la base de données :

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

L'application est accessible à l'adresse :

[http://localhost:8000](http://localhost:8000)

Pour arrêter les conteneurs :

```bash
docker compose down
```

### Option 2 — Installation locale

Clonez le dépôt et installez les dépendances :

```bash
git clone https://github.com/Thierryyvan/Trip-Planning.git
cd Trip-Planning

cp .env.example .env
composer install
npm install
```

Assurez-vous que le fichier SQLite existe, puis générez la clé et exécutez les migrations :

```bash
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
```

Lancez les services de développement :

```bash
composer run dev
```

L'application est accessible à l'adresse [http://localhost:8000](http://localhost:8000).

Pour compiler les ressources frontend pour un build :

```bash
npm run build
```

---

## Configuration

Les paramètres sont définis dans le fichier `.env`. Les principales variables spécifiques au projet sont :

| Variable | Rôle |
|---|---|
| `APP_KEY` | Clé de chiffrement Laravel, générée avec `php artisan key:generate` |
| `MISTRAL_API_KEY` | Clé API nécessaire à la génération de voyages par IA |
| `UNSPLASH_ACCESS_KEY` | Clé API utilisée pour récupérer des images de destinations |

Le modèle `.env.example` désactive le mode debug par défaut. En production, définissez également `APP_ENV=production` et `INSTALL_DEV_DEPENDENCIES=false`. Sans clé Mistral valide, la génération par IA ne peut pas fonctionner. Les fonctionnalités dépendant d'un service externe nécessitent une configuration correspondante.

**Sécurité :** ne publiez jamais votre fichier `.env`, vos clés API ou des identifiants réels. Utilisez des valeurs propres à votre environnement.

---

## Calcul du budget

Le coût total d'un voyage est calculé à partir de ses éléments :

- **Activités :** prix par personne × nombre de personnes.
- **Hébergements :** prix par nuit × nombre de nuits.
- **Transports :** prix par personne × nombre de personnes, ou tarif forfaitaire selon le type de tarification.

---

## Structure du projet

Le dépôt suit l'organisation habituelle d'une application Laravel :

```text
app/
  Http/
    Controllers/
      Admin/
      ...
    Middleware/
  Models/
database/
  factories/
  migrations/
  seeders/
resources/
  views/
  ...
routes/
  web.php
tests/
```

---

## Commandes utiles

```bash
# Exécuter les tests
php artisan test

# Appliquer les migrations
php artisan migrate

# Réinitialiser la base et réinsérer les données de démonstration
php artisan migrate:fresh --seed

# Compiler les ressources frontend
npm run build

# Démarrer / arrêter Docker
docker compose up -d
docker compose down
```

> `migrate:fresh` supprime les tables existantes avant de les recréer. À utiliser uniquement sur une base de développement ou de test.

---

## English

**Trip Planning** is a Laravel 12 web application for organizing trips, destinations, activities, accommodation and transportation while tracking the overall budget. It also includes an AI-assisted trip generation feature powered by the Mistral API.

### Main features
- Browse and search public trips.
- Create, view, update and delete personal trips.
- Manage destinations, activities, accommodation and transportation.
- Automatically calculate trip costs.
- Generate trip suggestions using Mistral AI.
- User registration, authentication, profile management and password reset.
- Protected administration area for managing trips and related resources.
- Public pages and a contact form.

### Technologies
PHP 8.2+, Laravel 12, SQLite, Blade, Tailwind CSS, Alpine.js, Vite, Docker, Apache, Mistral AI and Unsplash API.

### Quick start

```bash
git clone https://github.com/Thierryyvan/Trip-Planning.git
cd Trip-Planning
cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

Open [http://localhost:8000](http://localhost:8000).

For local development without Docker, install PHP dependencies with `composer install`, frontend dependencies with `npm install`, create the SQLite database, run `php artisan key:generate` and `php artisan migrate --seed`, then start the application with `composer run dev`.

Configure `MISTRAL_API_KEY` and `UNSPLASH_ACCESS_KEY` in your local `.env` file to enable the corresponding external integrations. Never commit secrets or real credentials.

---

## Note de sécurité

Les données de démonstration créées par les seeders sont destinées au développement. Les comptes et mots de passe de démonstration ne sont volontairement pas publiés dans ce README. **Ne déployez pas les comptes de démonstration ni les paramètres de développement sur un environnement accessible au public.** Vérifiez et remplacez les identifiants définis dans les seeders avant tout déploiement.

## Auteur

Dépôt personnel : [Thierryyvan](https://github.com/Thierryyvan)
