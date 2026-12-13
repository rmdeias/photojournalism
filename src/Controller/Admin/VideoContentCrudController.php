<?php

namespace App\Controller\Admin;

use App\Entity\VideoContent;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class VideoContentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return VideoContent::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextEditorField::new('description', 'Description')
            ->setColumns(12)
            ->setRequired(false);

        yield TextField::new('iframe', 'URL ou code iframe')
            ->setColumns(12)
            ->setHelp('Collez ici le code iframe ou l’URL d’intégration de votre vidéo.');
    }
}
