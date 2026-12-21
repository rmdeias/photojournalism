<?php

namespace App\Controller\Admin;

use App\Entity\VideoContent;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;

class VideoContentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return VideoContent::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title', 'Titre')
            ->setColumns(12);

        yield TextEditorField::new('description', 'Description')
            ->setColumns(12)
            ->setRequired(false);

        yield ChoiceField::new('type', 'Plateforme')
            ->setChoices([
                'YouTube' => 'youtube',
                'Instagram' => 'instagram',
            ])
            ->renderExpanded(false)
            ->setColumns(6);

        yield TextareaField::new('iframe', 'Code iframe')
            ->setColumns(12)
            ->setHelp('Collez ici le code iframe fourni par YouTube ou Instagram.');
    }
}
