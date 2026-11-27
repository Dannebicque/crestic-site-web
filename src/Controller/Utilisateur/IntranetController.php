<?php

declare(strict_types=1);

namespace App\Controller\Utilisateur;

use App\Repository\CategorieDocumentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/intranet', name: 'utilisateur_intranet_')]
class IntranetController extends AbstractController
{

    public function __construct(private readonly \App\Repository\CategorieDocumentRepository $categorieDocumentRepository)
    {
    }

    #[Route(path: '/documents', name: 'documents')]
    public function documents(): Response
    {
        return $this->render('utilisateur/intranet/documents.html.twig', [
            'categories' => $this->categorieDocumentRepository->findAll(),
        ]);
    }

    #[Route(path: '/documents/liste', name: 'liste_documents')]
    public function listeDocuments(
        Request $request
    ): Response
    {
        $idCategorie = $request->query->get('categorie');
        $categorie = $this->categorieDocumentRepository->find($idCategorie);


        return $this->render('utilisateur/intranet/_documents.html.twig', [
            'categorie' => $categorie,
        ]);
    }
}
