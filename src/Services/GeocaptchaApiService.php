<?php

namespace Ignf\GeocaptchaBundle\Services;

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class GeocaptchaApiService
{
    /**
     * Longueur maximale acceptée pour un identifiant de challenge.
     *
     * Borne volontairement large : la forme et la taille du jeton sont définies par
     * l'API Geocaptcha. Il s'agit seulement de ne pas envoyer un chemin démesuré.
     */
    public const CHALLENGE_ID_MAX_LENGTH = 4096;

    private HttpClientInterface $apiClient;
    private LoggerInterface $logger;

    private string $appId;
    private string $apiKey;

    public function __construct(
        HttpClientInterface $httpClient,
        ParameterBagInterface $parameters,
        ?LoggerInterface $logger = null,
    ) {
        $this->appId = $parameters->get('geocaptcha.appId');
        $this->apiKey = $parameters->get('geocaptcha.apiKey');
        $this->logger = $logger ?? new NullLogger();

        $this->apiClient = $httpClient->withOptions([
            'base_uri' => $parameters->get('geocaptcha.apiBaseUrl').'/',
            // 'proxy' => $parameters->get('http_proxy'),
            // 'verify_peer' => false,
            // 'verify_host' => false,
        ]);
    }

    /**
     * Demande à l'API si le challenge identifié par $challengeId a été résolu.
     *
     * L'identifiant vient du formulaire : il est encodé pour ne former qu'un seul
     * segment du chemin et ne jamais en changer la structure. Un identifiant qui ne
     * peut pas être envoyé (vide, trop long, ou réduit à un segment « . » ou « .. »)
     * n'est pas transmis à l'API et donne un résultat négatif.
     *
     * Les exceptions du client HTTP (transport, réponse non JSON) sont journalisées
     * puis relancées telles quelles : c'est à l'appelant de décider de la tolérance.
     *
     * @return array<mixed>
     */
    public function validation(string $challengeId): array
    {
        $segment = $this->toPathSegment($challengeId);
        if (null === $segment) {
            $this->logger->warning('Geocaptcha validation skipped: the challengeId cannot be sent as a URL path segment.', [
                'length' => \strlen($challengeId),
            ]);

            return ['result' => false];
        }

        try {
            $response = $this->request('GET', "challenge/{$segment}/validation");
            $statusCode = $response->getStatusCode();
            $result = $response->toArray(false);
        } catch (ExceptionInterface $e) {
            // Le message des exceptions du client HTTP contient l'URL appelée, donc
            // le jeton : il est masqué avant d'être journalisé, et l'objet exception
            // n'est pas transmis au contexte pour la même raison.
            $this->logger->error('Geocaptcha validation failed: {class}: {message}', [
                'class' => $e::class,
                'message' => str_replace($segment, '[challengeId]', $e->getMessage()),
            ]);

            throw $e;
        }

        $this->logger->info('Geocaptcha validation: HTTP {status}, result {result}', [
            'status' => $statusCode,
            'result' => var_export($result['result'] ?? null, true),
        ]);

        return $result;
    }

    /**
     * Encode un identifiant de challenge en un segment de chemin unique, ou null
     * s'il ne peut pas être envoyé.
     */
    private function toPathSegment(string $challengeId): ?string
    {
        if ('' === $challengeId || \strlen($challengeId) > self::CHALLENGE_ID_MAX_LENGTH) {
            return null;
        }

        $segment = rawurlencode($challengeId);

        // rawurlencode laisse le point intact : « . » et « .. » resteraient des
        // segments de point, que le client HTTP résout avant d'envoyer la requête.
        if (\in_array($segment, ['.', '..'], true)) {
            return null;
        }

        return $segment;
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
