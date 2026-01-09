<?php

namespace App\Controller;

use App\Entity\Stage;
use App\Entity\DemandeStage;
use App\Repository\StageRepository;
use App\Repository\DemandeStageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/student')]
#[IsGranted('ROLE_STUDENT')]
class StudentController extends AbstractController
{
    #[Route('/dashboard', name: 'app_student_dashboard')]
    public function dashboard(DemandeStageRepository $demandeRepository): Response
    {
        $user = $this->getUser();
        $mesCandidatures = $demandeRepository->findBy(['etudiant' => $user]);
        
        $stats = [
            'total' => count($mesCandidatures),
            'en_attente' => count(array_filter($mesCandidatures, fn($d) => $d->getStatut() === 'en_attente')),
            'acceptees' => count(array_filter($mesCandidatures, fn($d) => $d->getStatut() === 'acceptée')),
            'refusees' => count(array_filter($mesCandidatures, fn($d) => $d->getStatut() === 'refusée')),
        ];

        return $this->render('student/dashboard.html.twig', [
            'candidatures' => $mesCandidatures,
            'stats' => $stats,
        ]);
    }

    #[Route('/stages', name: 'app_student_stages')]
    public function listStages(StageRepository $stageRepository, Request $request): Response
    {
        $departement = $request->query->get('departement');
        $type = $request->query->get('type');
        $search = $request->query->get('search');

        $queryBuilder = $stageRepository->createQueryBuilder('s')
            ->where('s.statut = :statut')
            ->setParameter('statut', 'actif')
            ->leftJoin('s.departement', 'd')
            ->addSelect('d');

        if ($departement) {
            $queryBuilder->andWhere('d.nom = :departement')
                         ->setParameter('departement', $departement);
        }

        if ($type) {
            $queryBuilder->andWhere('s.type = :type')
                         ->setParameter('type', $type);
        }

        if ($search) {
            $queryBuilder->andWhere('s.titre LIKE :search OR s.description LIKE :search')
                         ->setParameter('search', '%' . $search . '%');
        }

        $stages = $queryBuilder->getQuery()->getResult();

        $departements = $stageRepository->createQueryBuilder('s')
            ->select('DISTINCT d.nom')
            ->leftJoin('s.departement', 'd')
            ->where('s.statut = :statut')
            ->setParameter('statut', 'actif')
            ->getQuery()
            ->getResult();

        return $this->render('student/stages.html.twig', [
            'stages' => $stages,
            'departements' => array_column($departements, 'nom'),
            'filters' => [
                'departement' => $departement,
                'type' => $type,
                'search' => $search,
            ],
        ]);
    }

    #[Route('/stage/{id}', name: 'app_student_stage_show')]
    public function showStage(Stage $stage): Response
    {
        return $this->render('student/stage_show.html.twig', [
            'stage' => $stage,
        ]);
    }

    #[Route('/stage/{id}/postuler', name: 'app_student_stage_apply', methods: ['POST'])]
    public function applyToStage(
        Stage $stage, 
        Request $request,
        EntityManagerInterface $em, 
        DemandeStageRepository $demandeRepository,
        SluggerInterface $slugger
    ): Response {
        $user = $this->getUser();
        
        $existingApplication = $demandeRepository->findOneBy([
            'etudiant' => $user,
            'stage' => $stage
        ]);

        if ($existingApplication) {
            $this->addFlash('error', 'Vous avez déjà postulé à ce stage.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        $demande = new DemandeStage();
        $demande->setEtudiant($user);
        $demande->setStage($stage);
        $demande->setStatut('en_attente');
        $demande->setDateDemande(new \DateTime());

        // Validation des fichiers requis
        $cvFile = $request->files->get('cv');
        $lettreFile = $request->files->get('lettre_motivation');

        if (!$cvFile || !($cvFile instanceof UploadedFile)) {
            $this->addFlash('error', 'Le CV est requis pour postuler.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        if (!$lettreFile || !($lettreFile instanceof UploadedFile)) {
            $this->addFlash('error', 'La lettre de motivation est requise pour postuler.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        // Validation de la taille des fichiers (5MB max)
        $maxSize = 5 * 1024 * 1024; // 5MB en bytes
        if ($cvFile->getSize() > $maxSize) {
            $this->addFlash('error', 'Le CV ne doit pas dépasser 5MB.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        if ($lettreFile->getSize() > $maxSize) {
            $this->addFlash('error', 'La lettre de motivation ne doit pas dépasser 5MB.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        // Validation des types de fichiers
        $allowedMimeTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!in_array($cvFile->getMimeType(), $allowedMimeTypes)) {
            $this->addFlash('error', 'Le CV doit être au format PDF, DOC ou DOCX.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        if (!in_array($lettreFile->getMimeType(), $allowedMimeTypes)) {
            $this->addFlash('error', 'La lettre de motivation doit être au format PDF, DOC ou DOCX.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        // Gestion de l'upload du CV
        $originalFilename = pathinfo($cvFile->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $slugger->slug($originalFilename);
        $newFilename = $safeFilename . '-' . uniqid() . '.' . $cvFile->guessExtension();
        
        try {
            $cvFile->move(
                $this->getParameter('kernel.project_dir') . '/public/uploads/cv',
                $newFilename
            );
            $demande->setCv('uploads/cv/' . $newFilename);
        } catch (FileException $e) {
            $this->addFlash('error', 'Erreur lors de l\'upload du CV.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        // Gestion de l'upload de la lettre de motivation
        $originalFilename = pathinfo($lettreFile->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $slugger->slug($originalFilename);
        $newFilename = $safeFilename . '-' . uniqid() . '.' . $lettreFile->guessExtension();
        
        try {
            $lettreFile->move(
                $this->getParameter('kernel.project_dir') . '/public/uploads/lettres',
                $newFilename
            );
            $demande->setLettreMotivation('uploads/lettres/' . $newFilename);
        } catch (FileException $e) {
            $this->addFlash('error', 'Erreur lors de l\'upload de la lettre de motivation.');
            return $this->redirectToRoute('app_student_stage_show', ['id' => $stage->getId()]);
        }

        $em->persist($demande);
        $em->flush();

        $this->addFlash('success', 'Votre candidature a été soumise avec succès!');
        return $this->redirectToRoute('app_student_dashboard');
    }

    #[Route('/candidature/{id}/annuler', name: 'app_student_candidature_cancel', methods: ['POST'])]
    public function cancelCandidature(DemandeStage $demande, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        
        if ($demande->getEtudiant() !== $user || $demande->getStatut() !== 'en_attente') {
            $this->addFlash('error', 'Impossible d\'annuler cette candidature.');
            return $this->redirectToRoute('app_student_dashboard');
        }

        $em->remove($demande);
        $em->flush();

        $this->addFlash('success', 'Votre candidature a été annulée.');
        return $this->redirectToRoute('app_student_dashboard');
    }
}
