# GeocaptchaBundle

Bundle permettant d'intégrer Geocaptcha dans un projet Symfony.

## Installation

```sh
composer require ...............
```

## Configuration

-   config/bundles.php

```php
return [
    Ignf\GeocaptchaBundle\GeocaptchaBundle::class => ['all' => true],
];
```

-   config/packages/geocaptcha.yaml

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
GEOCAPTCHA_API_BASE_URL=changeme
```

## Fonctionnalités

| description                                                                                                     | statut      |
| --------------------------------------------------------------------------------------------------------------- | ----------- |
| un FormType qui intégre le Geocaptcha dans un formulaire symfony                                                | en cours ⌛ |
| config d'injection de dépendance du bundle                                                                      | en cours ⌛ |
| création d'une recipe symfony/flex pour la config automatique à l'installation du bundle dans un projet symfony | à faire     |
| publication du bundle sur packagist                                                                             | à faire     |
