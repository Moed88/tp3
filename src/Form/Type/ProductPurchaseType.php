<?php

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductPurchaseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('quantity', IntegerType::class, [
            'label' => 'Quantity',             // Label shown in the form
            'data' => 1,                       // Default value
            'attr' => [
                'min' => 1,                    // Minimum quantity
                'max' => 10,                   // Maximum quantity
                'style' => 'max-width:100px;'  // Inline styling
            ],
        ]);

        $builder->add('color', ChoiceType::class, [
            'label' => 'Select Color',         // Label shown in the form
            'choices' => [                     // Options for the select box
                'Matte Black' => 'black',
                'Pearl White' => 'white',
                'Silver' => 'silver',
            ],
            'attr' => [
                'style' => 'max-width:200px;'  // Inline styling
            ],
            'placeholder' => 'Choose a color', // Optional: placeholder
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}
