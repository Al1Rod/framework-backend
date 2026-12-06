<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CompteType extends AbstractType
{
    // Compte formulaire : nom, prenom, email (champ vide = chaine vide)
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['label' => 'form.compte.nom', 'empty_data' => ''])
            ->add('prenom', TextType::class, ['label' => 'form.compte.prenom', 'empty_data' => ''])
            ->add('email', EmailType::class, ['label' => 'form.compte.email', 'empty_data' => ''])
            ->add('enregistrer', SubmitType::class, ['label' => 'form.compte.enregistrer'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
