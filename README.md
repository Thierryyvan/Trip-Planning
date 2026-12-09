# Trip Planner 🗺️

Application web de planification de voyages développée avec Laravel 12.
Organisez vos destinations, activités, hébergements et budget en un seul endroit.

---

## Prérequis

### Avec Docker (recommandé)
- [Docker Desktop](https://www.docker.com/products/docker-desktop/)

### Sans Docker
- PHP 8.4+
- Composer
- Node.js 18+
- npm

---

## Installation

### Avec Docker (recommandé — fonctionne sur Windows, Mac et Linux)
```bash
# 1. Cloner le projet

# Avoir un compte github pour pouvoir accéder au repo

git clone https://github.com/MIASHS-UGA-PWS/projet-trip-2026-l-akatsuki
cd projet-trip-2026-l-akatsuki

# 2. Copier le fichier de configuration
cp .env.example .env

# 3. Lancer les containers Docker
docker compose up -d

# 4. Entrer dans le container
docker compose exec app bash

# 5. Installer les dépendances PHP
composer install

# 6. Générer la clé d'application
php artisan key:generate

# 7. Créer la base de données et insérer les données de test
php artisan migrate:fresh --seed

# 8. Quitter le container
exit
```

Ouvrir [http://localhost:8000](http://localhost:8000)

---

### Sans Docker (développement local)
```bash
# 1. Cloner le projet
git clone https://github.com/MIASHS-UGA-PWS/projet-trip-2026-l-akatsuki
cd projet-trip-2026-l-akatsuki

# 2. Copier le fichier de configuration
cp .env.example .env

# 3. Installer les dépendances PHP
composer install

# 4. Installer les dépendances JavaScript
npm install

# 5. Générer la clé d'application
php artisan key:generate

# 6. Créer la base de données et insérer les données de test
php artisan migrate:fresh --seed

# 7. Lancer le serveur de développement
composer run dev
```

Ouvrir [http://localhost:8000](http://localhost:8000)

---

## Configuration

Après avoir copié `.env.example` en `.env`, les variables suivantes peuvent être configurées :

| Variable | Description | Obligatoire |
|----------|-------------|-------------|
| `APP_KEY` | Clé d'application (générée avec `php artisan key:generate`) | ✅ Oui |
| `MISTRAL_API_KEY` | Clé API Mistral pour la génération de voyage par IA | ❌ Non (fonctionnalité désactivée sans clé) |

---

## Comptes de test

| Rôle | Email | Mot de passe | Accès |
|------|-------|--------------|-------|
| Admin | admin@example.com | adminadmin | `/admin/*` + toutes les pages |
| Utilisateur | test@example.com | testtest | `/my-trips/*` + pages publiques |
| Utilisateur | test2@example.com | testtest | `/my-trips/*` + pages publiques |

---

## Fonctionnalités

### 1. Pages publiques

| Fonctionnalité | URL | Description |
|----------------|-----|-------------|
| Accueil | `/` | Affiche les 3 derniers voyages |
| Liste des voyages | `/trips` | Tous les voyages avec barre de recherche |
| Détail d'un voyage | `/trips/{id}` | Détail avec destinations et coût total |
| Contact | `/contact` | Formulaire de contact avec validation |

**Comment tester :**
- Rendez-vous sur `/trips` et tapez un mot dans la barre de recherche
- Cliquez sur "Voir le détail" pour voir un voyage avec son coût total calculé dynamiquement
- Remplissez le formulaire `/contact` — essayez de soumettre un email invalide pour voir la validation

---

### 2. Authentification

| Fonctionnalité | URL | Description |
|----------------|-----|-------------|
| Connexion | `/login` | Formulaire de connexion |
| Inscription | `/register` | Créer un compte |
| Déconnexion | Bouton "Logout" | Dans la navbar |
| Profil | `/profile` | Modifier ses informations et mot de passe |

**Comment tester :**
- Connectez-vous avec `test@example.com` / `testtest`
- Modifiez votre nom dans `/profile`
- Déconnectez-vous et reconnectez-vous

---

### 3. Espace utilisateur — Mes voyages

| Fonctionnalité | URL | Description |
|----------------|-----|-------------|
| Mes voyages | `/my-trips` | Liste des voyages de l'utilisateur connecté |
| Créer un voyage | `/my-trips/create` | Formulaire de création |
| Détail | `/my-trips/{id}` | Voyage complet avec destinations, activités, hébergements, transports |
| Modifier | `/my-trips/{id}/edit` | Modifier les infos du voyage |
| Supprimer | Bouton 🗑️ | Sur la liste |

**Comment tester :**
1. Connectez-vous avec `test@example.com` / `testtest`
2. Rendez-vous sur `/my-trips`
3. Cliquez sur "+ Nouveau voyage" et créez un voyage
4. Sur la page détail, ajoutez une destination, des activités, un hébergement et un transport
5. Vérifiez que le coût total se met à jour automatiquement

---

### 4. Génération de voyage par IA

**Comment tester :**
1. Configurez `MISTRAL_API_KEY` dans votre `.env`
2. Connectez-vous avec n'importe quel compte
3. Rendez-vous sur `/my-trips/create`
4. Dans la section "✨ Générer avec l'IA", décrivez votre voyage :
   > "Je veux un voyage d'un mois au Japon pour 2 personnes avec des activités culturelles et des hébergements confortables"
5. Cliquez sur "Générer" — le voyage complet est créé automatiquement avec destinations, activités, hébergements et transports

---

### 5. Espace administration

> Accessible uniquement avec le compte admin (`admin@example.com` / `adminadmin`)

| Fonctionnalité | URL | Description |
|----------------|-----|-------------|
| Voyages | `/admin/trips` | CRUD complet des voyages |
| Destinations | `/admin/destinations` | CRUD complet des destinations |
| Activités | `/admin/activities` | CRUD complet des activités |
| Hébergements | `/admin/accommodations` | CRUD complet des hébergements |
| Transports | `/admin/transports` | CRUD complet des transports |

**Comment tester :**
1. Connectez-vous avec `admin@example.com` / `adminadmin`
2. Cliquez sur le menu "Admin" dans la navbar
3. Essayez de créer, modifier et supprimer un voyage
4. Essayez d'accéder à `/admin/trips` avec un compte non-admin → vous obtenez une erreur 403

---

### 6. Calcul du coût total dynamique

Le coût total est calculé dynamiquement à partir des règles suivantes :

- **Activités** : `prix_par_personne × nombre_de_personnes`
- **Hébergements** : `prix_par_nuit × nombre_de_nuits`
- **Transports** :
  - Si `par_personne` : `prix × nombre_de_personnes`
  - Si `forfait` : `prix`

**Comment tester :**
1. Rendez-vous sur `/trips/{id}` ou `/my-trips/{id}`
2. Le coût total s'affiche en bas de la page
3. Ajoutez/supprimez des éléments et rechargez la page pour voir le total se mettre à jour

---

### 7. Validation des formulaires

**Comment tester :**
- Sur `/contact` : soumettez le formulaire vide → les erreurs s'affichent
- Sur `/admin/trips/create` : mettez une date de fin avant la date de début → erreur
- Sur `/admin/activities/create` : mettez une date en dehors des dates du voyage → erreur
- Sur `/admin/accommodations/create` : mettez une capacité inférieure au nombre de personnes → erreur

---

## Stack technique

| Technologie | Usage |
|-------------|-------|
| Laravel 12 | Framework PHP backend |
| PHP 8.4 | Langage backend |
| SQLite | Base de données |
| Bulma CSS | Framework CSS |
| Font Awesome | Icônes |
| Laravel Breeze | Authentification |
| Mistral AI | Génération de voyage par IA |
| Docker + Apache | Conteneurisation |

---

## Commandes utiles
```bash
# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Dans Docker
docker compose up -d        # Démarrer
docker compose down         # Arrêter
docker compose exec app bash # Entrer dans le container
```