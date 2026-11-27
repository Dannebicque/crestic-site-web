<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Classes\Hal;
use App\Repository\DepartementsRepository;
use App\Repository\EquipesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class StatistiquesPublicationsController extends AbstractController
{
    public function __construct(private readonly \App\Repository\DepartementsRepository $departementsRepository, private readonly \App\Repository\EquipesRepository $equipesRepository, private readonly \App\Classes\Hal $hal)
    {
    }

    #[\Symfony\Component\Routing\Attribute\Route(path: '/administration/publications/statistiques', name: 'admin_statistiques_publications')]
    public function index(): Response
    {
        $departements = $this->departementsRepository->findAll();
        foreach ($departements as $departement) {
            $this->hal->calculStatistiques($departement);
        }
        $equipes = $this->equipesRepository->findAllEquipesActives();
        return $this->render('admin/statistiques_publications/index.html.twig', [
            'departements' => $departements,
            'equipes' => $equipes,
            'statistiquesDepartement' => $this->hal->getStatsDepartement(),
            'statistiquesEquipes' => $this->hal->getStatsEquipe(),
            'statistiquesMembre' => $this->hal->getStatsMembre(),
        ]);
    }
}
