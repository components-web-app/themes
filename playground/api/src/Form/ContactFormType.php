<?php

declare(strict_types=1);

namespace App\Form;

use Cwa\ApiBundle\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * A demo contact form. Nothing listens for its success, so a message is checked and then dropped.
 * Before a listener stores or emails messages, add spam protection (a honeypot or a captcha) and a rate limit
 * (symfony/rate-limiter): the form is public and CWA doesn't limit form posts.
 */
class ContactFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $emailMessage = 'Enter an email address, such as sam@example.com.';
        $builder
            ->add('name', TextType::class, [
                'label' => 'Name',
                'constraints' => [
                    new NotBlank(message: 'Enter your name.'),
                    new Length(max: 100, maxMessage: 'Enter a name of 100 characters or fewer.'),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'constraints' => [
                    new NotBlank(message: $emailMessage),
                    // 254 characters is the longest address that can be delivered.
                    new Length(max: 254, maxMessage: 'Enter an email address of 254 characters or fewer.'),
                    new Email(message: $emailMessage),
                ],
            ])
            ->add('project', ChoiceType::class, [
                'label' => 'What are you building?',
                'choices' => [
                    'A company website' => 'company',
                    'A blog or magazine' => 'blog',
                    'An online shop' => 'shop',
                    'Something else' => 'other',
                ],
                'data' => 'company',
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'constraints' => [
                    new NotBlank(message: 'Write a message.'),
                    new Length(max: 5000, maxMessage: 'Keep your message to 5,000 characters or fewer.'),
                ],
            ])
            ->add('submit', SubmitType::class, ['label' => 'Send message']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Off: the API is stateless, so Symfony's session-based CSRF token can't be checked when CWA posts
            // the form. This form acts as nobody, so a forged post gains nothing a direct post wouldn't.
            'csrf_protection' => false,
            'attr' => ['novalidate' => 'novalidate'],
        ]);
    }
}
