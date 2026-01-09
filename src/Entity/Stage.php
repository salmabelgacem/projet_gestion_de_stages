<?php

namespace App\Entity;

use App\Repository\StageRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StageRepository::class)]
class Stage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 100)]
    private ?string $type = null;

    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    #[ORM\Column(type: 'integer')]
    private ?int $duree = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = 'actif';

    #[ORM\ManyToOne(inversedBy: 'stages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Department $departement = null;

    #[ORM\ManyToOne(inversedBy: 'stages')]
    private ?Encadrant $encadrant = null;

    #[ORM\OneToMany(mappedBy: 'stage', targetEntity: DemandeStage::class, orphanRemoval: true)]
    private Collection $demandeStages;

    #[ORM\OneToMany(mappedBy: 'stage', targetEntity: Document::class, orphanRemoval: true)]
    private Collection $documents;

    public function __construct()
    {
        $this->demandeStages = new ArrayCollection();
        $this->documents = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): static
    {
        $this->duree = $duree;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getDepartement(): ?Department
    {
        return $this->departement;
    }

    public function setDepartement(?Department $departement): static
    {
        $this->departement = $departement;
        return $this;
    }

    public function getEncadrant(): ?Encadrant
    {
        return $this->encadrant;
    }

    public function setEncadrant(?Encadrant $encadrant): static
    {
        $this->encadrant = $encadrant;
        return $this;
    }

    public function publier(): static
    {
        $this->statut = 'actif';
        return $this;
    }

    public function archiver(): static
    {
        $this->statut = 'archivé';
        return $this;
    }

    public function getDemandeStages(): Collection
    {
        return $this->demandeStages;
    }

    public function addDemandeStage(DemandeStage $demandeStage): static
    {
        if (!$this->demandeStages->contains($demandeStage)) {
            $this->demandeStages->add($demandeStage);
            $demandeStage->setStage($this);
        }
        return $this;
    }

    public function removeDemandeStage(DemandeStage $demandeStage): static
    {
        if ($this->demandeStages->removeElement($demandeStage)) {
            if ($demandeStage->getStage() === $this) {
                $demandeStage->setStage(null);
            }
        }
        return $this;
    }

    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    public function addDocument(Document $document): static
    {
        if (!$this->documents->contains($document)) {
            $this->documents->add($document);
            $document->setStage($this);
        }
        return $this;
    }

    public function removeDocument(Document $document): static
    {
        if ($this->documents->removeElement($document)) {
            if ($document->getStage() === $this) {
                $document->setStage(null);
            }
        }
        return $this;
    }
}

