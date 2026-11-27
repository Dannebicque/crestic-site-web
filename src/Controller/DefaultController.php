<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\CategorieProjet;
use App\Entity\Cms;
use App\Entity\Departements;
use App\Entity\Equipes;
use App\Entity\MembresCrestic;
use App\Entity\Organigramme;
use App\Entity\Plateformes;
use App\Entity\Projets;
use App\Entity\Sites;
use App\Kernel;
use App\Repository\ActualitesRepository;
use App\Repository\AgendaRepository;
use App\Repository\CmsRepository;
use App\Repository\EquipesRepository;
use App\Repository\MembresCresticRepository;
use App\Repository\ProjetsRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    public function __construct(private readonly Kernel $kernel, private readonly ManagerRegistry $managerRegistry, private readonly CmsRepository $cmsRepository)
    {
    }

    #[Route(path: '/accueil', name: 'default_homepage')]
    public function index(
        EquipesRepository $equipesRepository,
        MembresCresticRepository $membresCresticRepository,
        ProjetsRepository $projetsRepository,
        ActualitesRepository $actualitesRepository,
        AgendaRepository $agendaRepository,
    ): Response {
        $page = $this->cmsRepository->findOneBy(['slug' => 'presentation']);
        $equipes = $equipesRepository->findAllEquipesActives();
        $membresCount = $membresCresticRepository->count(['ancienMembresCrestic' => false]);
        $projetsCount = $projetsRepository->count(['actif' => true]);
        $actualites = $actualitesRepository->findListingPage('actualites', null, 0, 3);

        $agenda = array_slice($agendaRepository->findEventComing(), 0, 3);
        if ($agenda === []) {
            $agenda = $agendaRepository->findBy([], ['datedebut' => 'DESC'], 3);
        }

        return $this->render('default/index.html.twig', [
            'page' => $page,
            'equipes' => $equipes,
            'membresCount' => $membresCount,
            'projetsCount' => $projetsCount,
            'actualites' => $actualites,
            'agenda' => $agenda,
        ]);
    }

    public function menuAlternatif(): Response
    {
        $equipes = $this->managerRegistry->getRepository(Equipes::class)->findAllEquipesActives();
        $departements = $this->managerRegistry->getRepository(Departements::class)->findAll();
        $plateformes = $this->managerRegistry->getRepository(Plateformes::class)->findAll();
        $projets = $this->managerRegistry->getRepository(Projets::class)->findAll();
        $categoriesprojets = $this->managerRegistry->getRepository(CategorieProjet::class)->findBy([],
            ['ordre' => 'ASC']);


        return $this->render('default/menuAlternatif.html.twig', [
            'equipes' => $equipes,
            'departements' => $departements,
            'plateformes' => $plateformes,
            'projets' => $projets,
            'categoriesprojets' => $categoriesprojets
        ]);
    }

    #[Route(path: '/organigramme', name: 'public_organigramme')]
    public function organigramme(): Response
    {
        $result = [
            'directeur' => $this->managerRegistry->getRepository(Organigramme::class)->findAllOrganigramme('Directeur'),
            'directeurAdjoint' => $this->managerRegistry->getRepository(Organigramme::class)->findAllOrganigramme('Directeur Adjoint'),
            'conseilLaboratoire' => $this->managerRegistry->getRepository(MembresCrestic::class)->findAllConseilLaboratoire(),
            //'departement' => $this->managerRegistry->getRepository(Departements::class)->findAllDepartements(),
            'equipe' => $this->managerRegistry->getRepository(Equipes::class)->findAllEquipes(),
            'secretaire' => $this->managerRegistry->getRepository(Organigramme::class)->findAllOrganigramme('Secrétaire'),
            'assistante' => $this->managerRegistry->getRepository(Organigramme::class)->findAllOrganigramme('assistante'),
            'technicien' => $this->managerRegistry->getRepository(Organigramme::class)->findAllOrganigramme('Technicien')
        ];

        return $this->render('default/organigramme.html.twig', [
            'organigramme' => $result
        ]);
    }

    #[Route(path: '/page/{slug}', name: 'visiteur_page')]
    public function page($slug): Response
    {

        $page = $this->managerRegistry->getRepository(Cms::class)->findOneBy(['slug' => $slug]);

        return $this->render('default/page.html.twig', [
            'page' => $page
        ]);

    }

    #[Route(path: '/contact', name: 'public_contact')]
    public function contact(): Response
    {
        $sites = $this->managerRegistry->getRepository(Sites::class)->findAll();

        return $this->render('default/contact.html.twig', [
            'sites' => $sites
        ]);
    }

    #[Route(path: '/contact/commentVenir', name: 'public_contact_comment_venir')]
    public function contactCommentVenir(Request $request): Response
    {
        $cms = $this->managerRegistry->getRepository(Cms::class)->findOneBy(['slug' => $request->request->get('slug')]);

        if ($request->request->get('site') !== null) {
            $site = $this->managerRegistry->getRepository(Sites::class)->find($request->request->get('site'));
        } else {
            $site = null;
        }

        return $this->render('default/contactCommentVenir.html.twig', [
            'cms' => $cms,
            'site' => $site
        ]);
    }

    #[Route(path: '/tinyMce/upload', name: 'tinymce_upload', methods: ['POST'])]
    public function uploadImageTinyMce(Request $request): JsonResponse
    {
        if ($request->files->count() === 0) {
            return new JsonResponse(['error' => 'Aucun fichier reçu'], Response::HTTP_BAD_REQUEST);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        foreach ($request->files as $file) {
            if (!$file instanceof \Symfony\Component\HttpFoundation\File\UploadedFile || !$file->isValid()) {
                return new JsonResponse(['error' => 'Fichier invalide'], Response::HTTP_BAD_REQUEST);
            }

            $extension = $file->guessExtension();
            if ($extension === null || !in_array(strtolower($extension), $allowedExtensions, true)) {
                return new JsonResponse(['error' => 'Format de fichier non autorisé'], Response::HTTP_UNSUPPORTED_MEDIA_TYPE);
            }

            $nomfile = bin2hex(random_bytes(8)) . '_' . date('YmdHis') . '.' . $extension;
            $dir = $this->kernel->getProjectDir() . '/public/uploads/images/';
            $file->move($dir, $nomfile);

            return new JsonResponse(['location' => $request->getSchemeAndHttpHost() . '/uploads/images/' . $nomfile]);
        }

        return new JsonResponse(['error' => 'Échec de l\'upload'], Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    #[Route(path: '/deconnexion', name: 'security_logout')]
    public function logout(): RedirectResponse
    {
        return $this->redirectToRoute('default_homepage');
    }
}
