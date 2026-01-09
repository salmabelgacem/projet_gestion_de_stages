<?php

namespace App\Entity;

use App\Repository\StudentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StudentRepository::class)]
class Student extends User
{
    #[ORM\Column(length: 255)]
    private ?string $specialite = null;

    #[ORM\Column(length: 20)]
    private ?string $telephone = null;

    #[ORM\OneToMany(mappedBy: 'etudiant', targetEntity: DemandeStage::class, orphanRemoval: true)]
    private Collection $demandeStages;

    public function __construct()
    {
        parent::__construct();
        $this->demandeStages = new ArrayCollection();
        $this->setRoles(['ROLE_STUDENT']);
    }

    public function getSpecialite(): ?string
    {
        return $this->specialite;
    }

    public function setSpecialite(string $specialite): static
    {
        $this->specialite = $specialite;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function postulerStage(Stage $stage): DemandeStage
    {
        $demande = new DemandeStage();
        $demande->setEtudiant($this);
        $demande->setStage($stage);
        $demande->setStatut('en_attente');
        $demande->setDateDemande(new \DateTime());

        $this->demandeStages->add($demande);

        return $demande;
    }

    public function consulterCandidatures(): Collection
    {
        return $this->demandeStages;
    }

    public function addDemandeStage(DemandeStage $demandeStage): static
    {
        if (!$this->demandeStages->contains($demandeStage)) {
            $this->demandeStages->add($demandeStage);
            $demandeStage->setEtudiant($this);
        }
        return $this;
    }

    public function removeDemandeStage(DemandeStage $demandeStage): static
    {
        if ($this->demandeStages->removeElement($demandeStage)) {
            if ($demandeStage->getEtudiant() === $this) {
                $demandeStage->setEtudiant(null);
            }
        }
        return $this;
    }

    public function getDemandeStages(): Collection
    {
        return $this->demandeStages;
    }
}
