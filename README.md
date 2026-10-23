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

## Journalisation

Le service `GeocaptchaApiService` écrit dans le canal Monolog `geocaptcha` :

-   un message `info` à chaque validation, avec le code HTTP de l'API et la valeur de `result` ;
-   un message `error` quand l'API est injoignable ou renvoie une réponse non JSON, avant de relancer l'exception.

Ni le jeton du challenge ni la clé d'API n'apparaissent dans les journaux.

## Fonctionnalités

| description                                                                                                     | statut  |
| --------------------------------------------------------------------------------------------------------------- | ------- |
| un FormType qui intégre le Geocaptcha dans un formulaire symfony                                                | fait    |
| config d'injection de dépendance du bundle                                                                      | fait    |
| publication du bundle sur packagist                                                                             | à faire |
| création d'une recipe symfony/flex pour la config automatique à l'installation du bundle dans un projet symfony | à faire |
