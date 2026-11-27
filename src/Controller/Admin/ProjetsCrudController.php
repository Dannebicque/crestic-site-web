<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\CategorieProjet;
use App\Entity\Data;
use App\Entity\MembresCrestic;
use App\Entity\Projets;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Orm\EntityRepository;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjetsCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Projets::class;
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $queryBuilder = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        if (!$this->isGranted('ROLE_ADMINISTRATEUR')) {
            # Getting data User wise
            $user = $this->getUser();
            $queryBuilder->where('entity.responsable = :user')
                ->setParameter('user', $user instanceof MembresCrestic ? $user->getId() : null);
        }

        return $queryBuilder;

    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // the names of the Doctrine entity properties where the search is made on
            // (by default it looks for in all properties)
            ->setDefaultSort(['titre' => 'ASC', 'dateDebut' => 'DESC'])
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->showEntityActionsInlined()
            ->setPageTitle('index', 'Projets')
            ->setPageTitle('new', 'Ajouter un projet')
            ->setPageTitle('edit', 'Modifier un projet')

            ;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('titre', 'Nom du projet'),
            DateField::new('dateDebut', 'Début du projet'),
            DateField::new('dateFin', 'Fin du projet'),
            TextField::new('financement'),
            ChoiceField::new('typeprojet', 'Type de projet')->setChoices(Data::TAB_CATEGORIES_PROJETS),
            AssociationField::new('categorie','Catégorie de projet')->setCrudController(CategorieProjetCrudController::class),
            TextField::new('porteurprojet', 'Porteur du projet'),
            AssociationField::new('responsable', 'Responsable pour le CReSTIC')->setCrudController(MembresCresticCrudController::class)->hideOnIndex(),
            ImageField::new('image', 'Illustration du projet')->setUploadDir('/public/uploads/projets/')->hideOnIndex(),
            TextEditorField::new('description', 'Description')->setFormType(CKEditorType::class)->hideOnIndex()->setNumOfRows(20),


        ];
    }

    public function configureActions(Actions $actions): Actions
    {
        $action = Action::new('exportCsv', 'Exporter CSV')
            ->createAsGlobalAction()
            ->linkToCrudAction('exportCsv');

        return $actions
            ->add(Crud::PAGE_INDEX, $action);
    }

    public function exportCsv(AdminContext $adminContext): StreamedResponse
    {
        // Reprend la recherche, tris, filtres, etc. depuis l’index EasyAdmin
        /** @var SearchDto $searchDto */
        $searchDto = $adminContext->getSearch();
        $entityDto = $adminContext->getEntity();
        $fieldCollection = FieldCollection::new($this->configureFields(Crud::PAGE_INDEX));
        // $filters = FilterCollection::new($this->configureFilters(Crud::PAGE_INDEX));
        $filterCollection = FilterCollection::new();
        // Construit la requête telle que l’index l’utiliserait
        $queryBuilder = $this->createIndexQueryBuilder($searchDto, $entityDto, $fieldCollection, $filterCollection);
        $streamedResponse = new StreamedResponse(function () use ($queryBuilder): void {
            $out = fopen('php://output', 'w');

            // Optionnel : BOM UTF-8 pour Excel (souvent utile en France)
            fwrite($out, "\xEF\xBB\xBF");

            // En-têtes CSV
            fputcsv($out, ['id', 'titre', 'dateDebut', 'dateFin', 'actif', 'emailResponsable', 'nomResponsable', 'prenomResponsable', 'categorie', 'description'], ';');

            // Itération “light”
            foreach ($queryBuilder->getQuery()->toIterable() as $row) {
                /** @var Projets $row */
                fputcsv($out, [
                    $row->getId(),
                    $row->getTitre(),
                    $row->getDateDebut()?->format('d/m/Y'),
                    $row->getDateFin()?->format('d/m/Y'),
                    $row->getActif() ? 'Oui' : 'Non',
                    $row->getResponsable()?->getEmail(),
                    $row->getResponsable()?->getNom(),
                    $row->getResponsable()?->getPrenom(),
                    $row->getCategorie()?->getLibelle(),
                    $row->getDescription()
                ], ';');
            }

            fclose($out);
        });
        $filename = sprintf('export-%s-%s.csv', (new \ReflectionClass($entityDto->getFqcn()))->getShortName(), date('Ymd-His'));
        $streamedResponse->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $streamedResponse->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        return $streamedResponse;
    }
}
