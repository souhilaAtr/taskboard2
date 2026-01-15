<?php

namespace App\Service;

use App\Entity\Tache;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class NotificationTacheAssignee
{
    public function __construct(private MailerInterface $mailer) {}

    public function envoyer(Tache $tache): void
    {
        $assignee = $tache->getAssignee();

        $email = (new Email())
            ->from('noreply@trello.local')
            ->to($assignee->getEmail())
            ->subject('Nouvelle tâche assignée')
            ->text(sprintf('Tâche: %s | Statut: %s', $tache->getTitre(), $tache->getStatut()));

        $this->mailer->send($email);
    }
}
