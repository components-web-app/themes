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
 * The cheese shop's demo order form. Nothing listens for its success, so an order is checked and then dropped:
 * nothing is stored or sent.
 *
 * It is not ready for a real shop. Before a listener stores or emails orders, add:
 *  - spam protection (a honeypot field or a captcha such as Cloudflare Turnstile), because the form is public;
 *  - a rate limit on submissions (symfony/rate-limiter in the success listener), because CWA doesn't limit form posts;
 *  - CSRF protection, if the listener acts as the signed-in visitor (see configureOptions).
 */
class OrderFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $emailMessage = 'Enter an email address, such as sam@example.com.';
        $days = ['Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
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
                'constraints' => [new Length(max: 1000, maxMessage: 'Keep your note to 1,000 characters or fewer.')],
            ])
            ->add('submit', SubmitType::class, ['label' => 'Send order']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Off: the API is stateless, so Symfony's session-based CSRF token can't be checked when CWA posts
            // the form. This form acts as nobody, so a forged post gains nothing a direct post wouldn't. A form
            // whose listener acts as the signed-in user needs its own CSRF check before going live.
            'csrf_protection' => false,
            'attr' => ['novalidate' => 'novalidate'],
        ]);
    }
}
