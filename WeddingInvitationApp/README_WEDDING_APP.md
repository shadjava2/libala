# WeddingInvitationApp

Application Laravel 12 de creation et partage d'invitations digitales de mariage.

## Stack

- Laravel 12
- Laravel Breeze Blade
- TailwindCSS + Alpine.js
- MySQL
- Storage public pour les images
- `simplesoftwareio/simple-qrcode`

## Configuration locale

La configuration MySQL est deja placee dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=32768
DB_DATABASE=wedding_invitation_app
DB_USERNAME=shad
DB_PASSWORD="SDconceptsrdc@243"
FILESYSTEM_DISK=public
```

## Installation

```bash
composer install
npm install
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Si PowerShell bloque `npm`, utiliser `npm.cmd`.

## Comptes de test

- Admin : `admin@example.com` / `password`
- Client : `client@example.com` / `password`

## Routes principales

- Accueil : `/`
- Dashboard client : `/dashboard`
- Gestion invitations : `/invitations`
- Page publique demo : `/i/naomie-ornold-demo`
- RSVP demo : `/i/naomie-ornold-demo/confirmation`
- Admin : `/admin`

## Fonctionnalites incluses

- Authentification Breeze : register, login, profile, logout
- Roles `admin` et `client`
- CRUD invitation cote client
- Upload image principale, sections visuelles et galerie
- Programme du mariage
- QR code public
- Page publique mobile-first largeur max 430px
- Formulaire RSVP complet
- Dashboard admin simple : clients, invitations, confirmations, templates
