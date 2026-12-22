<?php

namespace App\Controller;

use App\Form\ContactType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Psr\Log\LoggerInterface;

class ContactController extends AbstractController
{
    public function __construct(
        private MailerInterface $mailer,
        private LoggerInterface $logger,
        #[Autowire('%env(CONTACT_RECIPIENT)%')]
        private string $contactRecipient,
        #[Autowire('%env(DEFAULT_FROM_EMAIL)%')]
        private string $senderEmail,
    ) {
    }

    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(ContactType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $this->logger->info('CONTACT : formulaire soumis');

            if ($form->isValid()) {
                $data = $form->getData();

                try {
                    $email = (new Email())
                        ->from($this->senderEmail)
                        ->to($this->contactRecipient)
                        ->replyTo($data['email'])
                        ->subject('[Portfolio] ' . $data['subject'])
                        ->text(
                            "Nom : " . $data['name'] . "\n"
                            . "Email : " . $data['email'] . "\n"
                            . "Sujet : " . $data['subject'] . "\n\n"
                            . "Message :\n" . $data['message']
                        );

                    $this->mailer->send($email);

                    $this->logger->info('CONTACT : email envoyé');

                    $this->addFlash('success', 'Your message has been sent successfully!');

                } catch (\Throwable $e) {
                    $this->logger->error('CONTACT : erreur SMTP', [
                        'error' => $e->getMessage(),
                    ]);

                    $this->addFlash('error', 'An error occurred while sending your message.');
                }
            } else {
                $this->logger->warning('CONTACT : formulaire invalide');

                $this->addFlash('error', 'Please check the form fields.');
            }

            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/index.html.twig', [
            'form' => $form,
        ]);
    }
}
