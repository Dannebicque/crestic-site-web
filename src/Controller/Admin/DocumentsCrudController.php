<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Documents;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Validator\Constraints as Assert;

class DocumentsCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Documents::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // ...
            ->showEntityActionsInlined()
            ;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('titre', 'Titre'),
            ImageField::new('pdf', 'Fichier')
                ->setUploadDir('/public/uploads/documents/')
                ->setFileConstraints(new Assert\File([
                    'mimeTypes' => ['application/pdf'],
                    'mimeTypesMessage' => 'Please upload a valid PDF document',
                ]))
                ->setBasePath('/uploads/documents/')
                ->hideOnIndex(),
            TextareaField::new('description', 'Description')
        ];
    }
}
