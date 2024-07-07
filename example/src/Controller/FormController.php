<?php

namespace App\Controller;

use Ignf\GeocaptchaBundle\Type\GeocaptchaSubmitType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('', name: 'example_')]
class FormController extends AbstractController
{
    #[Route('', name: 'form')]
    public function action(): Response
    {
        $form = $this->createFormBuilder(null)
            ->add('username', TextType::class, [
                'label' => 'Pseudo',
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Mot de passe',
            ])
            ->add('submit', GeocaptchaSubmitType::class, [
                'label' => 'Se connecter',
            ])
        ;

        return $this->render('form.html.twig', [
            'form' => $form->getForm(),
        ]);
    }
}
