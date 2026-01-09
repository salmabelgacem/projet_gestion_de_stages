<?php

namespace App\Controller;

use App\Entity\Stage;
use App\Entity\Department;
use App\Entity\Encadrant;
use App\Entity\DemandeStage;
use App\Repository\StageRepository;
use App\Repository\DepartmentRepository;
use App\Repository\EncadrantRepository;
use App\Repository\DemandeStageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/dashboard', name: 'app_admin_dashboard')]
    public function dashboard(StageRepository $stageRepository, DemandeStageRepository $demandeRepository, DepartmentRepository $departmentRepository): Response
    {
        $stages = $stageRepository->findAll();
        $demandes = $demandeRepository->findAll();
        $departments = $departmentRepository->findAll();

        $stats = [
            'total_stages' => count($stages),
            'total_demandes' => count($demandes),
            'total_departements' => count($departments),
            'demandes_en_attente' => count(array_filter($demandes, fn($d) => $d->getStatut() === 'en_attente')),
            'demandes_acceptees' => count(array_filter($demandes, fn($d) => $d->getStatut() === 'acceptée')),
            'demandes_refusees' => count(array_filter($demandes, fn($d) => $d->getStatut() === 'refusée')),
            'taux_acceptation' => count($demandes) > 0 ? round((count(array_filter($demandes, fn($d) => $d->getStatut() === 'acceptée')) / count($demandes)) * 100, 1) : 0,
        ];

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
            'recent_demandes' => array_slice($demandes, 0, 5),
        ]);
    }

    #[Route('/stages', name: 'app_admin_stages')]
    public function listStages(StageRepository $stageRepository): Response
    {
        $stages = $stageRepository->findAll();
        
        return $this->render('admin/stages.html.twig', [
            'stages' => $stages,
        ]);
    }

    #[Route('/stage/new', name: 'app_admin_stage_new', methods: ['GET', 'POST'])]
    public function newStage(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $stage = new Stage();
            $stage->setTitre($request->request->get('titre'));
            $stage->setType($request->request->get('type'));
            $stage->setDescription($request->request->get('description'));
            $stage->setDuree($request->request->get('duree'));
            
            $department = $em->getRepository(Department::class)->find($request->request->get('departement'));
            $stage->setDepartement($department);
            
            $em->persist($stage);
            $em->flush();

            $this->addFlash('success', 'Stage créé avec succès!');
            return $this->redirectToRoute('app_admin_stages');
        }

        $departments = $em->getRepository(Department::class)->findAll();
        
        return $this->render('admin/stage_new.html.twig', [
            'departments' => $departments,
        ]);
    }

    #[Route('/stage/{id}/edit', name: 'app_admin_stage_edit', methods: ['GET', 'POST'])]
    public function editStage(Stage $stage, Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $stage->setTitre($request->request->get('titre'));
            $stage->setType($request->request->get('type'));
            $stage->setDescription($request->request->get('description'));
            $stage->setDuree($request->request->get('duree'));
            
            $department = $em->getRepository(Department::class)->find($request->request->get('departement'));
            $stage->setDepartement($department);
            
            $em->flush();

            $this->addFlash('success', 'Stage modifié avec succès!');
            return $this->redirectToRoute('app_admin_stages');
        }

        $departments = $em->getRepository(Department::class)->findAll();
        
        return $this->render('admin/stage_edit.html.twig', [
            'stage' => $stage,
            'departments' => $departments,
        ]);
    }

    #[Route('/stage/{id}/delete', name: 'app_admin_stage_delete', methods: ['POST'])]
    public function deleteStage(Stage $stage, EntityManagerInterface $em): Response
    {
        $em->remove($stage);
        $em->flush();

        $this->addFlash('success', 'Stage supprimé avec succès!');
        return $this->redirectToRoute('app_admin_stages');
    }

    #[Route('/departements', name: 'app_admin_departements')]
    public function listDepartments(DepartmentRepository $departmentRepository): Response
    {
        $departments = $departmentRepository->findAll();
        
        return $this->render('admin/departments.html.twig', [
            'departments' => $departments,
        ]);
    }

    #[Route('/departement/new', name: 'app_admin_department_new', methods: ['GET', 'POST'])]
    public function newDepartment(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $department = new Department();
            $department->setNom($request->request->get('nom'));
            $department->setDescription($request->request->get('description'));
            
            $em->persist($department);
            $em->flush();

            $this->addFlash('success', 'Département créé avec succès!');
            return $this->redirectToRoute('app_admin_departements');
        }

        return $this->render('admin/department_new.html.twig');
    }

    #[Route('/departement/{id}/edit', name: 'app_admin_department_edit', methods: ['GET', 'POST'])]
    public function editDepartment(Department $department, Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $department->setNom($request->request->get('nom'));
            $department->setDescription($request->request->get('description'));
            
            $em->flush();

            $this->addFlash('success', 'Département modifié avec succès!');
            return $this->redirectToRoute('app_admin_departements');
        }

        return $this->render('admin/department_edit.html.twig', [
            'department' => $department,
        ]);
    }

    #[Route('/departement/{id}/delete', name: 'app_admin_department_delete', methods: ['POST'])]
    public function deleteDepartment(Department $department, EntityManagerInterface $em): Response
    {
        if (count($department->getStages()) > 0) {
            $this->addFlash('error', 'Impossible de supprimer ce département car il contient des stages.');
            return $this->redirectToRoute('app_admin_departements');
        }

        $em->remove($department);
        $em->flush();

        $this->addFlash('success', 'Département supprimé avec succès!');
        return $this->redirectToRoute('app_admin_departements');
    }

    #[Route('/demandes', name: 'app_admin_demandes')]
    public function listDemandes(DemandeStageRepository $demandeRepository): Response
    {
        $demandes = $demandeRepository->findAll();
        
        return $this->render('admin/demandes.html.twig', [
            'demandes' => $demandes,
        ]);
    }

    #[Route('/demande/{id}', name: 'app_admin_demande_show', methods: ['GET'])]
    public function showDemande(DemandeStage $demande): Response
    {
        return $this->render('admin/demande_show.html.twig', [
            'demande' => $demande,
        ]);
    }

    #[Route('/demande/{id}/statut', name: 'app_admin_demande_statut', methods: ['POST'])]
    public function updateDemandeStatut(DemandeStage $demande, Request $request, EntityManagerInterface $em): Response
    {
        $nouveauStatut = $request->request->get('statut');
        
        if (in_array($nouveauStatut, ['en_attente', 'acceptée', 'refusée'])) {
            $demande->setStatut($nouveauStatut);
            $em->flush();
            
            $this->addFlash('success', 'Statut de la demande mis à jour avec succès!');
        } else {
            $this->addFlash('error', 'Statut invalide.');
        }

        return $this->redirectToRoute('app_admin_demandes');
    }

    #[Route('/demande/{id}/download/cv', name: 'app_admin_demande_download_cv', methods: ['GET'])]
    public function downloadCv(DemandeStage $demande): Response
    {
        if (!$demande->getCv()) {
            $this->addFlash('error', 'CV non disponible.');
            return $this->redirectToRoute('app_admin_demandes');
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/public/' . $demande->getCv();
        
        if (!file_exists($filePath)) {
            $this->addFlash('error', 'Fichier CV introuvable.');
            return $this->redirectToRoute('app_admin_demandes');
        }

        $response = new BinaryFileResponse($filePath);
        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            'CV_' . $demande->getEtudiant()->getNom() . '_' . $demande->getEtudiant()->getPrenom() . '.' . pathinfo($filePath, PATHINFO_EXTENSION)
        );

        return $response;
    }

    #[Route('/demande/{id}/download/lettre', name: 'app_admin_demande_download_lettre', methods: ['GET'])]
    public function downloadLettre(DemandeStage $demande): Response
    {
        if (!$demande->getLettreMotivation()) {
            $this->addFlash('error', 'Lettre de motivation non disponible.');
            return $this->redirectToRoute('app_admin_demandes');
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/public/' . $demande->getLettreMotivation();
        
        if (!file_exists($filePath)) {
            $this->addFlash('error', 'Fichier lettre de motivation introuvable.');
            return $this->redirectToRoute('app_admin_demandes');
        }

        $response = new BinaryFileResponse($filePath);
        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            'Lettre_Motivation_' . $demande->getEtudiant()->getNom() . '_' . $demande->getEtudiant()->getPrenom() . '.' . pathinfo($filePath, PATHINFO_EXTENSION)
        );

        return $response;
    }

    #[Route('/encadrants', name: 'app_admin_encadrants')]
    public function listEncadrants(EncadrantRepository $encadrantRepository): Response
    {
        $encadrants = $encadrantRepository->findAll();
        
        return $this->render('admin/encadrants.html.twig', [
            'encadrants' => $encadrants,
        ]);
    }

    #[Route('/encadrant/new', name: 'app_admin_encadrant_new', methods: ['GET', 'POST'])]
    public function newEncadrant(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $encadrant = new Encadrant();
            $encadrant->setNom($request->request->get('nom'));
            $encadrant->setEmail($request->request->get('email'));
            $encadrant->setSpecialite($request->request->get('specialite'));
            
            $em->persist($encadrant);
            $em->flush();

            $this->addFlash('success', 'Encadrant créé avec succès!');
            return $this->redirectToRoute('app_admin_encadrants');
        }

        return $this->render('admin/encadrant_new.html.twig');
    }
}
