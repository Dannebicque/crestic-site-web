<?php

declare(strict_types=1);

namespace App\Controller\Visiteur;

use App\Repository\EquipesHasMembresRepository;
use App\Repository\EquipesHasSlidersRepository;
use App\Repository\EquipesRepository;
use App\Repository\ProjetsHasEquipesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

class PublicEquipesController extends AbstractController
{
    public function __construct(private readonly \App\Repository\EquipesRepository $equipesRepository, private readonly \App\Repository\EquipesHasMembresRepository $equipesHasMembresRepository, private readonly \App\Repository\EquipesHasSlidersRepository $equipesHasSlidersRepository, private readonly \App\Repository\ProjetsHasEquipesRepository $projetsHasEquipesRepository)
    {
    }

    #[Route(path: 'equipe/{slug}', name: 'public_equipes_profil')]
    public function profil(
        $slug
    ): Response {
        $equipe = $this->equipesRepository->findOneBy(['slug' => $slug]);
        if ($equipe) {
            return $this->render('publicEquipes/profil.html.twig', [
                'equipe' => $equipe,
                'membres' => $this->equipesHasMembresRepository->findAllMembresFromEquipe($equipe->getId()),
                'sliders' => $this->equipesHasSlidersRepository->findAllSlidersFromEquipe($equipe->getId()),
                'projets' => $this->projetsHasEquipesRepository->findByEquipe($equipe->getId())
            ]);
        }

        throw new NotFoundHttpException("Equipe non trouvée");
    }
}
