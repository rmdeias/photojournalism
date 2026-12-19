<?php

namespace App\EventListener;

use App\Service\FileDeletionService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PostRemoveEventArgs;
use Doctrine\ORM\Events;

#[AsDoctrineListener(event: Events::postRemove)]
readonly class FileDeletionListener
{
    public function __construct(
        private FileDeletionService $fileDeletionService
    ) {
    }

    public function postRemove(PostRemoveEventArgs $args): void
    {
        $entity = $args->getObject();

        $this->fileDeletionService->deleteFiles($entity);
    }
}
