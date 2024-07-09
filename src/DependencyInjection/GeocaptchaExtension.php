<?php

namespace Ignf\GeocaptchaBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class GeocaptchaExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../Resources/config'));
        $loader->load('services.yaml');

        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);
        $container->setParameter('geocaptcha.appId', $config['appId']);
        $container->setParameter('geocaptcha.apiKey', $config['apiKey']);
        $container->setParameter('geocaptcha.apiBaseUrl', $config['apiBaseUrl']);
    }
}
