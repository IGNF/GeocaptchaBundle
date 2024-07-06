<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('', name: 'example_')]
class FormController extends AbstractController
{
    #[Route('', name: 'form')]
    public function action(): Response
    {
        return $this->render('form.html.twig');
    }
}
