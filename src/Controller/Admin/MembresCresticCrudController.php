<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Data;
use App\Entity\Departements;
use App\Entity\MembresCrestic;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TelephoneField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;

class MembresCresticCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return MembresCrestic::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            // the names of the Doctrine entity properties where the search is made on
            // (by default it looks for in all properties)
            ->setSearchFields(['nom', 'prenom'])
            ->setDefaultSort(['nom' => 'ASC', 'prenom' => 'ASC'])
            ->setPageTitle('index', 'Membres du CReSTIC')
            ->setPageTitle('new', 'Ajouter un membre')
            ->setPageTitle('edit', 'Modifier un membre')
            ->showEntityActionsInlined();
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(ChoiceFilter::new('status')->setChoices(Data::TAB_STATUS_FORM))
            ->add(BooleanFilter::new('ancienMembresCrestic'))
            ;
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addTab('Identité');
        yield TextField::new('nom', 'Nom');
        yield TextField::new('prenom', 'Prénom');
        yield DateField::new('dateNaissance', 'Date de naissance')->hideOnIndex();
        yield ImageField::new('image', 'Photo')->hideOnIndex()->setUploadDir('/public/uploads/membresCrestic/')->setRequired(false);
        yield TextField::new('username', 'Login URCA')->hideOnIndex();
        yield TextField::new('idhal', 'Id HAL')->hideOnIndex()->setRequired(false);
        yield UrlField::new('url', 'Site web personnel')->hideOnIndex()->setRequired(false);

        yield FormField::addTab('Coordonnées');
        yield EmailField::new('email', 'Email professionnel')->setRequired(false)
            ->setHelp('Vider le champ pour supprimer l\'adresse mail.');
        yield EmailField::new('emailPerso', 'Email personnel')->hideOnIndex()->setRequired(false)
            ->setHelp('Vider le champ pour supprimer l\'adresse mail personnelle.');
        yield TelephoneField::new('tel', 'Téléphone')->hideOnIndex()->setRequired(false)
            ->setHelp('Vider le champ pour supprimer le numéro.');
        yield TelephoneField::new('telPortable', 'Téléphone portable')->hideOnIndex()->setRequired(false)
            ->setHelp('Vider le champ pour supprimer le numéro.');
        yield TextField::new('adresse', 'Adresse professionnelle')->hideOnIndex()->setRequired(false)
            ->setHelp('Vider le champ pour supprimer l\'adresse.');
        yield TextField::new('adressePerso', 'Adresse personnelle')->hideOnIndex()->setRequired(false)
            ->setHelp('Vider le champ pour supprimer l\'adresse.');

        yield FormField::addTab('Situation');
        yield ChoiceField::new('status', 'Status')->setChoices(Data::TAB_STATUS_FORM)->setRequired(false);
        yield TextField::new('corpsgrade', 'Corps / grade')->hideOnIndex()->setRequired(false);
        yield TextField::new('cnu', 'CNU')->hideOnIndex()->setRequired(false);
        yield TextField::new('disciplinehceres', 'Discipline HCERES')->hideOnIndex()->setRequired(false);
        yield DateField::new('datenomination', 'Date de nomination')->hideOnIndex();
        yield BooleanField::new('hdr', 'HDR ?');
        yield AssociationField::new('departementMembre', 'Département')->hideOnIndex()->setRequired(false);
        yield BooleanField::new('membreAssocie', 'Membre associé ?')->hideOnIndex();
        yield BooleanField::new('membreConseilLabo', 'Membre du conseil de labo ?')->hideOnIndex();
        yield BooleanField::new('ancienMembresCrestic', 'Ancien membre ?');
        yield DateField::new('dateDepart', 'Fin d\'activité au CReSTIC');

        yield FormField::addTab('Localisation');
        yield TextField::new('site', 'Site');
        yield TextField::new('batiment', 'Bâtiment')->hideOnIndex()->setRequired(false);
        yield TextField::new('etage', 'Étage')->hideOnIndex()->setRequired(false);
        yield TextField::new('bureau', 'Bureau')->hideOnIndex()->setRequired(false);

        $texts = [
            'cv' => 'CV', 'themes' => 'Thèmes de recherche',
            'responsabilitesScientifiques' => 'Responsabilités scientifiques',
            'responsabilitesAdministratives' => 'Responsabilités administratives',
            'responsabiliteFonction' => 'Responsabilité / fonction',
            'enseignements' => 'Enseignements', 'evaluation' => 'Évaluation',
            'editorial' => 'Activités éditoriales', 'valorisation' => 'Valorisation',
            'vulgarisation' => 'Vulgarisation', 'international' => 'International',
        ];

        foreach (['' => 'Profil (FR)', 'En' => 'Profil (EN)'] as $suffix => $label) {
            yield FormField::addTab($label)->hideOnIndex();
            foreach ($texts as $prop => $title) {
                yield TextareaField::new($prop.$suffix, $title.('En' === $suffix ? ' (EN)' : ''))
                    ->hideOnIndex()
                    ->setRequired(false);
            }
        }

        if ($this->isGranted('ROLE_ADMINISTRATEUR')) {
            yield FormField::addTab('Droits');
            yield ChoiceField::new('roles', 'Rôles')->setChoices(Data::TAB_ROLES_FORM)
                ->allowMultipleChoices()
                ->renderExpanded();
        }
    }
}
