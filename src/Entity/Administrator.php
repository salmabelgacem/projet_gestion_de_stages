<?php

namespace App\Entity;

use App\Repository\AdministratorRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdministratorRepository::class)]
class Administrator extends User
{
    public function __construct()
    {
        // Définit le rôle administrateur
        $this->setRoles(['ROLE_ADMIN']);
    }

    // Méthodes pour gérer les stages
    public function gererStages(): void
    {
        // Logique à implémenter si nécessaire
    }

    // Méthodes pour gérer les départements
    public function gererDepartements(): void 
    {
        // Logique à implémenter si nécessaire
    }

    // Méthodes pour gérer les demandes de stage
    public function gererDemandes(): void
    {
        // Logique à implémenter si nécessaire
    }
}
