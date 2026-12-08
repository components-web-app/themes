<?php

declare(strict_types=1);

namespace App\Form;

use Silverback\ApiComponentsBundle\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class OrderFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $emailMessage = 'Enter an email address, such as sam@example.com.';
        $days = ['Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $builder
            ->add('name', TextType::class, [
                'label' => 'Name',
                'constraints' => [new NotBlank(message: 'Enter your name.')],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'constraints' => [new NotBlank(message: $emailMessage), new Email(message: $emailMessage)],
            ])
            ->add('board', ChoiceType::class, [
                'label' => 'Cheeseboard',
                'choices' => ['For two, £14' => 'two', 'For four, £26' => 'four', 'For eight, £48' => 'eight'],
                'data' => 'four',
            ])
            ->add('day', ChoiceType::class, [
                'label' => 'Collect on',
                'choices' => array_combine($days, array_map(strtolower(...), $days)),
                'data' => 'saturday',
            ])
            ->add('note', TextareaType::class, [
                'label' => 'Anything you love, or can’t eat?',
                'required' => false,
            ])
            ->add('submit', SubmitType::class, ['label' => 'Send order']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => false,
            'attr' => ['novalidate' => 'novalidate'],
        ]);
    }
}
