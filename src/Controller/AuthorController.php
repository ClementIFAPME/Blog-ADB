<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\ArticleRepository;

// Contrôleur pour gérer les actions liées à l'auteur
class AuthorController extends AbstractController
{
    // Définition de la route pour afficher les articles de l'auteur connecté
    #[Route("/auteur/articles", name : "author_articles")]
    public function listArticles(ArticleRepository $repo): Response
    {
        // Récupère les articles dont l'auteur est l'utilisateur actuellement connecté
        $articles = $repo->findBy(['auteur' => $this->getUser()]);

        // Affiche la liste des articles dans le template 'article/list.html.twig'
        return $this->render('article/list.html.twig', [
            'articles' => $articles
        ]);
    }
}
