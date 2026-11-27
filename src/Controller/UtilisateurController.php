<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Activites;
use App\Entity\MembresCrestic;
use App\Repository\ActivitesRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class UtilisateurController extends AbstractController
{
    public function __construct(private readonly \App\Repository\ActivitesRepository $activitesRepository)
    {
    }

    #[Route(path: '/espace-utilisateur/', name: 'homepage_utilisateur')]
    public function index(): Response
    {
        $user = $this->getUser();
        if (!$user instanceof MembresCrestic) {
            throw $this->createAccessDeniedException();
        }

        $activites = $this->activitesRepository->findLastActiviteMembre($user->getId());
        return $this->render('utilisateur/index.html.twig', [
            'user' => $user,
            'activites' => $activites
        ]);
    }
}
