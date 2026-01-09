<?php

namespace App\Entity;

use App\Repository\DemandeStageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeStageRepository::class)]
class DemandeStage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Student::class, inversedBy: 'demandeStages')]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?Student $etudiant = null;

    #[ORM\ManyToOne(targetEntity: Stage::class, inversedBy: 'demandeStages')]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?Stage $stage = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $statut = 'en_attente';

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateDemande = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $cv = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $lettreMotivation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEtudiant(): ?Student
    {
        return $this->etudiant;
    }

    public function setEtudiant(?Student $etudiant): static
    {
        $this->etudiant = $etudiant;
        return $this;
    }

    public function getStage(): ?Stage
    {
        return $this->stage;
    }

    public function setStage(?Stage $stage): static
    {
        $this->stage = $stage;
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

    public function getDateDemande(): ?\DateTimeInterface
    {
        return $this->dateDemande;
    }

    public function setDateDemande(\DateTimeInterface $dateDemande): static
    {
        $this->dateDemande = $dateDemande;
        return $this;
    }

    public function changerStatut(string $nouveauStatut): static
    {
        $this->statut = $nouveauStatut;
        return $this;
    }

    public function getCv(): ?string
    {
        return $this->cv;
    }

    public function setCv(?string $cv): static
    {
        $this->cv = $cv;
        return $this;
    }

    public function getLettreMotivation(): ?string
    {
        return $this->lettreMotivation;
    }

    public function setLettreMotivation(?string $lettreMotivation): static
    {
        $this->lettreMotivation = $lettreMotivation;
        return $this;
    }
}
