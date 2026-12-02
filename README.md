# Billetterie Sport

Plateforme de réservation d'événements sportifs (matchs, tournois, initiations…) réalisée avec Symfony 8.1.

## Membres

- Alain Rodhain
- Baptiste Broussolle
- Lucas Decret

## Prérequis

- PHP 8.4
- Composer
- MySQL 8
- Symfony CLI (facultatif, pour `symfony serve`)

## Installation

```bash
git clone https://github.com/Al1Rod/framework-backend.git
cd framework-backend
composer install
```

Dupliquer le fichier `.env` en `.env.local` et y mettre à jour l'accès à la base de données, par exemple :

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/billetterie?serverVersion=8.4.3&charset=utf8mb4"
```

Créer la base, exécuter les migrations puis charger les données de démonstration :

```bash
php bin/console d:d:c
php bin/console d:m:m
php bin/console doctrine:fixtures:load
```

Lancer le serveur :

```bash
symfony serve
```

Le site est disponible en français (`/fr`) et en anglais (`/en`).

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Utilisateur | user@test.fr | password |
| Administrateur | admin@test.fr | password |
| Super administrateur | superadmin@test.fr | password |
