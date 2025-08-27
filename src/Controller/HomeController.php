<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\ArticleRepository;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    
    public function index(ArticleRepository $repo): Response
    {
        // Récupère les 5 derniers articles publiés, triés par date de publication décroissante
        $articles = $repo->findBy([], ['datePublication' => 'DESC'], 5);

        return $this->render('home.html.twig', [
            'articles' => $articles
        ]);
    }
}
