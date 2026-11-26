# MON SITE WEB

Site web dynamique développé avec **Laravel 12** pour la promotion de produits et logiciels.

## Fonctionnalités

- 🏠 Page d'accueil publique avec les publications (produits/logiciels)
- 👤 Authentification complète (inscription, connexion, réinitialisation de mot de passe par email)
- 📝 Espace utilisateur avec profil et tableau de bord
- ✉️ Formulaire de contact (réservé aux utilisateurs inscrits)
- 🛠️ Back-office administrateur :
  - CRUD des publications (visible sur la page d'accueil)
  - Gestion des utilisateurs (rôle admin, réinitialisation de mot de passe)
  - Lecture/suppression des messages reçus

## Compte admin par défaut

- **Email :** admin@monsite.local
- **Mot de passe :** admin12345
- ⚠️ Changez ce mot de passe en production !

## Déploiement local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Déploiement Railway

1. Poussez ce repo sur GitHub
2. Créez un projet sur [Railway](https://railway.app) et connectez le repo
3. Ajoutez un service **MySQL** au projet
4. Définissez les variables d'environnement (voir `.env.example`)
5. Déployez

## Stack

- PHP 8.2+ / Laravel 12
- SQLite (dev) / MySQL (production)
- Tailwind CSS via CDN
- Blade
