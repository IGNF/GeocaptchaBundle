<?php

namespace Ignf\GeocaptchaBundle\Type;

use Ignf\GeocaptchaBundle\Constraints\Geocaptcha;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GeocaptchaSubmitType extends AbstractType
{
    public function __construct(
        private string $appId,
        private string $apiKey,
        private string $apiBaseUrl,
    ) {
    }

    /**
     * //
     * {@inheritDoc}
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'mapped' => false,
            'constraints' => new Geocaptcha(),
        ]);
    }

    /**
     * //
     * {@inheritDoc}
     */
    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['label'] = false;
        $view->vars['appId'] = $this->appId;
        $view->vars['apiKey'] = $this->apiKey;
        $view->vars['apiBaseUrl'] = $this->apiBaseUrl;
        $view->vars['button'] = $options['label'];
    }

    /**
     * //
     * {@inheritDoc}
     */
    public function getBlockPrefix(): string
    {
        return 'geocaptcha_submit';
    }

    /**
     * //
     * {@inheritDoc}
     */
    public function getParent(): string
    {
        return TextType::class;
    }
}
