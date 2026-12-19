<?php

namespace App\Entity;

use App\Repository\ThemePhotoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ThemePhotoRepository::class)]
class ThemePhoto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 255)]
    private ?string $cover = null;

    /**
     * @var Collection<int, PhotoJournalism>
     */
    #[ORM\OneToMany(targetEntity: PhotoJournalism::class, mappedBy: 'themePhoto',cascade: ['remove'], orphanRemoval: true)]
    private Collection $photo;

    public function __construct()
    {
        $this->photo = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getCover(): ?string
    {
        return $this->cover;
    }

    public function setCover(string $cover): static
    {
        $this->cover = $cover;

        return $this;
    }

    /**
     * @return Collection<int, PhotoJournalism>
     */
    public function getPhoto(): Collection
    {
        return $this->photo;
    }

    public function addPhoto(PhotoJournalism $photo): static
    {
        if (!$this->photo->contains($photo)) {
            $this->photo->add($photo);
            $photo->setThemePhoto($this);
        }

        return $this;
    }

    public function removePhoto(PhotoJournalism $photo): static
    {
        if ($this->photo->removeElement($photo)) {
            // set the owning side to null (unless already changed)
            if ($photo->getThemePhoto() === $this) {
                $photo->setThemePhoto(null);
            }
        }

        return $this;
    }
    public function __toString(): string
    {
        return $this->getTitle() ?? '';
    }
}
