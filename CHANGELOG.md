# Change Log

Tous les changements notables seront documentés dans ce fichier.

Le format est basé sur [Keep a Changelog](http://keepachangelog.com/)
et le versionnement se base sur [Semantic Versioning](http://semver.org/).

> Le bundle n'a pas encore fait l'objet d'une version publiée : aucun tag git n'existe et le paquet s'installe via `dev-main`
> (voir le [README](README.md#installation)). L'historique est donc regroupé par période, jusqu'à la première version taguée.

## [Unreleased]

### Added

- journalisation des appels de validation à l'API GéoCaptcha : `GeocaptchaApiService` accepte un `Psr\Log\LoggerInterface` optionnel (`NullLogger` à défaut) et est rattaché au canal Monolog `geocaptcha`. Un message `info` est écrit à chaque validation (code HTTP de l'API et valeur de `result`), un message `error` quand l'API est injoignable ou renvoie une réponse non JSON
- `psr/log` devient une dépendance directe du bundle
- documentation open source du dépôt : `CHANGELOG.md`, `CODING.md`, `CONTRIBUTING.md`, `CONTRIBUTORS.md`, `DEPENDENCIES.md`, `LICENSE.md`, et enrichissement du `README.md`

### Security

- le jeton du challenge (`geocaptchaToken`, issu du formulaire) est encodé par `rawurlencode` avant d'être placé dans le chemin de l'URL de validation : il ne peut plus en modifier la structure
- un jeton vide, de plus de 4096 caractères, ou réduit à `.` ou `..` n'est pas transmis à l'API et donne un résultat négatif
- le jeton est masqué (`[challengeId]`) dans les messages d'erreur journalisés, et ni le jeton ni la clé d'API n'apparaissent dans les journaux

## Développement initial - du 2024-05-23 au 2024-07-10

### Added

- création du bundle : `GeocaptchaBundle`, `GeocaptchaExtension` et `Configuration` (paramètres `appId`, `apiKey` et `apiBaseUrl`), enregistrement du thème de formulaire Twig par `GeocaptchaCompilerPass`
- `GeocaptchaSubmitType` : type de formulaire qui remplace le bouton de soumission et intègre le GéoCaptcha dans un formulaire Symfony
- validation du jeton par l'API GéoCaptcha : contrainte `Geocaptcha`, `GeocaptchaValidator` et `GeocaptchaApiService` (appel `GET challenge/{challengeId}/validation` avec les en-têtes `x-app-id` et `x-api-key`)
- variable `apiBaseUrl` pour configurer l'URL de base de l'API GéoCaptcha
- projet d'exemple [example/](example/) : formulaire de connexion protégé par le GéoCaptcha
- outillage de qualité : PHP CS Fixer (`@Symfony`), PHPStan (niveau 6), PHPMD, Twig CS Fixer, Prettier et Renovate

### Changed

- compatibilité élargie à PHP 8.1 et à Symfony 5.4 (en plus de 6.4 et 7.x)
- suppression de code déprécié
- mise à jour du README et du projet d'exemple

### Fixed

- le répertoire du code du bundle est conforme au chemin PSR-4 déclaré dans `composer.json`
- rétro-compatibilité avec les anciennes versions de `symfony/http-client`
