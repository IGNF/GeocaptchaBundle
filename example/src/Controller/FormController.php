<?php

namespace App\Controller;

use Ignf\GeocaptchaBundle\Type\GeocaptchaSubmitType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('', name: 'example_')]
class FormController extends AbstractController
{
    #[Route('', name: 'login')]
    public function login(Request $request): Response
    {
        $form = $this->createFormBuilder(null)
            ->add('username', TextType::class, [
                'label' => 'Pseudo',
                'data' => 'Batman94',
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Mot de passe',
                'attr' => [
                    'placeholder' => 'Êtes-vous Batman ?',
                ],
            ])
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

    #[Route('/logout', name: 'logout')]
    public function logout(Request $request): Response
    {
        $session = $request->getSession();
        $session->remove('logged_in');

        return $this->redirectToRoute('example_login');
    }
}
