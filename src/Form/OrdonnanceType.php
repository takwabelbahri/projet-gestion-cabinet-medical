<?php

namespace App\Form;

use App\Entity\Consultation;
use App\Entity\Medicament;
use App\Entity\Ordonnance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OrdonnanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Date'
            ])
            ->add('contenu', TextareaType::class, [
                'label' => 'Contenu de l\'ordonnance',
                'attr' => ['placeholder' => 'Écrire ici le contenu de l\'ordonnance...', 'rows' => 5]
            ])
            ->add('consultation', EntityType::class, [
                'class' => Consultation::class,
                'choice_label' => function ($consultation) {
                    return 'Consultation n°' . $consultation->getId() . ' - ' .
                           $consultation->getRendezVous()->getPatient()->getNom();
                },
                'label' => 'Consultation'
            ])
            ->add('medicaments', EntityType::class, [
                'class' => Medicament::class,
                'choice_label' => 'nom',
                'multiple' => true,
                'expanded' => true, // checkbox pour sélectionner plusieurs médicaments
                'label' => 'Médicaments'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Ordonnance::class,
        ]);
    }
}
