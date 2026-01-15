<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TacheController extends AbstractController
{
    #[Route('/taches', name: 'app_tache')]
    public function index(): Response
    {
        return $this->render('tache/index.html.twig');
    }
}
