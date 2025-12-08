<?php

namespace App\Form;

use App\Entity\Voiture;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class VoitureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la voiture',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le nom est obligatoire']),
                    new Assert\Length(['max' => 255])
                ]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La description est obligatoire'])
                ]
            ])
            ->add('prixMensuel', NumberType::class, [
                'label' => 'Prix mensuel',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le prix mensuel est obligatoire']),
                    new Assert\Positive(['message' => 'Le prix doit être positif'])
                ]
            ])
            ->add('prixQuotidient', NumberType::class, [
                'label' => 'Prix journalier',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le prix journalier est obligatoire']),
                    new Assert\Positive(['message' => 'Le prix doit être positif'])
                ]
            ])
            ->add('places', ChoiceType::class, [
                'label' => 'Nombre de places',
                'choices' => [
                    '1' => 1,
                    '2' => 2,
                    '3' => 3,
                    '4' => 4,
                    '5' => 5,
                    '6' => 6,
                    '7' => 7,
                    '8' => 8,
                    '9' => 9,
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le nombre de places est obligatoire'])
                ]
            ])
            ->add('manuelle', ChoiceType::class, [
                'label' => 'Boîte de vitesse',
                'choices' => [
                    'Manuelle' => true,
                    'Automatique' => false,
                ],
                'constraints' => [
                    new Assert\NotNull(['message' => 'Le type de boîte est obligatoire'])
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}
