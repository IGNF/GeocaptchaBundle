# Guide de contribution

Merci de votre intérêt pour le projet GéoCaptcha et son bundle Symfony. Les contributions sont les bienvenues, à condition de rester cohérentes avec l'architecture du bundle et ses conventions.

## Table des matières

- [Quel dépôt choisir ?](#quel-dépôt-choisir-)
- [Signaler un bug ou proposer une évolution](#signaler-un-bug-ou-proposer-une-évolution)
- [Améliorer la documentation](#améliorer-la-documentation)
- [Processus de développement](#processus-de-développement)
    - [Forker le dépôt](#forker-le-dépôt)
    - [Développer et vérifier](#développer-et-vérifier)
    - [Tester avec le projet d'exemple](#tester-avec-le-projet-dexemple)
    - [Proposer une pull request](#proposer-une-pull-request)
- [Style de code](#style-de-code)
- [Tests et vérifications](#tests-et-vérifications)
- [Communiquer avec nous](#communiquer-avec-nous)

## Quel dépôt choisir ?

- **Ce dépôt** ([GeocaptchaBundle](https://github.com/IGNF/GeocaptchaBundle)) : intégration dans Symfony, type de formulaire `GeocaptchaSubmitType`, contrainte de validation, configuration du bundle, journalisation, thème Twig, projet d'exemple
- **[GeoCaptchaAPI](https://github.com/IGNF/GeoCaptchaAPI)** : API GéoCaptcha, défis, bibliothèque JavaScript `lib.js`, interface cliente et documentation de l'API

Un défi qui ne s'affiche pas ou une réponse inattendue de l'API relève en général de GeoCaptchaAPI ; un formulaire Symfony qui ne se valide pas ou une erreur de configuration relève de ce dépôt.

## Signaler un bug ou proposer une évolution

Ouvrez une [issue](https://github.com/IGNF/GeocaptchaBundle/issues) après avoir vérifié qu'aucune issue similaire n'existe déjà. Indiquez :

- le contexte : versions de PHP et de Symfony, version ou branche du bundle, URL de l'API GéoCaptcha utilisée
- les étapes de reproduction
- le résultat attendu et le résultat observé (message d'erreur, extrait des journaux du canal `geocaptcha`)
- pour une évolution : le besoin, la solution envisagée et les bénéfices attendus

Ne publiez jamais de clé d'API, d'`appId` de production ni de jeton de challenge dans une issue.

Pour signaler une **faille de sécurité**, n'ouvrez pas d'issue publique : écrivez à `geocaptcha@ign.fr`.

## Améliorer la documentation

Si vous repérez une erreur, une imprécision ou une absence dans la documentation, vous pouvez ouvrir une issue ou proposer directement une pull request.

## Processus de développement

### Forker le dépôt

1. Forkez le dépôt puis clonez votre fork localement.
2. Créez une branche dédiée à votre travail :

```bash
git clone https://github.com/[votre-utilisateur]/GeocaptchaBundle.git
cd GeocaptchaBundle
git checkout -b feature/nom-de-la-fonctionnalite
```

### Développer et vérifier

Avant d'ouvrir une pull request, installez les dépendances puis lancez les vérifications :

```bash
composer install
composer fix-style
composer check-rules
composer check-todolist
```

- `composer fix-style` applique PHP CS Fixer (règle `@Symfony`) et Twig CS Fixer
- `composer check-rules` exécute PHPMD, PHPStan (niveau 6) et le lint Twig
- `composer check-todolist` liste les `TODO` restants dans `src/`

Si vous modifiez les dépendances, mettez à jour `composer.lock` et décrivez l'impact dans la PR. Gardez la compatibilité avec les versions de PHP et de Symfony déclarées dans [composer.json](composer.json).

### Tester avec le projet d'exemple

Aucune suite de tests automatisés n'existe à ce jour : le comportement se vérifie avec le projet [example/](example/), qui fournit un formulaire de connexion protégé par le GéoCaptcha.

1. Disposez d'une instance de l'API GéoCaptcha et d'un couple `appId` / clé d'API (voir la [documentation de déploiement de l'API](https://github.com/IGNF/GeoCaptchaAPI/blob/main/doc/deploy-docker.md)).
2. Renseignez `GEOCAPTCHA_APP_ID`, `GEOCAPTCHA_API_KEY` et `GEOCAPTCHA_API_BASE_URL` dans `example/.env.local`, qui n'est pas versionné.
3. Installez et lancez l'exemple :

```bash
cd example
composer install
php -S localhost:8000 -t public
```

Le projet d'exemple installe le bundle depuis le dépôt GitHub (`dev-main`) et non depuis votre copie locale. Pour tester vos modifications, remplacez temporairement dans `example/composer.json` le dépôt `vcs` par un dépôt de type `path` (`"url": ".."`), sans commiter ce changement.

Pensez à tester les cas suivants : jeton valide, jeton absent, jeton invalide, API injoignable.

Ajoutez des tests automatisés si votre contribution en introduit le cadre : cela sera accueilli avec plaisir.

### Proposer une pull request

1. Synchronisez votre branche avec `main` si nécessaire.
2. Poussez vos changements vers votre fork.

```bash
git push origin feature/nom-de-la-fonctionnalite
```

3. Ouvrez une pull request vers la branche `main` du dépôt principal.
4. Décrivez dans la PR :
    - les changements effectués
    - les raisons de ces changements
    - la manière de tester ces changements
    - les issues concernées, le cas échéant

Les messages de commit suivent la convention Angular `<type>(<scope>): <sujet>`, avec les types `build`, `chore`, `ci`, `feat`, `fix`, `refactor`, `style`, `docs`, `test` et `revert` (par exemple `fix: encode le jeton avant de le placer dans le chemin de l'URL`). Ajoutez une entrée dans la section `[Unreleased]` du [CHANGELOG.md](CHANGELOG.md) pour tout changement visible par les utilisateurs du bundle.

## Style de code

Le style de code à suivre est résumé dans [CODING.md](CODING.md).

## Tests et vérifications

Avant de soumettre une PR, vérifiez au minimum :

- que `composer fix-style` ne modifie plus aucun fichier
- que `composer check-rules` s'exécute sans nouvelle alerte
- que le scénario nominal et les cas d'échec fonctionnent avec le projet d'exemple
- que le [README.md](README.md) et le [CHANGELOG.md](CHANGELOG.md) sont à jour

## Communiquer avec nous

- Issues GitHub pour les discussions liées au bundle et aux bugs
- Courriel du projet : `geocaptcha@ign.fr`
