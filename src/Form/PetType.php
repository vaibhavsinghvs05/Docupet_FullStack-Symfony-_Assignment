<?php

namespace App\Form;

use App\Entity\Pet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class PetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('petName', TextType::class, [
                'label' => 'Pet Name',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Please enter the pet\'s name.']),
                    new Assert\Length(['max' => 255])
                ],
                'attr' => ['placeholder' => 'Enter your pet\'s name']
            ])
            ->add('gender', HiddenType::class, [
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Please select a gender.'])
                ]
            ])
            ->add('petType', ChoiceType::class, [
                'label' => 'Pet Type',
                'choices' => [
                    'Dog' => 'dog',
                    'Cat' => 'cat',
                    'Other' => 'other'
                ],
                'placeholder' => 'Select Pet Type',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Please select a pet type.'])
                ]
            ])
            ->add('breed', TextType::class, [
                'label' => 'Breed',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Please enter the breed.'])
                ]
            ])
            ->add('dob', DateType::class, [
                'label' => 'Date of Birth',
                'widget' => 'single_text',
                'required' => false
            ])
            ->add('approxAge', IntegerType::class, [
                'label' => 'Approximate Age',
                'required' => false
            ])
            ->add('isDangerous', CheckboxType::class, [
                'label' => 'Is Dangerous?',
                'required' => false
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Pet::class,
        ]);
    }
}
