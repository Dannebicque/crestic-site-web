<?php

declare(strict_types=1);

namespace App\Controller\Visiteur;

use App\Repository\ActualitesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PublicActualitesController extends AbstractController
{
    public function __construct(private readonly ActualitesRepository $actualitesRepository)
    {
    }

    #[Route(path: '/actualites/', name: 'public_actualites')]
    public function index(Request $request): Response
    {
        return $this->renderListing(
            request: $request,
            categorie: 'actualites',
            template: 'publicActualites/index.html.twig',
            title: 'visiteur.actualite.title',
            eyebrow: 'Actualités du laboratoire',
            intro: 'Les dernières informations, événements et annonces du CReSTIC.',
        );
    }

    #[Route(path: '/actualites/interne', name: 'public_actualites_interne')]
    public function interne(Request $request): Response
    {
        return $this->renderListing(
            request: $request,
            categorie: 'interne',
            template: 'publicActualites/interne.html.twig',
            title: 'visiteur.actualite.interne.title',
            eyebrow: 'Actualités internes',
            intro: 'Les messages réservés aux membres et informations de fonctionnement interne.',
        );
    }

    /**
     * @param $slug
     */
    #[Route(path: '/actualites/{slug}', name: 'public_actualites_show')]
    public function show($slug): Response
    {
        $actualite = $this->actualitesRepository->findOneBy(['slug' => $slug]);

        return $this->render('publicActualites/show.html.twig', [
            'actualite' => $actualite
        ]);
    }

    private function renderListing(Request $request, string $categorie, string $template, string $title, string $eyebrow, string $intro): Response
    {
        $search = trim((string) $request->query->get('q', ''));
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = 6;

        $totalItems = $this->actualitesRepository->countListing($categorie, $search);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = min($page, $totalPages);

        $actualites = $this->actualitesRepository->findListingPage(
            $categorie,
            $search,
            ($page - 1) * $perPage,
            $perPage
        );

        return $this->render($template, [
            'actualites' => $actualites,
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'routeName' => $request->attributes->get('_route'),
            'title' => $title,
            'eyebrow' => $eyebrow,
            'intro' => $intro,
        ]);
    }
}
