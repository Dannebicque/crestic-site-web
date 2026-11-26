<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Emplois;
use App\Entity\MembresCrestic;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Validator\Constraints as Assert;


class EmploisCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Emplois::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // the names of the Doctrine entity properties where the search is made on
            // (by default it looks for in all properties)
            ->setSearchFields(['titre'])
            ->setDefaultSort(['created' => 'DESC', 'titre' => 'ASC'])
            ->showEntityActionsInlined();
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('titre', 'Titre'),
            DateField::new('debut', 'Date de début souhaité'),
            TextField::new('duree', 'Durée du contrat'),
            AssociationField::new('contact', "Contact pour l'offre")->setCrudController(MembresCrestic::class),
            ImageField::new('pdf', 'Fichier PDF')
                ->setUploadDir('/public/uploads/emplois/')
                ->setFileConstraints(new Assert\File([
                    'mimeTypes' => ['application/pdf'],
                    'mimeTypesMessage' => 'Please upload a valid PDF document',
                ]))
                ->setBasePath('/uploads/emplois/')
                ->hideOnIndex(),
            ChoiceField::new('typeEmploi', "Type d'offre d'emploi")
                ->setChoices([
                    "Offre d'emploi" => 'emploi',
                    'Offre de stage' => 'stage',
                ])
                ->renderExpanded()
                ->renderAsBadges(),
            TextEditorField::new('resume', 'Résumé')
                ->setNumOfRows(5)
                ->setTrixEditorConfig([]),
            TextEditorField::new('description', 'Description')
                ->hideOnIndex()
                ->setNumOfRows(20)
                ->setTrixEditorConfig([])
        ];
    }
}
