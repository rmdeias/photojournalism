<?php

namespace App\Controller\Admin;

use App\Entity\AcademicResearch;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FileField;
use Symfony\Component\Validator\Constraints\File;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;

class AcademicResearchCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return AcademicResearch::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title', 'Titre')
            ->setColumns(12);

        yield FileField::new('document', 'Document PDF')
            ->setUploadDir('public/uploads/research/')
            ->setBasePath('uploads/research/')
            ->setUploadedFileNamePattern('[uuid].[extension]')
            ->setFileConstraints(
                new File([
                    'maxSize' => '20M',
                    'mimeTypes' => ['application/pdf'],
                    'mimeTypesMessage' => 'Veuillez sélectionner un fichier PDF valide.',
                ])
            )
            ->setFormTypeOption(
                'required',
                $pageName === Crud::PAGE_NEW
            )
            ->setColumns(12);
    }
}
