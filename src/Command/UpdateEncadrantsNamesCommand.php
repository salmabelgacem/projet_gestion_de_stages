<?php

namespace App\Command;

use App\Repository\EncadrantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:update-encadrants-names',
    description: 'Met à jour les noms des encadrants avec des noms arabes',
)]
class UpdateEncadrantsNamesCommand extends Command
{
    private EntityManagerInterface $entityManager;
    private EncadrantRepository $encadrantRepository;

    public function __construct(EntityManagerInterface $entityManager, EncadrantRepository $encadrantRepository)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
        $this->encadrantRepository = $encadrantRepository;
    }

    protected function configure(): void
    {
        $this->setDescription('Met à jour les noms des encadrants avec des noms arabes');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $nomsArabes = [
            'Ramzi Ghazouani',
            'Ahmed Benali',
            'Fatima Alami',
            'Mohamed El Amrani',
            'Aicha Bensaid',
            'Youssef Alaoui',
            'Nadia Tazi',
            'Karim Idrissi'
        ];

        $encadrants = $this->encadrantRepository->findAll();
        
        if (empty($encadrants)) {
            $io->warning('Aucun encadrant trouvé dans la base de données.');
            return Command::FAILURE;
        }

        $io->title('Mise à jour des noms des encadrants');
        $io->progressStart(count($encadrants));

        $updated = 0;
        foreach ($encadrants as $index => $encadrant) {
            $nouveauNom = $nomsArabes[$index % count($nomsArabes)];
            
            if ($encadrant->getNom() !== $nouveauNom) {
                $ancienNom = $encadrant->getNom();
                $encadrant->setNom($nouveauNom);
                $this->entityManager->persist($encadrant);
                $updated++;
                
                $io->progressAdvance();
                $io->writeln(sprintf("\n  ✓ %s → %s", $ancienNom, $nouveauNom));
            } else {
                $io->progressAdvance();
            }
        }

        $this->entityManager->flush();
        $io->progressFinish();

        $io->success(sprintf('Mise à jour terminée : %d encadrant(s) mis à jour.', $updated));

        return Command::SUCCESS;
    }
}
