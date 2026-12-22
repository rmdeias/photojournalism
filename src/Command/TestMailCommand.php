<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AsCommand(
    name: 'app:test-mail',
    description: 'Test de configuration SMTP'
)]
class TestMailCommand extends Command
{
    public function __construct(
        private MailerInterface $mailer
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        try {
            $email = (new Email())
                ->from('rmdeias@gmail.com')
                ->to('rmdeias@gmail.com')
                ->subject('Test SMTP Symfony')
                ->text('Si tu reçois ce message, ton SMTP fonctionne.');

            $this->mailer->send($email);

            $output->writeln('<info>Email envoyé avec succès !</info>');

            return Command::SUCCESS;

        } catch (\Throwable $e) {
            $output->writeln('<error>Erreur SMTP :</error>');
            $output->writeln($e->getMessage());

            return Command::FAILURE;
        }
    }
}
