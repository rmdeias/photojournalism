<?php

namespace App\Entity;

use App\Repository\PhotoJournalismRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PhotoJournalismRepository::class)]
class PhotoJournalism
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $illustration = null;

    #[ORM\ManyToOne(inversedBy: 'photo')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ThemePhoto $themePhoto = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $position = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIllustration(): ?string
    {
        return $this->illustration;
    }

    public function setIllustration(string $illustration): static
    {
        $this->illustration = $illustration;

        return $this;
    }

    public function getThemePhoto(): ?ThemePhoto
    {
        return $this->themePhoto;
    }

    public function setThemePhoto(?ThemePhoto $themePhoto): static
    {
        $this->themePhoto = $themePhoto;

        return $this;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }
}
