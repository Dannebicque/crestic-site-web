<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\CategorieDocument;
use App\Entity\DocumentsInternes;
use App\Repository\CategorieDocumentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\String\UnicodeString;
use Symfony\UX\Dropzone\Form\DropzoneType;

class DocumentsController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CategorieDocumentRepository $categorieDocumentRepository,
        private readonly KernelInterface $kernel,
        private readonly SluggerInterface $slugger,
    ) {
    }

    #[Route('/administration/documents', name: 'admin_documents')]
    public function index(): Response
    {
        return $this->render('admin/documents.html.twig', [
        ]);
    }

    #[Route('/administration/documents/categories', name: 'admin_documents_categories')]
    public function categories(
        Request $request
    ): Response
    {
        if ($request->isMethod('POST')) {
            $libelle = $request->request->get('categorie');
            if (!is_string($libelle)) {
                return new JsonResponse(['error' => 'Le nom de la rubrique est invalide.'], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            $libelle = trim($libelle);
            if ($libelle === '' || (new UnicodeString($libelle))->length() > 150) {
                return new JsonResponse(
                    ['error' => 'Le nom de la rubrique doit contenir entre 1 et 150 caractères.'],
                    Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            $categorieDocument = new CategorieDocument();
            $parentId = $request->request->get('parent');
            if ($parentId !== null && $parentId !== '' && $parentId !== 'null') {
                if ((!is_string($parentId) && !is_int($parentId)) || !ctype_digit((string) $parentId)) {
                    return new JsonResponse(['error' => 'La rubrique parente est invalide.'], Response::HTTP_BAD_REQUEST);
                }
                $parent = $this->categorieDocumentRepository->find((int) $parentId);
                if ($parent === null) {
                    return new JsonResponse(['error' => 'La rubrique parente est introuvable.'], Response::HTTP_NOT_FOUND);
                }
                $categorieDocument->setCategorieParent($parent);
            }

            $categorieDocument->setLibelle($libelle);
            $this->entityManager->persist($categorieDocument);
            $this->entityManager->flush();
        }


        return $this->render('admin/_categories.html.twig', [
            'categories' => $this->categorieDocumentRepository->findAll(),
        ]);
    }

    #[Route('/administration/documents/categorie', name: 'admin_show_categorie')]
    public function categorie(
        Request $request
    ): Response
    {
        $idCategorie = $request->query->get('categorie');
        $categorie = $this->categorieDocumentRepository->find($idCategorie);
        if ($categorie === null) {
            return new Response('Catégorie non trouvée', \Symfony\Component\HttpFoundation\Response::HTTP_NOT_FOUND);
        }

        $form = $this->createFormBuilder()
            ->add('photo', DropzoneType::class, [
                'label' => 'Ajouter un document',
                'attr' => [
                    'data-categorie' => $categorie->getId(),
                    'placeholder' => 'Ajouter un document (glisser-déposer ou cliquer pour sélectionner)',
                ],
            ])
            ->getForm();

        return $this->render('admin/_show_categorie.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/administration/documents/categorie/{categorie}/liste', name: 'admin_documents_liste')]
    public function listeDocumentsCategorie(
        CategorieDocument $categorieDocument,
    ): Response
    {
        return $this->render('admin/_liste_documents_categorie.html.twig', [
            'categorie' => $categorieDocument,
            'documents' => $categorieDocument->getDocumentsInternes(),
        ]);
    }

    #[Route('/administration/documents/categorie/{id}/delete', name: 'admin_categorie_document_delete', methods: ['DELETE', 'POST'])]
    public function suppressionCategorie(CategorieDocument $categorieDocument): JsonResponse
    {
        if ($categorieDocument->getDocumentsInternes()->count() === 0 && $categorieDocument->getEnfants()->count() === 0) {
            $this->entityManager->remove($categorieDocument);
            $this->entityManager->flush();
            return $this->json(['success' => true]);
        }

        return $this->json(
            ['error' => 'Déplacez ou supprimez d’abord les documents et sous-rubriques de cette rubrique.'],
            Response::HTTP_CONFLICT
        );
    }

    #[Route('/administration/documents/{id}/delete', name: 'admin_document_delete', methods: ['DELETE'])]
    public function deleteDocument(
        DocumentsInternes $documentsInternes
    ): JsonResponse
    {
        $chemin = $this->kernel->getProjectDir() . '/public/uploads/documentsInternes/' . $documentsInternes->getFichier();
        if (is_file($chemin) && !unlink($chemin)) {
            return $this->json(
                ['error' => 'Le fichier n’a pas pu être supprimé. Vérifiez les droits du dossier.'],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        $this->entityManager->remove($documentsInternes);
        $this->entityManager->flush();

        return $this->json(['success' => true]);

    }

    #[Route('/administration/documents/categorie/{categorie}/add', name: 'admin_documents_add')]
    public function addDocumentCategorie(
        Request $request,
        CategorieDocument $categorieDocument,
    ): JsonResponse
    {
        $fichier = $request->files->get('document');
        if (!$fichier instanceof UploadedFile) {
            $message = 'Sélectionnez un fichier avant de lancer le transfert.';
            if ((int) $request->server->get('CONTENT_LENGTH', 0) > 0 && $request->files->count() === 0) {
                $message = sprintf(
                    'Aucun fichier reçu. Le transfert dépasse peut-être la limite du serveur (%s).',
                    ini_get('post_max_size')
                );
            }

            return new JsonResponse(['error' => $message], Response::HTTP_BAD_REQUEST);
        }

        if (!$fichier->isValid()) {
            return new JsonResponse(['error' => $fichier->getErrorMessage()], Response::HTTP_BAD_REQUEST);
        }

        $size = $fichier->getSize();
        $targetDirectory = $this->kernel->getProjectDir() . '/public/uploads/documentsInternes/';
        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0775, true) && !is_dir($targetDirectory)) {
            return new JsonResponse(
                ['error' => 'Le dossier de destination ne peut pas être créé. Contactez l’administrateur.'],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        $originalName = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
        $slug = strtolower((string) $this->slugger->slug($originalName));
        $slug = substr($slug !== '' ? $slug : 'document', 0, 100);
        $extension = strtolower($fichier->getClientOriginalExtension());
        if (!preg_match('/^[a-z0-9]{1,12}$/', $extension)) {
            $extension = $fichier->guessExtension() ?? '';
        }
        if (!preg_match('/^[a-z0-9]{1,12}$/', $extension)) {
            $extension = '';
        }
        $nomFichier = $slug . '-' . bin2hex(random_bytes(6)) . ($extension !== '' ? '.' . $extension : '');

        try {
            $fichier->move($targetDirectory, $nomFichier);
        } catch (FileException) {
            return new JsonResponse(
                ['error' => 'Le fichier n’a pas pu être enregistré. Vérifiez les droits du dossier.'],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        $documentsInternes = new DocumentsInternes();
        $documentsInternes->setFichier($nomFichier);
        $documentsInternes->setSize($size);
        $documentsInternes->setCategorie($categorieDocument);

        $this->entityManager->persist($documentsInternes);
        $this->entityManager->flush();

        return $this->json(['success' => true, 'message' => 'Le document a été ajouté.']);
    }
}
