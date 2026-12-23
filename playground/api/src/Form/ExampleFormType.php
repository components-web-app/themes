<?php

namespace App\Form;

use Cwa\ApiBundle\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\Count;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Shows each kind of field CWA can render. It is a demo: nothing listens for its success, so answers are checked
 * and dropped. Copy the limits below if you base a real form on it, and add spam protection and a rate limit.
 */
class ExampleFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(
                'text',
                TextType::class,
                [
                    'attr' => [
                        'placeholder' => '',
                    ],
                    'label' => 'Plain text input (no validation)',
                    // Only a length cap, so a visitor can't post a huge value.
                    'constraints' => [new Length(max: 255, maxMessage: 'Must be 255 characters or fewer')],
                ]
            )
            ->add(
                'plainPassword',
                RepeatedType::class,
                [
                    'type' => PasswordType::class,
                    'invalid_message' => 'The password fields must match.',
                    'options' => ['attr' => ['autocomplete' => 'new-password']],
                    'required' => true,
                    'first_options' => ['label' => 'Create Password'],
                    'second_options' => ['label' => 'Repeat Password'],
                ]
            )
            ->add(
                'subject',
                ChoiceType::class,
                [
                    'attr' => [
                        'placeholder' => 'Subject'
                    ],
                    'label' => 'Regarding',
                    'choices' => [
                        'Please select' => '',
                        'General enquiry' => 'enquiry',
                        'Anything else' => 'other',
                        'Invalid option' => '-'
                    ],
                    // 'choices_as_values' => true,
                    'choice_attr' => function ($val, $key, $index) {
                        return $val === '' ? ['disabled' => ''] : [];
                    },
                    'constraints' => [
                        new NotBlank(message: "Please select what the message is regarding"),
                        new Length(min: 2, minMessage: "The option selected is invalid"),
                    ]
                ]
            )
            ->add(

                'email',
                EmailType::class,
                [
                    'attr' => [
                        'placeholder' => 'Your email address'
                    ],
                    'label' => 'Your Email',
                    'constraints' => [
                        new NotBlank(message: "Please provide a valid email"),
                        new Length(max: 254, maxMessage: 'Your email must be 254 characters or fewer'),
                        new Email(message: "Your email doesn't seem to be valid"),
                    ]
                ]
            )
            ->add(

                'message',
                TextareaType::class,
                [
                    'attr' => [
                        'placeholder' => 'Your message here'
                    ],
                    'label' => 'Message',
                    'constraints' => [
                        new NotBlank(message: "Please provide a message here"),
                        new Length(max: 5000, maxMessage: 'Your message must be 5,000 characters or fewer'),
                    ]
                ]
            )
            ->add(
                'developer',
                ChoiceType::class,
                [
                    'label' => 'Are you a developer?',
                    'choices' => [
                        'Yes' => 'yes',
                        'No' => 'no'
                    ],
                    'choice_attr' => function () {
                        return ['class' => 'custom'];
                    },
                    'expanded' => true,
                    'required' => true,
                    'constraints' => [
                        new NotBlank(message: "Please select if you are a developer"),
                    ]
                ]
            )
            ->add(
                'randomCheckbox',
                CheckboxType::class,
                [
                    'attr' => [
                        'class' => 'custom'
                    ],
                    'label' => 'To check or not to check? <b>That</b> is a question',
                    'required' => true,
                    'constraints' => [
                        new IsTrue(message: "The correct answer to the question is to check, it is required"),
                    ]
                ]
            )
            ->add(
                'interests',
                ChoiceType::class,
                [
                    'label' => 'Select at least one food',
                    'choices' => [
                        'Pizza' => 'pizza',
                        'Chips' => 'chips',
                        'Vegetables' => 'veggie'
                    ],
                    'choice_attr' => function () {
                        return ['class' => 'custom'];
                    },
                    'expanded' => true,
                    'multiple' => true,
                    'constraints' => [
                        new NotBlank(message: "An interest is needed"),
                    ]
                ]
            )
            ->add(
                'other_interests',
                ChoiceType::class,
                [
                    'label' => 'Select at least one',
                    'choices' => [
                        'API Platform' => 'API Platform',
                        'Nuxt' => 'Nuxt',
                        'Bulma' => 'Bulma',
                        'Symfony' => 'Symfony',
                        'VueJS' => 'VueJS'
                    ],
                    'choice_attr' => function () {
                        return ['class' => 'custom'];
                    },
                    'expanded' => false,
                    'multiple' => true,
                    'required' => true,
                    'constraints' => [
                        new NotBlank(message: "Please select at least one"),
                    ]
                ]
            )
            ->add(
                'children',
                CollectionType::class,
                [
                    'entry_type' => ChildType::class,
                    'label' => 'Children names',
                    'allow_add' => true,
                    'allow_delete' => true,
                    'by_reference' => false,
                    'required' => true,
                    'error_bubbling' => false,
                    'empty_data' => [new ChildType()],
                    'constraints' => [
                        // allow_add accepts as many entries as are posted, so cap them.
                        new Count(min: 1, max: 20, minMessage: 'At least one child is required with a name', maxMessage: 'Add 20 children or fewer'),
                    ],
                ]
            )
            ->add(
                'text_children',
                CollectionType::class,
                [
                    'entry_type' => TextType::class,
                    'label' => 'Text Children',
                    'allow_add' => true,
                    'allow_delete' => true,
                    'by_reference' => false,
                    'required' => false,
                    'error_bubbling' => false,
                    'empty_data' => [],
                    'constraints' => [
                        new Count(max: 20, maxMessage: 'Add 20 entries or fewer'),
                        new All(constraints: [
                            new NotBlank(message: 'Please fill in this entry or remove it'),
                            new Length(min: 2, max: 255, minMessage: 'Must be at least 2 characters', maxMessage: 'Must be 255 characters or fewer'),
                        ]),
                    ],
                ]
            )
            ->add(
                'submit',
                SubmitType::class,
                [
                    'attr' => [
                        'class' => 'button is-dark',
                    ],
                    'label' => 'Submit Form',
                ]
            )
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(
            [
                // Off: the API is stateless, so Symfony's session-based CSRF token can't be checked when CWA posts the form.
                'csrf_protection' => false,
                'attr' => [
                    'novalidate' => 'novalidate',
                ],
                // 'post_app_proxy' => '/proxy',
            ]
        );
    }
}
