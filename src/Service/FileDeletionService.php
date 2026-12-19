<?php

namespace App\Service;

use App\Entity\AcademicResearch;
use App\Entity\PhotoJournalism;
use App\Entity\ThemePhoto;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class FileDeletionService
{
    private array $fileMappings = [
        AcademicResearch::class => [
            'document' => 'public/uploads/research',
        ],
        ThemePhoto::class => [
            'cover' => 'public/uploads/themes',
        ],
        PhotoJournalism::class => [
            'illustration' => 'public/uploads/photos',
        ],
    ];

    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir
    ) {
    }

    public function deleteFiles(object $entity): void
    {
        foreach ($this->fileMappings as $entityClass => $mappings) {
            if (!$entity instanceof $entityClass) {
                continue;
            }

            foreach ($mappings as $property => $directory) {
                $getter = 'get' . ucfirst($property);

                if (!method_exists($entity, $getter)) {
                    continue;
                }

                $filename = $entity->$getter();

                if (empty($filename)) {
                    continue;
                }

                $filename = basename($filename);

                $filePath = $this->projectDir
                    . '/'
                    . $directory
                    . '/'
                    . $filename;

                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }

            break;
        }
    }
}
