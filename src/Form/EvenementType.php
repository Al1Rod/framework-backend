<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class EvenementType extends AbstractType
{
    // Formulaire evenement : dateCreation absente, remplie automatiquement par PrePersist
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, ['label' => 'form.evenement.titre', 'empty_data' => ''])
            ->add('description', TextareaType::class, ['label' => 'form.evenement.description', 'empty_data' => ''])
            ->add('dateEvenement', DateTimeType::class, [
                'label' => 'form.evenement.date',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('lieu', TextType::class, ['label' => 'form.evenement.lieu', 'empty_data' => ''])
            ->add('nbPlaces', IntegerType::class, ['label' => 'form.evenement.nb_places'])
            // Prix decimal : garde en chaine comme dans l'entite
            ->add('prix', NumberType::class, [
                'label' => 'form.evenement.prix',
                'input' => 'string',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => 0],
            ])
            ->add('categorie', EntityType::class, [
                'label' => 'form.evenement.categorie',
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'placeholder' => 'form.evenement.choisir_categorie',
            ])
            // Affiche : non mappee (l'entite stocke seulement le nom du fichier), image de 2 Mo max
            ->add('affiche', FileType::class, [
                'label' => 'form.evenement.affiche',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Assert\File(
                        maxSize: '2M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'form.evenement.affiche_invalide',
                    ),
                ],
            ])
            ->add('enregistrer', SubmitType::class, ['label' => 'form.evenement.enregistrer'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evenement::class,
        ]);
    }
}
