<?php

namespace App\Form;

use App\Entity\Commentaire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

// Cette classe définit le formulaire pour l'entité Commentaire
class CommentaireType extends AbstractType
{
    // Méthode pour construire le formulaire
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        // Ajoute un champ 'contenu' de type Textarea au formulaire
        $builder->add('contenu', TextareaType::class, [
            'label' => 'Votre commentaire', // Libellé affiché pour le champ
            'attr' => ['rows' => 4],        // Attribut HTML pour définir le nombre de lignes
        ]);
    }

    // Méthode pour configurer les options du formulaire
    public function configureOptions(OptionsResolver $resolver)
    {
        // Définit la classe de données associée au formulaire
        $resolver->setDefaults([
            'data_class' => Commentaire::class,
        ]);
    }
}
