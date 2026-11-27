<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Equipes;
use App\Entity\EquipesHasSliders;
use App\Entity\Slider;
use App\Repository\EquipesRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;

class EquipesHasSlidersCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly EquipesRepository $equipesRepository
    )
    {
    }

    public static function getEntityFqcn(): string
    {
        return EquipesHasSliders::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // ...
            ->showEntityActionsInlined()
            ->setPageTitle('index', 'Equipes - Images du slider des équipes')
            ->setPageTitle('edit', "Modifier l'image du slider de l'équipe")
            ->setPageTitle('new', "Ajouter une image au slider de l'équipe");
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $queryBuilder = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        if (!$this->isGranted('ROLE_ADMINISTRATEUR')) {
            # Getting data User wise
            $user = $this->getUser();
            $queryBuilder->leftJoin('entity.equipe', 'eq');
            $queryBuilder->where('eq.responsable = :user')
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
                AssociationField::new('equipe', 'Equipe')
                    ->setQueryBuilder(fn() => $this->equipesRepository->createQueryBuilder('eq')
                        ->where('eq.responsable = :user')
                        ->setParameter('user', $userId)
                        ->orderBy('eq.nom', 'ASC')),
                AssociationField::new('slider', 'Image de slider')->setCrudController(SliderCrudController::class)->setHelp('Pour ajouter une image, cliquer sur le bouton "Slides" dans la partie "Site web" dans le menu latéral'),
                ImageField::new('slider.image', 'Aperçu')
                    ->setBasePath('/uploads/slider')
                    ->hideOnForm(),
            ];
        }

        return [
            AssociationField::new('equipe', 'Equipe')->setCrudController(EquipesCrudController::class),
            AssociationField::new('slider', 'Image de slider')->setCrudController(SliderCrudController::class)->setHelp('Pour ajouter une image, cliquer sur le bouton "Slides" dans la partie "Site web" dans le menu latéral'),
            ImageField::new('slider.image', 'Aperçu')
                ->setBasePath('/uploads/slider')
                ->hideOnForm(),

        ];
    }
}
