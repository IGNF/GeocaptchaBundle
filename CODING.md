# Mémo de code

Ce document résume les conventions à respecter dans GeocaptchaBundle.

## Périmètre

- Bundle Symfony (PHP) permettant d'intégrer GéoCaptcha dans un formulaire Symfony
- Espace de noms : `Ignf\GeocaptchaBundle`, chargé en PSR-4 depuis [src/](src/)
- Point d'entrée : [src/GeocaptchaBundle.php](src/GeocaptchaBundle.php)
- Configuration du bundle : [src/DependencyInjection/](src/DependencyInjection/) et [src/Resources/config/services.yaml](src/Resources/config/services.yaml)
- Type de formulaire et contrainte : [src/Type/](src/Type/) et [src/Constraints/](src/Constraints/)
- Appels à l'API GéoCaptcha : [src/Services/GeocaptchaApiService.php](src/Services/GeocaptchaApiService.php)
- Thème de formulaire Twig : [src/Resources/views/fields.html.twig](src/Resources/views/fields.html.twig)
- Projet d'exemple : [example/](example/)

## Règles de code

- PHP : le bundle déclare `^7.4||^8.1||^8.2`, mais le code utilise déjà la syntaxe PHP 8.0 (promotion de propriétés du constructeur, `::class` sur un objet) ; ne pas introduire de syntaxe plus récente que PHP 8.1 tant que la compatibilité n'est pas revue
- Symfony : rester compatible avec les versions `^5.4 || ^6.4 || ^7.0` déclarées dans [composer.json](composer.json)
- Style PHP : règle `@Symfony` de PHP CS Fixer ([.php-cs-fixer.dist.php](.php-cs-fixer.dist.php)), appliquée sur `src/` (comparaisons Yoda, appel des fonctions natives préfixé par `\`, virgule finale dans les listes multilignes)
- Indentation à 4 espaces pour PHP, Twig, YAML, JSON et Markdown ; largeur de ligne maximale de 160 caractères pour Prettier ([.prettierrc](.prettierrc))
- Typer systématiquement les paramètres, les retours et les propriétés ; documenter les tableaux avec leur type (`array<mixed>`)
- Une classe par fichier, dont le nom correspond au fichier
- Les paramètres du bundle (`appId`, `apiKey`, `apiBaseUrl`) passent par la configuration `geocaptcha:` ; ne pas lire de variable d'environnement directement dans le code du bundle
- Ne jamais écrire le jeton du challenge ni la clé d'API dans les journaux, les messages d'exception ou le HTML rendu
- Les messages d'erreur destinés à l'utilisateur sont des clés de traduction (par exemple `geocaptcha.captcha_invalid`), pas du texte en dur
- Conserver le style local des fichiers historiques
- Garder les PHPDoc utiles (comportement, exceptions, types de tableaux) et supprimer les commentaires qui répètent le code

## Vérifications

Installer d'abord les dépendances avec `composer install`, puis :

- `composer fix-style` : applique PHP CS Fixer sur `src/` et Twig CS Fixer sur les vues
- `composer check-rules` : PHPMD ([phpmd.xml](phpmd.xml)), PHPStan niveau 6 ([phpstan.neon](phpstan.neon)) et lint Twig
- `composer check-todolist` : liste les `TODO` restants dans `src/`

Aucune suite de tests automatisés n'existe à ce jour : valider le comportement avec le projet [example/](example/) face à une instance de l'API GéoCaptcha.

## Références

- Guide de contribution : [CONTRIBUTING.md](CONTRIBUTING.md)
- Dépendances : [DEPENDENCIES.md](DEPENDENCIES.md)
- Conventions de commit, d'issues et de tests du projet GéoCaptcha : [dépôt GeoCaptchaAPI](https://github.com/IGNF/GeoCaptchaAPI/tree/main/doc/conventions)
