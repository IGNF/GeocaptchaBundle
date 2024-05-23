# GeocaptchaBundle

Bundle permettant d'intégrer Geocaptcha dans un projet Symfony.

## Installation

```sh
composer require ...............
```

## Configuration

```yaml
// config/packages/geocaptcha.yaml

geocaptcha:
    appId: "%env(resolve:GEOCAPTCHA_APP_ID)%"
    apiKey: "%env(resolve:GEOCAPTCHA_API_KEY)%"
```
