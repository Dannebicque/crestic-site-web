<?php

declare(strict_types=1);

namespace App\Controller\Utilisateur;

use App\Repository\CategorieDocumentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(name: 'utilisateur_intranet_')]
class IntranetController extends AbstractController
{

    public function __construct(private readonly \App\Repository\CategorieDocumentRepository $categorieDocumentRepository)
    {
    }
    #[Route(path: 'intranet/documents', name: 'utilisateur_intranet_documents')]
    public function documents(): Response
    {
        return $this->render('utilisateur/intranet/documents.html.twig', [
            'categories' => $this->categorieDocumentRepository->findAll(),
        ]);
    }

    #[Route(path: 'intranet/documents/liste', name: 'utilisateur_intranet_liste_documents')]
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
