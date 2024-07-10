# GeocaptchaBundle

Bundle permettant d'intégrer Geocaptcha dans un projet Symfony.

Voici un [exemple](./example/) d'utilisation du bundle.

## Installation

-   ajouter le dépôt git comme `repository` dans le fichier `composer.json` (nécessaire tant que le bundle n'est pas publié sur packagist.org)

```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/IGNF/GeocaptchaBundle.git"
    }
]
```

-   installer le bundle avec composer

```sh
composer require ignf/geocaptcha-bundle:dev-main
```

## Configuration

-   config/bundles.php (nécessaire tant qu'une recipe symfony flex n'est pas disponible)

```php
return [
    Ignf\GeocaptchaBundle\GeocaptchaBundle::class => ['all' => true],
];
```

-   config/packages/geocaptcha.yaml (nécessaire tant qu'une recipe symfony flex n'est pas disponible)

```yaml
geocaptcha:
    appId: "%env(resolve:GEOCAPTCHA_APP_ID)%"
    apiKey: "%env(resolve:GEOCAPTCHA_API_KEY)%"
    apiBaseUrl: "%env(resolve:GEOCAPTCHA_API_BASE_URL)%"
```

-   .env.local

```ini
GEOCAPTCHA_APP_ID=changeme
GEOCAPTCHA_API_KEY=changeme
GEOCAPTCHA_API_BASE_URL=changeme # sans slash à la fin
```

## Fonctionnalités

| description                                                                                                     | statut  |
| --------------------------------------------------------------------------------------------------------------- | ------- |
| un FormType qui intégre le Geocaptcha dans un formulaire symfony                                                | fait    |
| config d'injection de dépendance du bundle                                                                      | fait    |
| publication du bundle sur packagist                                                                             | à faire |
| création d'une recipe symfony/flex pour la config automatique à l'installation du bundle dans un projet symfony | à faire |
