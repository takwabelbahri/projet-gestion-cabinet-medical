<?php

namespace App\Form;

use App\Entity\Consultation;
use App\Entity\RendezVous;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class ConsultationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('diagnostic', TextType::class, [
                'label' => 'Diagnostic',
            ])
            ->add('date', DateTimeType::class, [
                'label' => 'Date de consultation',
                'widget' => 'single_text',
            ])
            ->add('rendezVous', EntityType::class, [
                'class' => RendezVous::class,
                'choice_label' => function($r) {
                    return $r->getId() . ' - ' . $r->getDate()->format('Y-m-d H:i');
                },
                'placeholder' => 'Choisir un rendez-vous',
                'required' => true, // important !
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Consultation::class,
        ]);
    }
}
