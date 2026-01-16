# MeetField - Architecture MVC

## Structure du projet

Le projet a été réorganisé selon le pattern MVC (Model-View-Controller).

```
MeetField/
├── app/
│   ├── Controllers/          # Contrôleurs (logique métier)
│   │   ├── Controller.php     # Classe de base
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── AccountController.php
│   │   ├── ClubController.php
│   │   ├── SearchController.php
│   │   ├── AboutController.php
│   │   └── PartnerController.php
│   ├── Models/               # Modèles (accès aux données)
│   │   └── MeetField.php
│   └── Views/                # Vues (présentation)
│       ├── layouts/
│       │   ├── header.php
│       │   └── footer.php
│       ├── home/
│       ├── auth/
│       ├── account/
│       ├── club/
│       ├── search/
│       ├── about/
│       └── partner/
├── config/
│   └── routes.php           # Configuration des routes
├── public/                   # Point d'entrée public
│   ├── index.php            # Point d'entrée unique (router)
│   ├── .htaccess            # Configuration Apache
│   └── assets/              # Assets publics (CSS, JS, images)
│       ├── style.css
│       ├── app.js
│       └── img/
├── vendor/                   # Dépendances Composer
└── composer.json

```

## Configuration

### Routes

Les routes sont définies dans `config/routes.php` :

```php
return [
    '/' => ['HomeController', 'index'],
    '/login' => ['AuthController', 'login'],
    '/account' => ['AccountController', 'index'],
    '/club' => ['ClubController', 'show'],
    // ...
];
```

### Point d'entrée

Le point d'entrée unique est `public/index.php`. Toutes les requêtes sont routées via ce fichier.

### Configuration Apache

Le fichier `.htaccess` dans `public/` redirige toutes les requêtes vers `index.php` sauf les fichiers existants (assets, etc.).

## Utilisation

### Accéder à l'application

Si vous utilisez MAMP, configurez votre serveur pour pointer vers le dossier `public/` :

- URL : `http://localhost:8888/MeetField/public/`
- Ou configurez un VirtualHost pointant vers `public/`

### Développement

1. Les contrôleurs sont dans `app/Controllers/`
2. Les modèles sont dans `app/Models/`
3. Les vues sont dans `app/Views/`
4. Les assets sont dans `public/assets/`

### Ajouter une nouvelle route

1. Ajoutez la route dans `config/routes.php`
2. Créez le contrôleur dans `app/Controllers/`
3. Créez la vue dans `app/Views/`

## Namespace

- Controllers : `App\Controllers`
- Models : `App\Models`
- Le namespace est configuré dans `composer.json`


