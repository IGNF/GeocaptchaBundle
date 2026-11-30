# Dépendances

GeocaptchaBundle s'appuie sur plusieurs bibliothèques externes. Les contraintes de version sont définies dans [composer.json](composer.json) et les versions de développement sont verrouillées dans [composer.lock](composer.lock).

## Service externe

- **API GéoCaptcha** ([GeoCaptchaAPI](https://github.com/IGNF/GeoCaptchaAPI)) : le bundle appelle `GET /challenge/{challengeId}/validation` pour valider chaque jeton et charge `lib.js` depuis la même URL de base dans le navigateur. Un couple `appId` / clé d'API valide est nécessaire.

## Environnement d'exécution

- PHP : `^7.4||^8.1||^8.2` (déclaré). Le code utilise la syntaxe PHP 8.0, ce qui rend PHP 7.4 inutilisable en pratique
- Symfony : `^5.4 || ^6.4 || ^7.0` pour tous les composants ci-dessous. Le projet d'exemple utilise Symfony `7.1.*` et exige PHP `>=8.2`

## Dépendances d'exécution

- `psr/log` (`^1.1 || ^2.0 || ^3.0`) : interface de journalisation PSR-3 (canal Monolog `geocaptcha`)
- `symfony/config` : définition et validation de la configuration `geocaptcha:` (`appId`, `apiKey`, `apiBaseUrl`)
- `symfony/dependency-injection` : chargement des services du bundle et enregistrement du thème de formulaire Twig
- `symfony/form` : type de formulaire `GeocaptchaSubmitType`
- `symfony/http-client` : appels HTTP vers l'API GéoCaptcha
- `symfony/http-kernel` : classe de base `Bundle`
- `symfony/validator` : contrainte `Geocaptcha` et son validateur

## Dépendances de développement

- `friendsofphp/php-cs-fixer` (`^3.57`) : formatage du code PHP selon la règle `@Symfony`
- `phpmd/phpmd` (`^2.15`) : détection de code complexe ou inutilisé
- `phpstan/phpstan` (`^1.11`) : analyse statique (niveau 6)
- `vincentlanglet/twig-cs-fixer` (`^2.10`) : lint et formatage des vues Twig

Prettier (configuré dans [.prettierrc](.prettierrc)) est utilisé depuis l'éditeur pour les fichiers JSON, YAML et Markdown ; il n'est pas déclaré dans `composer.json`.

## Dépendances nécessaires mais non déclarées

Le bundle suppose que le projet Symfony hôte fournit déjà :

- `symfony/framework-bundle` et `symfony/twig-bundle` : le thème de formulaire `@Geocaptcha/fields.html.twig` est enregistré dans le paramètre `twig.form.resources`
- `symfony/http-foundation` : `RequestStack` est utilisé par le validateur (installé indirectement par `symfony/http-kernel`)
- `symfony/monolog-bundle` (facultatif) : sans logger, le bundle journalise dans un `NullLogger`

## Projet d'exemple

Le projet [example/](example/) possède son propre [composer.json](example/composer.json) : Symfony `7.1.*`, `twig/twig`, `twig/extra-bundle`, `symfony/apache-pack`, ainsi que le bundle lui-même installé depuis le dépôt GitHub (`dev-main`). Le thème CSS Pico est chargé depuis un CDN.

## Remarques

- `composer.lock` fixe les versions utilisées pour le développement du bundle ; un projet qui installe le bundle résout ses propres versions à partir des contraintes de `composer.json`.
- Les mises à jour de dépendances sont proposées par [Renovate](renovate.json) ; les mises à jour majeures nécessitent une validation depuis le tableau de bord des dépendances.
- Lors d'une mise à jour de dépendance, vérifiez l'impact sur `composer fix-style`, `composer check-rules` et sur le fonctionnement du projet d'exemple.
- Toute nouvelle dépendance d'exécution doit rester compatible avec l'ensemble des versions de PHP et de Symfony supportées.
