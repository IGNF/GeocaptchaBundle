<?php

namespace Ignf\GeocaptchaBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    /**
     * //
     * {@inheritDoc}
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('geocaptcha');

        /* @phpstan-ignore method.notFound */
        $treeBuilder->getRootNode()
            ->children()
            ->scalarNode('appId')->isRequired()->cannotBeEmpty()->end()
            ->scalarNode('apiKey')->isRequired()->cannotBeEmpty()->end()
            ->scalarNode('apiBaseUrl')->isRequired()->cannotBeEmpty()->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
