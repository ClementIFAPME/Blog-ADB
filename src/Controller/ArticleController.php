<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use App\Form\CommentaireType;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

// Contrôleur gérant les articles du blog
class ArticleController extends AbstractController
{
    // Affiche un article selon son slug et gère l'ajout de commentaires
    #[Route("/article/{slug}", name :"article_show")]
    public function show(Article $article, Request $request, EntityManagerInterface $em): Response
    {
        // Création du formulaire de commentaire
        $commentForm = $this->createForm(CommentaireType::class);
        $commentForm->handleRequest($request);

        // Si le formulaire est soumis et valide, on enregistre le commentaire
        if ($commentForm->isSubmitted() && $commentForm->isValid()) {
            $comment = $commentForm->getData();
            $comment->setArticle($article);
            $comment->setAuteur($this->getUser());
            $comment->setDatePublication(new \DateTime());

            $em->persist($comment);
            $em->flush();

            // Redirection pour éviter la double soumission
            return $this->redirectToRoute('article_show', ['slug' => $article->getSlug()]);
        }

        // Affichage de l'article et du formulaire de commentaire
        return $this->render('article/show.html.twig', [
            'article' => $article,
            'commentForm' => $commentForm->createView(),
        ]);
    }

    #[Route("/auteur/article/nouveau", name : "article_new")]
    
    // Création d'un nouvel article par un auteur
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        // Vérifie que l'utilisateur a le rôle auteur
        $this->denyAccessUnlessGranted('ROLE_AUTHOR');

        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        // Si le formulaire est soumis et valide, on enregistre l'article
        if ($form->isSubmitted() && $form->isValid()) {
            $article->setAuteur($this->getUser());
            $article->setDatePublication(new \DateTime());

            // Génération d'un slug basique à partir du titre
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $article->getTitre())));
            $article->setSlug($slug);

            $em->persist($article);
            $em->flush();

            // Redirection vers la liste des articles de l'auteur
            return $this->redirectToRoute('author_articles');
        }

        // Affichage du formulaire de création
        return $this->render('article/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    
    #[Route("/auteur/article/modifier/{id}", name : "article_edit")]
    
    // Modification d'un article existant par son auteur
    public function edit(Article $article, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_AUTHOR');

        // Vérifie que l'utilisateur est bien l'auteur de l'article
        if ($article->getAuteur() !== $this->getUser()) {
            throw $this->createAccessDeniedException("Vous ne pouvez pas modifier cet article.");
        }

        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        // Si le formulaire est soumis et valide, on sauvegarde les modifications
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('author_articles');
        }

        // Affichage du formulaire de modification
        return $this->render('article/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route("/auteur/article/supprimer/{id}", name : "article_delete")]
    
    // Suppression d'un article par son auteur ou un administrateur
    public function delete(Article $article, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_AUTHOR');

        // Vérifie que l'utilisateur est l'auteur ou un administrateur
        if ($article->getAuteur() !== $this->getUser() && !in_array('ROLE_ADMIN', $this->getUser()->getRoles())) {
            throw $this->createAccessDeniedException("Vous ne pouvez pas supprimer cet article.");
        }

        $em->remove($article);
        $em->flush();

        // Redirection vers la liste des articles de l'auteur
        return $this->redirectToRoute('author_articles');
    }

    #[Route("/recherche", name : "article_search")]
    
    // Recherche d'articles par mot-clé dans le titre ou le contenu
    public function search(Request $request, ArticleRepository $repo): Response
    {
        $query = $request->query->get('q');
        $articles = [];

        // Si une requête est présente, on effectue la recherche
        if ($query) {
            $articles = $repo->createQueryBuilder('a')
                ->where('a.titre LIKE :q OR a.contenu LIKE :q')
                ->setParameter('q', '%'.$query.'%')
                ->orderBy('a.datePublication', 'DESC')
                ->getQuery()
                ->getResult();
        }

        // Affichage des résultats de recherche
        return $this->render('search.html.twig', [
            'articles' => $articles,
            'query' => $query,
        ]);
    }
}
