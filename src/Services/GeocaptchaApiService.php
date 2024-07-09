<?php

namespace Ignf\GeocaptchaBundle\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class GeocaptchaApiService
{
    private HttpClientInterface $apiClient;

    private string $appId;
    private string $apiKey;

    public function __construct(
        HttpClientInterface $httpClient,
        ParameterBagInterface $parameters,
    ) {
        
        $this->appId = $parameters->get('geocaptcha.appId');
        $this->apiKey = $parameters->get('geocaptcha.apiKey');

        $this->apiClient = $httpClient->withOptions([
            'base_uri' => $parameters->get('geocaptcha.apiBaseUrl').'/',
            // 'proxy' => $parameters->get('http_proxy'),
            // 'verify_peer' => false,
            // 'verify_host' => false,
        ]);
    }

    /**
     * @return array<mixed>
     */
    public function validation(string $challengeId): array
    {
        $response = $this->request('GET', "challenge/{$challengeId}/validation");

        return $response->toArray(false);
    }

    /**
     * @param array<mixed> $headers
     *
     * @return array<mixed>
     */
    private function prepareOptions(array $headers = []): array
    {
        $options = [];

        $headers['x-api-key'] = $this->apiKey;
        $headers['x-app-id'] = $this->appId;

        $options['headers'] = $headers;

        return $options;
    }

    /**
     * @param array<mixed> $headers
     */
    private function request(string $method, string $url, array $headers = []): ResponseInterface
    {
        $options = $this->prepareOptions($headers);

        return $this->apiClient->request($method, $url, $options);
    }
}
