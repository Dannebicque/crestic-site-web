<?php

declare(strict_types=1);

namespace App\Controller\Utilisateur;

use App\Entity\MembresCrestic;
use App\Form\MembresCresticUtilisateurEnType;
use App\Form\MembresCresticUtilisateurType;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class MembresCresticController extends AbstractController
{
    public function __construct(private readonly \Doctrine\ORM\EntityManagerInterface $entityManager)
    {
    }

    #[Route(path: '/api/profil/update', name: 'api_profile_update', methods: ['POST'])]
    public function updateProfile(Request $request): Response
    {
        $membresCrestic = $this->getUser();
        if (!$membresCrestic instanceof MembresCrestic) {
            return $this->json(['error' => 'Non authentifié'], Response::HTTP_UNAUTHORIZED);
        }

        try {
            $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return $this->json(['error' => 'Requête invalide'], Response::HTTP_BAD_REQUEST);
        }

        if (!is_array($data)) {
            return $this->json(['error' => 'Requête invalide'], Response::HTTP_BAD_REQUEST);
        }

        $field = $data['field'] ?? null;
        $value = $data['value'] ?? null;
        $valueEn = $data['valueEn'] ?? null;

        if (!$field) {
            return $this->json(['error' => 'Champ manquant'], Response::HTTP_BAD_REQUEST);
        }

        $allowedFields = [
            'email' => 'setEmail',
            'tel' => 'setTel',
            'telPortable' => 'setTelPortable',
            'url' => 'setUrl',
            'adresse' => 'setAdresse',
            'localisation' => 'setSite',
            'idhal' => 'setIdhal',
            'cnu' => 'setCnu',
            'status' => 'setStatus',

            'cv' => 'setCv',
            'cvEn' => 'setCvEn',
            'themes' => 'setThemes',
            'themesEn' => 'setThemesEn',
            'responsabilitesScientifiques' => 'setResponsabilitesScientifiques',
            'responsabilitesScientifiquesEn' => 'setResponsabilitesScientifiquesEn',
            'responsabilitesAdministratives' => 'setResponsabilitesAdministratives',
            'responsabilitesAdministrativesEn' => 'setResponsabilitesAdministrativesEn',
            'valorisation' => 'setValorisation',
            'valorisationEn' => 'setValorisationEn',
            'vulgarisation' => 'setVulgarisation',
            'vulgarisationEn' => 'setVulgarisationEn',
            'international' => 'setInternational',
            'internationalEn' => 'setInternationalEn',
            'enseignements' => 'setEnseignements',
            'enseignementsEn' => 'setEnseignementsEn',
            'evaluation' => 'setEvaluation',
            'evaluationEn' => 'setEvaluationEn',
            'editorial' => 'setEditorial',
            'editorialEn' => 'setEditorialEn',
        ];

        if (!array_key_exists($field, $allowedFields)) {
            return $this->json(['error' => 'Champ non autorisé'], Response::HTTP_FORBIDDEN);
        }

        try {
            $setter = $allowedFields[$field];
            $membresCrestic->$setter($value);

            // Check if it's a bilingual field and valueEn was provided
            $fieldEn = $field . 'En';
            if (array_key_exists($fieldEn, $allowedFields) && $valueEn !== null) {
                $setterEn = $allowedFields[$fieldEn];
                $membresCrestic->$setterEn($valueEn);
            }

            $this->entityManager->flush();

            return $this->json([
                'success' => true,
                'field' => $field,
                'value' => $value,
                'valueEn' => $valueEn
            ]);
        } catch (\Exception $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route(path: '/espace-utilisateur/edit', name: 'utilisateur_membres_edit')]
    public function edit(
        Request $request
    ): RedirectResponse|Response {
        $membresCrestic = $this->getUser();
        if (!$membresCrestic instanceof MembresCrestic) {
            throw $this->createAccessDeniedException();
        }

        $editForm = $this->createForm(MembresCresticUtilisateurType::class, $membresCrestic);
        $editForm->handleRequest($request);

        if ($editForm->isSubmitted() && $editForm->isValid()) {
            $this->entityManager->flush();
            $this->addFlash('success', 'Modifications enregistrées');

            return $this->redirectToRoute('utilisateur_membres_edit');
        }

        return $this->render('utilisateur/membres/edit.html.twig',
            ['membresCrestic' => $membresCrestic, 'edit_form' => $editForm]);
    }

    #[Route(path: '/espace-utilisateur/edit/anglais', name: 'utilisateur_membres_edit_en')]
    public function editEn(
        Request $request
    ): RedirectResponse|Response {
        $membresCrestic = $this->getUser();
        if (!$membresCrestic instanceof MembresCrestic) {
            throw $this->createAccessDeniedException();
        }

        $editForm = $this->createForm(MembresCresticUtilisateurEnType::class, $membresCrestic);
        $editForm->handleRequest($request);

        if ($editForm->isSubmitted() && $editForm->isValid()) {
            $this->entityManager->flush();
            $this->addFlash('success', 'Modifications enregistrées');

            return $this->redirectToRoute('utilisateur_membres_edit_en');
        }

        return $this->render('utilisateur/membres/edit_en.html.twig',
            ['membresCrestic' => $membresCrestic, 'edit_form' => $editForm]);
    }
}
