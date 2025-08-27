<?php

namespace App\Form;

use App\Entity\Article;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

// Définition du formulaire pour l'entité Article
class ArticleType extends AbstractType
{
    // Construction du formulaire
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            // Champ texte pour le titre de l'article
            ->add('titre', TextType::class, ['label' => 'Titre'])
            // Champ textarea pour le contenu de l'article
            ->add('contenu', TextareaType::class, ['label' => 'Contenu']);
    }

    // Configuration des options du formulaire
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            // Spécifie que ce formulaire manipule des objets de la classe Article
            'data_class' => Article::class,
        ]);
    }
}
