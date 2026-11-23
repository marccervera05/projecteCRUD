<?php

namespace App\Form;

use App\Entity\Llibre;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LlibreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titol', TextType::class, ['label' => 'Títol'])
            ->add('autor', TextType::class, ['label' => 'Autor'])
            ->add('anyPublicacio', IntegerType::class, ['label' => 'Any de publicació', 'required' => false])
            ->add('genere', TextType::class, ['label' => 'Gènere', 'required' => false])
            ->add('disponible', CheckboxType::class, ['label' => 'Disponible per a préstec', 'required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Llibre::class,
        ]);
    }
}
