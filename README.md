# Apex Formation

Apex Formation est une plateforme de gestion d'un centre de formation. Elle permet de consulter les formations, de demander une inscription et d'assurer le suivi des étudiants, des séances et des paiements.

## Fonctionnalités

- Consultation publique des formations et demande d'inscription.
- Gestion des formations, des sessions, des étudiants, des formateurs et des demandes d'admission par l'administration.
- Espace étudiant pour consulter les formations suivies et effectuer les paiements.
- Espace formateur pour gérer les présences et les évaluations.
- Paiement en ligne via FedaPay.

## Technologies

- PHP 8.3 et Laravel 13.
- SQLite ou PostgreSQL.
- Vite, Tailwind CSS et Alpine.js.
- FedaPay pour les paiements.

## Installation locale

Prérequis : PHP 8.3, Composer, Node.js et npm.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

SQLite est la base de données par défaut. Pour l'utiliser, crée le fichier de base de données :

```bash
touch database/database.sqlite
```

Pour PostgreSQL, configure les variables de connexion `DB_*` dans `.env`. Configure également les paramètres `MAIL_*` pour l'envoi de courriels et `FEDAPAY_*` pour les paiements. Ne partage pas et ne committe pas les valeurs secrètes de `.env`.

Puis prépare la base et les ressources front-end :

```bash
php artisan migrate
npm ci
npm run build
```

Lance l'application avec :

```bash
php artisan serve
```

Pour traiter les tâches en arrière-plan, démarre également un worker :

```bash
php artisan queue:work
```

## Tests

```bash
php artisan test
```

## Déploiement Docker

La configuration Docker pour déployer l'application sur Render est présente dans le dépôt. Configure les variables d'environnement et le stockage persistant sur Render. L'image ne lance pas automatiquement les migrations.

## Initialisation de Render

Les migrations créent le schéma, mais pas de compte ni de formations. Pour créer un compte administrateur et les formations exemples avec des sessions ouvertes, configure temporairement `DB_URL` avec l'URL externe de PostgreSQL Render dans ton `.env` local, puis renseigne `BOOTSTRAP_ADMIN_EMAIL` et un `BOOTSTRAP_ADMIN_PASSWORD` d'au moins 8 caractères. Exécute ensuite :

```bash
php artisan config:clear
php artisan db:seed --class=ProductionDemoSeeder --force
```

Ce seeder ne crée pas de faux étudiants, formateurs ou demandes d'inscription. Après l'exécution, restaure la configuration de ta base locale. N'exécute pas le seeder complet `DatabaseSeeder` sur la base de production.
