<?php

namespace Ignf\GeocaptchaBundle\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GeocaptchaApiService
{
    private HttpClientInterface $apiClient;

    public function __construct(
        HttpClientInterface $httpClient,
        protected ParameterBagInterface $parameters,
    ) {
        dump($parameters->get('geocaptcha.apiBaseUrl'));
        $this->apiClient = $httpClient->withOptions([
            'base_uri' => $parameters->get('geocaptcha.apiBaseUrl'),
            // 'proxy' => $parameters->get('http_proxy'),
            // 'verify_peer' => false,
            // 'verify_host' => false,
        ]);
    }
}
