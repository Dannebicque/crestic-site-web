<?php

declare(strict_types=1);

namespace App\Controller\Visiteur;

use App\Repository\CategorieProjetRepository;
use App\Repository\ProjetsHasFinanceursRepository;
use App\Repository\ProjetsHasMembresRepository;
use App\Repository\ProjetsHasPartenairesRepository;
use App\Repository\ProjetsHasSlidersRepository;
use App\Repository\ProjetsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route(priority: 2)]
class PublicProjetsController extends AbstractController
{
    public function __construct(private readonly \App\Repository\ProjetsRepository $projetsRepository, private readonly \App\Repository\CategorieProjetRepository $categorieProjetRepository, private readonly \App\Repository\ProjetsHasMembresRepository $projetsHasMembresRepository, private readonly \App\Repository\ProjetsHasPartenairesRepository $projetsHasPartenairesRepository, private readonly \App\Repository\ProjetsHasFinanceursRepository $projetsHasFinanceursRepository, private readonly \App\Repository\ProjetsHasSlidersRepository $projetsHasSlidersRepository)
    {
    }

    #[Route(path: '/projets/', name: 'public_projets')]
    public function index(): Response
    {
        $projets = $this->projetsRepository->findAll();
        $categoriesprojets = $this->categorieProjetRepository->findBy([],
            ['ordre' => 'ASC']);
        return $this->render('publicProjets/index.html.twig', [
            'projets' => $projets,
            'categoriesprojets' => $categoriesprojets,
        ]);
    }

    #[Route(path: '/projets/{slug}', name: 'public_projet_profil')]
    public function profil(
        string  $slug): Response
    {
        $projet = $this->projetsRepository->findOneBy(['slug' => $slug]);

        if ($projet) {
            $membres = $this->projetsHasMembresRepository->findAllMembresFromProjet($projet->getId());
            $partenaires = $this->projetsHasPartenairesRepository->findAllPartenairesFromProjet($projet->getId());
            $financeurs = $this->projetsHasFinanceursRepository->findAllFinanceursFromProjet($projet->getId());
            $sliders = $this->projetsHasSlidersRepository->findAllSliderFromProjet($projet->getId());

            return $this->render('publicProjets/profil.html.twig', [
                'projet' => $projet,
                'membres' => $membres,
                'partenaires' => $partenaires,
                'financeurs' => $financeurs,
                'sliders' => $sliders
            ]);
        }

        throw new NotFoundHttpException("Page not found");
    }

}
