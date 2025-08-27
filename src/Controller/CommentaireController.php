<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Commentaire;
use App\Form\CommentaireType;
use Doctrine\ORM\EntityManagerInterface;

// Contrôleur pour la gestion des commentaires
class CommentaireController extends AbstractController
{
    // Route pour répondre à un commentaire existant
    #[Route("/commentaire/repondre/{id}", name : "commentaire_repondre")]
    public function repondre(Commentaire $parentComment, Request $request, EntityManagerInterface $em): Response
    {
        // Vérifie que l'utilisateur est bien connecté
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        // Création du formulaire de commentaire
        $commentForm = $this->createForm(CommentaireType::class);
        $commentForm->handleRequest($request);

        // Si le formulaire est soumis et valide
        if ($commentForm->isSubmitted() && $commentForm->isValid()) {
            $comment = $commentForm->getData();
            // Définit le commentaire parent
            $comment->setParent($parentComment);
            // Associe le commentaire à l'article du commentaire parent
            $comment->setArticle($parentComment->getArticle());
            // Définit l'auteur comme l'utilisateur connecté
            $comment->setAuteur($this->getUser());
            // Définit la date de publication à maintenant
            $comment->setDatePublication(new \DateTime());

            // Enregistre le commentaire en base de données
            $em->persist($comment);
            $em->flush();

            // Redirige vers l'article concerné
            return $this->redirectToRoute('article_show', ['slug' => $parentComment->getArticle()->getSlug()]);
        }

        // Affiche le formulaire de réponse
        return $this->render('comment/repondre.html.twig', [
            'commentForm' => $commentForm->createView(),
            'parentComment' => $parentComment,
        ]);
    }

    #[Route("/commentaire/supprimer/{id}", name : "commentaire_supprimer")]
    
    // Route pour supprimer un commentaire
    public function supprimer(Commentaire $comment, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        // Seul l'auteur du commentaire ou un administrateur peut le supprimer
        if ($comment->getAuteur() !== $user && !in_array('ROLE_ADMIN', $user->getRoles())) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer ce commentaire.');
        }

        // Supprime le commentaire de la base de données
        $em->remove($comment);
        $em->flush();

        // Redirige vers l'article concerné
        return $this->redirectToRoute('article_show', ['slug' => $comment->getArticle()->getSlug()]);
    }
}
