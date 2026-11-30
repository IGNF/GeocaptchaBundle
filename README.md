![Beta](https://img.shields.io/badge/status-BETA-yellow)

# GeocaptchaBundle

## Description

**GeocaptchaBundle** est un bundle Symfony qui permet d'intégrer [**GéoCaptcha**](https://github.com/IGNF/GeoCaptchaAPI) dans un formulaire Symfony. GéoCaptcha est un système de CAPTCHA qui propose des défis de Turing basés sur les données IGN, sans technologie de traçage ni cookie intrusif.

Le bundle fournit :

- un type de formulaire, `GeocaptchaSubmitType`, qui remplace le bouton de soumission et déclenche le défi GéoCaptcha au clic
- une contrainte de validation qui interroge l'API GéoCaptcha côté serveur avant d'accepter le formulaire
- la configuration, le thème Twig et la journalisation nécessaires

👉 Voici un [exemple](./example/) d'utilisation du bundle. 👈

Pour essayer le CAPTCHA lui-même, consultez la [démo](https://geocaptcha.ign.fr/api/v1/).

## 🚀 Statut du projet : BETA

Ce bundle accompagne l'API GéoCaptcha, actuellement en phase **BETA**. Aucune version n'est encore taguée et le bundle s'installe depuis la branche `main`. Il peut contenir des bugs et est susceptible de changer : n'hésitez pas à contribuer et à remonter les problèmes rencontrés !

## Table des matières

- [GeocaptchaBundle](#geocaptchabundle)
    - [Description](#description)
    - [🚀 Statut du projet : BETA](#-statut-du-projet--beta)
    - [Table des matières](#table-des-matières)
    - [Fonctionnement](#fonctionnement)
    - [Prérequis](#prérequis)
    - [Installation](#installation)
    - [Configuration](#configuration)
    - [Utilisation](#utilisation)
    - [Messages d'erreur](#messages-derreur)
    - [Comportement en cas de panne de l'API](#comportement-en-cas-de-panne-de-lapi)
    - [Journalisation](#journalisation)
    - [Sécurité](#sécurité)
    - [Fonctionnalités](#fonctionnalités)
    - [Technologies utilisées](#technologies-utilisées)
    - [Contribuer](#contribuer)
    - [Licence](#licence)
    - [Contact](#contact)

## Fonctionnement

1. Le thème Twig du bundle charge la bibliothèque `{apiBaseUrl}/lib.js` dans la page et ajoute l'attribut `data-geocaptcha` au bouton de soumission.
2. Au clic, la bibliothèque affiche le défi. Une fois celui-ci réussi, elle ajoute au formulaire le champ `geocaptchaToken` (le jeton du challenge) puis soumet le formulaire.
3. À la soumission, la contrainte `Geocaptcha` lit `geocaptchaToken` dans la requête et appelle l'API : `GET {apiBaseUrl}/challenge/{jeton}/validation`, avec les en-têtes `x-app-id` et `x-api-key`.
4. Le formulaire n'est valide que si l'API répond `"result": true`.

Le séquencement complet est décrit dans la [documentation de l'API](https://github.com/IGNF/GeoCaptchaAPI/blob/main/doc/geocaptcha-validation-sequence.md).

## Prérequis

- PHP `^7.4||^8.1||^8.2` d'après `composer.json` (le code utilise la syntaxe PHP 8.0 : privilégiez PHP 8.1 ou plus récent)
- Symfony `^5.4 || ^6.4 || ^7.0` avec `framework-bundle` et `twig-bundle`
- Composer
- Une instance de l'API GéoCaptcha accessible depuis le serveur **et** depuis le navigateur des utilisateurs
- Un identifiant applicatif (`appId`) et une clé d'API fournis par l'API GéoCaptcha

La liste détaillée des dépendances est dans [DEPENDENCIES.md](./DEPENDENCIES.md).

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
    ...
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

| paramètre    | description                                                                                                                                      |
| ------------ | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| `appId`      | identifiant de l'application, envoyé dans l'en-tête `x-app-id`                                                                                   |
| `apiKey`     | clé d'API, envoyée dans l'en-tête `x-api-key`                                                                                                    |
| `apiBaseUrl` | URL de base de l'API GéoCaptcha, sans slash final. Elle sert à la fois aux appels serveur et au chargement de `lib.js` dans le navigateur         |

Les trois paramètres sont obligatoires et ne peuvent pas être vides. Ne commitez jamais de valeurs de production : utilisez `.env.local`, les variables d'environnement du serveur ou les [secrets Symfony](https://symfony.com/doc/current/configuration/secrets.html).

## Utilisation

-   ajouter le `GeocaptchaSubmitType` à votre formulaire :

```php
use Ignf\GeocaptchaBundle\Type\GeocaptchaSubmitType;

#[Route('', name: 'example_')]
class FormController extends AbstractController
{
    #[Route('', name: 'login')]
    public function login(Request $request): Response
    {
        $form = $this->createFormBuilder(null)
            ->add('username', TextType::class, [
                'label' => 'Pseudo',
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Mot de passe',
            ])
            // et d'autres champs
            ->add('submit', GeocaptchaSubmitType::class, [
                'label' => 'Se connecter',
            ])
            ->getForm()
        ;

        $form->handleRequest($request);

        $session = $request->getSession();

        if ($form->isSubmitted() && $form->isValid()) {
            $session->set('logged_in', true);
        }

        return $this->render('form.html.twig', [
            'form' => $form,
            'logged_in' => $session->get('logged_in', false),
        ]);
    }


}
```

-   le rendu du formulaire dans le twig

```twig
{% extends 'base.html.twig' %}

{% block body %}
    <h1>Exemple d'utilisation du bundle GeoCaptcha</h1>

    {{ form(form) }}
{% endblock %}
```

L'option `label` du champ devient le texte du bouton. Le champ n'est pas mappé (`mapped: false`) et porte déjà la contrainte `Geocaptcha` : il n'y a rien d'autre à déclarer.
Pour l'intégration directe par HTTP sans Symfony, consultez le [guide de l'API CHALLENGE](https://github.com/IGNF/GeoCaptchaAPI/blob/main/doc/challenge-api.md).

## Messages d'erreur

Quand le défi n'est pas validé, la contrainte ajoute au champ une erreur dont le message est la clé de traduction `geocaptcha.captcha_invalid` (domaine `validators`). Le bundle ne fournit pas encore de traduction : sans la définir dans votre projet, la clé s'affiche telle quelle.

```yaml
# translations/validators.fr.yaml
geocaptcha:
    captcha_invalid: "La vérification GéoCaptcha a échoué. Veuillez réessayer."
```

## Comportement en cas de panne de l'API

| situation                                                                                | résultat                                                          |
| ---------------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| champ `geocaptchaToken` absent ou vide                                                   | formulaire invalide                                               |
| jeton de plus de 4096 caractères, ou réduit à `.` ou `..`                                | formulaire invalide, **sans appel à l'API**                       |
| l'API répond que le défi n'est pas résolu, ou répond par une erreur HTTP avec un corps JSON | formulaire invalide                                            |
| API injoignable, ou réponse non JSON                                                     | l'exception du client HTTP est journalisée puis **relancée**      |

Le bundle ne gère donc pas de mode dégradé : si l'API GéoCaptcha est indisponible, l'exception remonte à votre application (erreur 500 par défaut). C'est à vous de décider de la tolérance, par exemple en interceptant `Symfony\Contracts\HttpClient\Exception\ExceptionInterface` autour de `$form->handleRequest($request)` : la validation s'exécute à la soumission du formulaire, pas dans `isValid()`. Dans le `catch`, refusez ou acceptez explicitement la soumission, sans vous fier ensuite à `isValid()` : la validation ayant été interrompue, le formulaire ne porte aucune erreur.

## Journalisation

Le service `GeocaptchaApiService` écrit dans le canal Monolog `geocaptcha` :

-   un message `info` à chaque validation, avec le code HTTP de l'API et la valeur de `result` ;
-   un message `warning` quand un jeton ne peut pas être envoyé à l'API (vide, trop long, `.` ou `..`) ;
-   un message `error` quand l'API est injoignable ou renvoie une réponse non JSON, avant de relancer l'exception.

Ni le jeton du challenge ni la clé d'API n'apparaissent dans les journaux.

## Sécurité

- La clé d'API est une donnée **serveur** : ne l'exposez jamais dans le navigateur. Le type de formulaire la met à disposition du thème Twig (variable `apiKey`) mais le thème fourni ne l'affiche pas ; ne l'affichez pas non plus si vous surchargez le thème.
- Le jeton du challenge vient du navigateur : il est encodé avant d'être inséré dans l'URL de validation et ne peut pas en modifier la structure.
- Le bundle ne dépose aucun cookie et n'envoie à l'API que le jeton, l'`appId` et la clé d'API.
- Pour signaler une faille de sécurité, n'ouvrez pas d'issue publique : écrivez à `geocaptcha@ign.fr`.

## Fonctionnalités

| description                                                                                                     | statut  |
| --------------------------------------------------------------------------------------------------------------- | ------- |
| un FormType qui intégre le Geocaptcha dans un formulaire symfony                                                | fait    |
| config d'injection de dépendance du bundle                                                                      | fait    |
| validation côté serveur du jeton par l'API GéoCaptcha                                                           | fait    |
| journalisation des validations (canal Monolog `geocaptcha`)                                                     | fait    |
| encodage et bornage du jeton avant l'appel à l'API                                                              | fait    |
| traduction du message d'erreur par défaut                                                                       | à faire |
| tests automatisés                                                                                               | à faire |
| publication du bundle sur packagist                                                                             | à faire |
| création d'une recipe symfony/flex pour la config automatique à l'installation du bundle dans un projet symfony | à faire |

La feuille de route du projet GéoCaptcha est dans le [ROADMAP.md](https://github.com/IGNF/GeoCaptchaAPI/blob/main/ROADMAP.md) de l'API. Les historiques des changements sont dans le [CHANGELOG.md](./CHANGELOG.md).

## Technologies utilisées

- PHP et Symfony (Form, Validator, HttpClient, DependencyInjection, Config)
- Twig pour le thème de formulaire
- La bibliothèque JavaScript `lib.js` servie par l'API GéoCaptcha
- Outils de qualité : PHP CS Fixer, PHPStan, PHPMD, Twig CS Fixer, Prettier, Renovate

Les conventions de code sont résumées dans [CODING.md](./CODING.md).

## Contribuer

GéoCaptcha est un projet collaboratif. Si vous souhaitez suggérer des améliorations ou des modifications, nous vous invitons à consulter notre [guide de contribution](./CONTRIBUTING.md).

Vous pouvez également ouvrir une [issue](https://github.com/IGNF/GeocaptchaBundle/issues) sur le projet et y indiquer l'amélioration souhaitée ou reporter un bug. Merci de vérifier au préalable les issues existantes afin d'éviter un doublon. Les personnes ayant contribué au projet sont listées dans [CONTRIBUTORS.md](./CONTRIBUTORS.md).

## Licence

Ce projet est sous licence MIT. Cela signifie que vous êtes libre de l'utiliser, de le modifier et de le distribuer, à condition que vous incluiez une copie de la licence MIT avec toute copie ou distribution du logiciel.

Voici un résumé des termes de la licence :

- **Utilisation libre** : Vous pouvez utiliser ce projet à toutes fins, y compris commerciales.
- **Modification autorisée** : Vous pouvez modifier le projet comme bon vous semble.
- **Distribution** : Vous pouvez redistribuer ce projet, modifié ou non, à condition d'inclure une copie de la licence MIT.
- **Limite de responsabilité** : Le projet est fourni "tel quel", sans garantie d'aucune sorte. Les auteurs ne peuvent être tenus responsables de tout dommage ou problème lié à l'utilisation du projet.

Pour plus de détails, consultez le fichier [LICENSE.md](./LICENSE.md).

## Contact

Si vous avez des questions, des suggestions ou des problèmes avec le bundle, n'hésitez pas à nous contacter. Nous serons ravis de vous aider ou de discuter de vos idées.

- **GitHub Issues** : Pour signaler un bug ou demander une nouvelle fonctionnalité : [Issues](https://github.com/IGNF/GeocaptchaBundle/issues)
- **Courriel** : `geocaptcha@ign.fr`
- **Site Web** : Vous pouvez également visiter notre [site démo](https://geocaptcha.ign.fr/api/v1/) pour en savoir plus ou tester le projet en direct.
- **API GéoCaptcha** : [GeoCaptchaAPI](https://github.com/IGNF/GeoCaptchaAPI)
