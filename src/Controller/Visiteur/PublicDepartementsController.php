<?php

declare(strict_types=1);

namespace App\Controller\Visiteur;

use App\Repository\DepartementsRepository;
use App\Repository\EquipesHasDepartementsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

class PublicDepartementsController extends AbstractController
{
    public function __construct(private readonly \App\Repository\DepartementsRepository $departementsRepository, private readonly \App\Repository\EquipesHasDepartementsRepository $equipesHasDepartementsRepository)
    {
    }
    #[Route(path: '/departement/', name: 'public_departements')]
    public function index(): Response
    {
        return $this->render('publicDepartements/index.html.twig');
    }
    /**
     * @param $slug
     */
    #[Route(path: '/departement/{slug}', name: 'public_departement')]
    public function voir(
        $slug
    ): Response {
        $departement = $this->departementsRepository->findOneBy(['slug' => $slug]);
        if ($departement !== null) {
            $equipes = $this->equipesHasDepartementsRepository->findAllEquipesFromDepartement($departement->getId());

            return $this->render('publicDepartements/voir.html.twig', [
                'departement' => $departement,
                'equipes' => $equipes
            ]);
        }

        throw new NotFoundHttpException("Département non trouvé");
    }
}
