# DISWA

Application web de **transport et de location de véhicules** (DISWA Travel), construite avec **Laravel 5.6**. Elle comprend un site public bilingue (français et anglais) pour réserver un transfert ou une location, et un espace d'administration pour les agents.

## Aperçu

Captures réalisées sur une base de démonstration avec des données entièrement fictives (clients, véhicules, trajets). Les photos et le contenu du site proviennent du projet d'origine.

| Site public | Connexion |
|---|---|
| ![Accueil public](docs/screenshots/01-accueil-public.png) | ![Connexion](docs/screenshots/03-connexion.png) |

| Tableau de bord | Véhicules |
|---|---|
| ![Tableau de bord](docs/screenshots/04-tableau-de-bord.png) | ![Véhicules](docs/screenshots/05-vehicules.png) |

| Transports | Locations |
|---|---|
| ![Transports](docs/screenshots/08-transports.png) | ![Locations](docs/screenshots/10-locations.png) |

| Clients | Bilan |
|---|---|
| ![Clients](docs/screenshots/12-clients.png) | ![Bilan](docs/screenshots/17-bilan.png) |

Autres écrans : [accueil en anglais](docs/screenshots/02-accueil-public-en.png), [nouveau véhicule](docs/screenshots/06-vehicule-nouveau.png), [trajets](docs/screenshots/07-trajets.png), [nouveau transport](docs/screenshots/09-transport-nouveau.png), [nouvelle location](docs/screenshots/11-location-nouvelle.png), [fiche client](docs/screenshots/13-client-detail.png), [tarification](docs/screenshots/14-tarification.png), [journal](docs/screenshots/15-journal.png), [agents](docs/screenshots/16-agents.png), [lieux](docs/screenshots/18-lieux.png).

## Fonctionnalités

- **Site public** : page d'accueil bilingue (`/fr`, `/en`), demandes de réservation de transport et de location.
- **Transports** : trajets (départ, arrivée, type, nombre de places, date) à réserver puis à confirmer.
- **Locations** : réservations de véhicules à confirmer.
- **Parc** : véhicules, trajets et grille de tarification.
- **Clients** : fiche client, recherche, journal par client.
- **Agents et rôles** : trois rôles, `Super administrateur`, `Administrateur` et `Agent`. Les agents gèrent véhicules, trajets, transports, clients et locations. Les administrateurs ajoutent la tarification, la gestion des agents (dont le changement de mot de passe) et le journal d'activité.
- **Bilan** : synthèse de l'activité, et configuration des lieux de départ et d'arrivée.

## Prérequis

| Outil | Version |
|---|---|
| PHP | 7.1.3 ou plus récent, en PHP 7.x (`composer.json` exige `^7.1.3`) |
| Composer | oui |
| Base de données | MySQL |

Dépendances PHP principales : `laravel/framework` 5.6, `laravelcollective/html`, `reliese/laravel` (génération des modèles).

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Renseigner ensuite `.env` : nom de la base (`DB_DATABASE`), utilisateur et mot de passe MySQL (`DB_USERNAME`, `DB_PASSWORD`), et `APP_URL`.

```bash
php artisan migrate
```

Attention : les migrations de ce dépôt ne créent que les tables des utilisateurs, des mots de passe oubliés et des rôles. Les tables métier (clients, véhicules, trajets, transports, locations, tarifications, journal) n'ont pas de migration : les modèles ont été générés depuis une base existante avec Reliese. Il faut donc recréer ces tables à la main ou à partir d'une sauvegarde de la base d'origine, qui n'est pas dans ce dépôt.

## Lancer l'application

```bash
php artisan serve
```

Le site répond sur http://127.0.0.1:8000. Avec WAMP, il peut aussi être servi par Apache : le dossier `access/` redirige vers `public/`.

Pour le formulaire de newsletter, renseigner `MAILCHIMP_API_KEY` et `MAILCHIMP_LIST_ID` dans `public/php/mail-config.php` (valeurs d'exemple à remplacer).

## Structure

| Dossier | Contenu |
|---|---|
| `app/Models/` | Modèles (client, véhicule, trajet, transport, location, tarification, rôle, utilisateur, journal) |
| `app/Http/Controllers/` | Un contrôleur par ressource, plus l'authentification |
| `routes/web.php` | Routes publiques et routes protégées par rôle |
| `resources/views/` | Vues Blade (interface, site public, bilan, journal) |
| `resources/lang/` | Traductions françaises et anglaises |
| `public/` | Fichiers publics (CSS, JavaScript, images) et scripts de contact |

## Sécurité

Les fichiers `.env` ne sont pas versionnés et ne doivent jamais l'être. Le fichier `.env.production` d'origine n'a pas été publié. La clé Mailchimp d'origine a été retirée du dépôt : si elle est encore active, pense à la révoquer.
