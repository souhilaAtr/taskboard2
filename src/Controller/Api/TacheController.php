<?php

namespace App\Controller\Api;

use App\Entity\Tache;
use App\Entity\Utilisateur;
use App\Service\NotificationTacheAssignee;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class TacheController extends AbstractController
{
    #[Route('/api/taches', name: 'api_taches_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        NotificationTacheAssignee $notifier
    ): JsonResponse {
        $user = $this->getUser();
        if (!$user instanceof Utilisateur) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $data = json_decode($request->getContent() ?: '{}', true);

        $tache = (new Tache())
            ->setTitre((string)($data['titre'] ?? 'Sans titre'))
            ->setStatut((string)($data['statut'] ?? 'todo'))
            ->setAssignee($user);

        $em->persist($tache);
        $em->flush();

        $notifier->envoyer($tache);

        return $this->json(['id' => $tache->getId()], 201);
    }
}
