<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Equipes;
use App\Entity\ProjetsHasSliders;
use App\Repository\EquipesRepository;
use App\Repository\ProjetsRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ProjetsHasSlidersCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly ProjetsRepository $projetsRepository
    )
    {
    }

    public static function getEntityFqcn(): string
    {
        return ProjetsHasSliders::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // ...
            ->showEntityActionsInlined()
            ;
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $queryBuilder = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        if (!$this->isGranted('ROLE_ADMINISTRATEUR')) {
            # Getting data User wise
            $user = $this->getUser();
            $queryBuilder->leftJoin('entity.projet', 'pr')
                ->where('pr.responsable = :user')
                ->setParameter('user', $user instanceof \App\Entity\MembresCrestic ? $user->getId() : null);
        }

        return $queryBuilder;

    }


    public function configureFields(string $pageName): iterable
    {

        if (!$this->isGranted('ROLE_ADMINISTRATEUR')) {
            $user = $this->getUser();
            $userId = $user instanceof \App\Entity\MembresCrestic ? $user->getId() : null;

            return [
                AssociationField::new('projet', 'Projet')
                    ->setQueryBuilder(fn () => $this->projetsRepository->createQueryBuilder('eq')
                        ->where('eq.responsable = :user')
                        ->setParameter('user', $userId)
                        ->orderBy('eq.titre', 'ASC')),
                AssociationField::new('slider', 'Image de slider')->renderAsEmbeddedForm( SliderCrudController::class),
            ];
        }

        return [
            AssociationField::new('projet', 'Projet')->setCrudController(ProjetsCrudController::class),
            AssociationField::new('slider', 'Image de slider')->renderAsEmbeddedForm( SliderCrudController::class),

        ];
    }
}
