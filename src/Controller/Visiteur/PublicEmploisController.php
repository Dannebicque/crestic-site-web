<?php

declare(strict_types=1);

namespace App\Controller\Visiteur;

use App\Entity\Emplois;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class PublicEmploisController extends AbstractController
{
    public function __construct(private readonly ManagerRegistry $managerRegistry)
    {
    }
    #[Route(path: '/emplois/ajax', name: 'public_emploi_details')]
    public function detail(Request $request): Response
    {
        $offre = $this->managerRegistry->getRepository(Emplois::class)->find($request->request->get('offre'));

        return $this->render('publicEmplois/detail.html.twig', ['offre' => $offre]);
    }
    #[Route(path: '/emplois/{type}', name: 'public_emploi')]
    public function index(string $type): Response
    {
        if ($type !== 'emploi' && $type !== 'stage') {
            return $this->redirectToRoute('public_emploi', ['type' => 'emploi']);
        }

        if ($type === 'stage') {
            $offres = $this->managerRegistry->getRepository(Emplois::class)->findBy(['typeEmploi' => 'stage'], ['created' => 'DESC']);
        } else {
            $offres = $this->managerRegistry->getRepository(Emplois::class)->findBy(['typeEmploi' => 'emploi'], ['created' => 'DESC']);
        }

        $offres = $this->managerRegistry->getRepository(Emplois::class)->findBy([], ['created' => 'DESC']);

        return $this->render('publicEmplois/index.html.twig', ['offres' => $offres, 'type' => $type]);
    }
}
