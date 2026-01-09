<?php

namespace App\Command;

use App\Repository\StageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:update-stages-descriptions',
    description: 'Met à jour les descriptions des stages avec des descriptions améliorées et détaillées',
)]
class UpdateStagesDescriptionsCommand extends Command
{
    private EntityManagerInterface $entityManager;
    private StageRepository $stageRepository;

    public function __construct(EntityManagerInterface $entityManager, StageRepository $stageRepository)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
        $this->stageRepository = $stageRepository;
    }

    protected function configure(): void
    {
        $this->setDescription('Met à jour les descriptions des stages avec des descriptions améliorées et détaillées');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $descriptionsMap = [
            'Développeur Web Full Stack' => "**Missions principales :**
• Développer des applications web modernes et performantes en utilisant React pour le frontend et Symfony pour le backend
• Participer à la conception et à l'architecture de solutions web scalables
• Implémenter des API RESTful pour la communication entre frontend et backend
• Collaborer avec l'équipe UX/UI pour créer des interfaces utilisateur intuitives et responsives
• Optimiser les performances des applications et assurer leur sécurité
• Participer aux code reviews et aux réunions d'équipe

**Compétences requises :**
• Maîtrise de JavaScript (ES6+), React, HTML5, CSS3
• Connaissance de PHP et du framework Symfony
• Expérience avec les bases de données (MySQL, PostgreSQL)
• Compréhension des concepts REST, GraphQL
• Connaissance de Git et des méthodologies Agile
• Bonne compréhension des principes de sécurité web

**Technologies utilisées :**
React, Symfony, Node.js, MySQL, Docker, Git, API REST, JWT, Webpack

**Objectifs du stage :**
Ce stage vous permettra de maîtriser le développement full stack, de travailler sur des projets concrets et de développer vos compétences en développement web moderne. Vous serez encadré par des développeurs expérimentés et participerez à des projets innovants.",
            
            'Marketing Digital' => "**Missions principales :**
• Concevoir et gérer des campagnes marketing sur les réseaux sociaux (Facebook, Instagram, LinkedIn, Twitter)
• Créer et planifier du contenu engageant pour les différentes plateformes
• Analyser les performances des campagnes et proposer des optimisations
• Gérer la communauté en ligne et répondre aux interactions des utilisateurs
• Participer à la stratégie de communication digitale de l'entreprise
• Suivre les tendances du marketing digital et proposer des innovations

**Compétences requises :**
• Excellente maîtrise des réseaux sociaux et de leurs spécificités
• Connaissance des outils de gestion de contenu (Hootsuite, Buffer, etc.)
• Capacité à créer du contenu visuel attractif (Canva, Photoshop)
• Compréhension des métriques et KPIs du marketing digital
• Bonne rédaction et créativité
• Sens de l'analyse et de la stratégie

**Outils utilisés :**
Google Analytics, Facebook Ads Manager, Instagram Business, LinkedIn Ads, Canva, Adobe Creative Suite, Hootsuite

**Objectifs du stage :**
Ce stage vous permettra d'acquérir une expérience concrète en marketing digital, de développer votre créativité et votre sens stratégique. Vous travaillerez sur des campagnes réelles et verrez l'impact direct de vos actions.",
            
            'Analyste Financier' => "**Missions principales :**
• Analyser les performances financières de l'entreprise et préparer des rapports détaillés
• Élaborer des prévisions budgétaires et des projections financières
• Participer à l'analyse de la rentabilité des projets et des investissements
• Suivre les indicateurs financiers clés (KPI) et identifier les tendances
• Assister dans la préparation des états financiers et des tableaux de bord
• Collaborer avec les différents départements pour collecter les données financières

**Compétences requises :**
• Solides connaissances en finance d'entreprise et comptabilité
• Maîtrise d'Excel avancé (formules complexes, tableaux croisés dynamiques)
• Connaissance des outils d'analyse financière (Power BI, Tableau)
• Capacité d'analyse et de synthèse
• Rigueur et précision dans le traitement des données
• Bonne compréhension des principes comptables

**Outils utilisés :**
Excel, Power BI, SAP, Oracle Financials, SQL, Python (pandas, numpy)

**Objectifs du stage :**
Ce stage vous permettra de développer vos compétences en analyse financière, de comprendre le fonctionnement financier d'une entreprise et d'acquérir une expérience précieuse dans le domaine de la finance d'entreprise.",
            
            'Chef de Projet IT' => "**Missions principales :**
• Coordonner les équipes de développement et assurer le suivi des projets IT
• Planifier les sprints et gérer le backlog des projets
• Organiser et animer les réunions d'équipe (daily standup, rétrospectives)
• Assurer la communication entre les différentes parties prenantes (développeurs, clients, management)
• Identifier et gérer les risques projet
• Suivre l'avancement des projets et rendre compte à la direction
• Participer à l'amélioration continue des processus de développement

**Compétences requises :**
• Connaissance des méthodologies Agile (Scrum, Kanban)
• Maîtrise des outils de gestion de projet (Jira, Trello, Asana)
• Excellentes compétences en communication et leadership
• Capacité à gérer les priorités et les deadlines
• Compréhension des enjeux techniques (sans être nécessairement développeur)
• Sens de l'organisation et de la planification

**Outils utilisés :**
Jira, Confluence, Trello, Microsoft Project, Slack, Git, Miro

**Objectifs du stage :**
Ce stage vous permettra d'acquérir une expérience concrète en gestion de projet IT, de développer vos compétences en leadership et en communication, et de comprendre les enjeux de la gestion de projets technologiques.",
            
            'Data Analyst' => "**Missions principales :**
• Collecter, nettoyer et analyser de grandes quantités de données
• Créer des tableaux de bord interactifs et des visualisations de données
• Identifier des tendances, des patterns et des insights à partir des données
• Préparer des rapports d'analyse pour la direction et les équipes métier
• Participer à la définition des indicateurs de performance (KPI)
• Collaborer avec les équipes pour comprendre leurs besoins en données
• Automatiser les processus d'extraction et de traitement de données

**Compétences requises :**
• Maîtrise de SQL pour l'extraction de données
• Connaissance de Python ou R pour l'analyse de données
• Expérience avec les outils de visualisation (Power BI, Tableau, Qlik)
• Compréhension des statistiques et de l'analyse de données
• Capacité à transformer des données complexes en insights actionnables
• Rigueur et attention aux détails

**Outils utilisés :**
Python (pandas, numpy, matplotlib), SQL, Power BI, Tableau, Excel, Jupyter Notebook, Git

**Objectifs du stage :**
Ce stage vous permettra de maîtriser les techniques d'analyse de données, de travailler avec de vrais datasets et de développer votre capacité à extraire des insights précieux pour l'entreprise.",
            
            'Community Manager' => "**Missions principales :**
• Gérer la présence de l'entreprise sur les réseaux sociaux (Facebook, Instagram, LinkedIn, Twitter, TikTok)
• Créer et publier du contenu engageant (posts, stories, reels, vidéos)
• Animer la communauté en ligne et répondre aux commentaires et messages
• Organiser des événements en ligne (webinaires, lives, concours)
• Suivre l'e-réputation de l'entreprise et gérer les situations de crise
• Analyser les performances du contenu et ajuster la stratégie
• Collaborer avec les influenceurs et les partenaires

**Compétences requises :**
• Excellente maîtrise des réseaux sociaux et de leurs codes
• Créativité et sens de l'écriture pour créer du contenu engageant
• Connaissance des outils de création de contenu (Canva, Adobe Creative Suite)
• Compréhension des métriques sociales (engagement, reach, impressions)
• Capacité à gérer plusieurs projets simultanément
• Sens du relationnel et de la communication

**Outils utilisés :**
Hootsuite, Buffer, Canva, Adobe Creative Suite, Facebook Creator Studio, Instagram Insights, LinkedIn Analytics

**Objectifs du stage :**
Ce stage vous permettra de développer votre créativité, votre sens de la communication et votre compréhension des enjeux du community management. Vous travaillerez sur des campagnes réelles et verrez l'impact direct de votre travail.",
            
            'Consultant ERP' => "**Missions principales :**
• Participer à l'implémentation et à la configuration de systèmes ERP (SAP, Oracle, Microsoft Dynamics)
• Analyser les processus métier des clients et proposer des solutions adaptées
• Configurer les modules ERP selon les besoins spécifiques de chaque client
• Former les utilisateurs finaux sur l'utilisation du système
• Assister dans la migration des données vers le nouveau système
• Participer aux tests et à la validation des configurations
• Documenter les processus et les configurations mises en place

**Compétences requises :**
• Connaissance des systèmes ERP (SAP, Oracle, Microsoft Dynamics)
• Compréhension des processus métier (finance, RH, logistique, etc.)
• Capacité d'analyse et de résolution de problèmes
• Excellentes compétences en communication et en formation
• Rigueur et attention aux détails
• Capacité à travailler en équipe et avec les clients

**Outils utilisés :**
SAP, Oracle ERP, Microsoft Dynamics, SQL, Excel, Visio, SharePoint

**Objectifs du stage :**
Ce stage vous permettra d'acquérir une expertise en systèmes ERP, de comprendre les enjeux de la transformation digitale des entreprises et de développer vos compétences en conseil et en formation.",
            
            'Business Analyst' => "**Missions principales :**
• Analyser les processus métier existants et identifier les opportunités d'amélioration
• Recueillir et documenter les besoins fonctionnels des utilisateurs
• Participer à la conception de solutions et à la définition des spécifications
• Créer des modèles de processus (BPMN) et des diagrammes de flux
• Collaborer avec les équipes techniques pour la mise en œuvre des solutions
• Participer aux tests utilisateurs et à la validation des solutions
• Assurer le suivi post-déploiement et l'amélioration continue

**Compétences requises :**
• Excellente capacité d'analyse et de synthèse
• Maîtrise des techniques de modélisation de processus (BPMN, UML)
• Connaissance des outils de gestion de projet et de documentation
• Capacité à communiquer avec des publics variés (techniques et métier)
• Compréhension des enjeux business et techniques
• Rigueur dans la documentation et la formalisation

**Outils utilisés :**
Visio, Lucidchart, Jira, Confluence, Excel, SQL, Power BI, Balsamiq

**Objectifs du stage :**
Ce stage vous permettra de développer vos compétences en analyse business, de comprendre les enjeux de l'optimisation des processus et d'acquérir une expérience précieuse en transformation digitale."
        ];

        $stages = $this->stageRepository->findAll();
        
        if (empty($stages)) {
            $io->warning('Aucun stage trouvé dans la base de données.');
            return Command::FAILURE;
        }

        $io->title('Mise à jour des descriptions des stages');
        $io->progressStart(count($stages));

        $updated = 0;
        foreach ($stages as $stage) {
            $titre = $stage->getTitre();
            
            if (isset($descriptionsMap[$titre])) {
                $nouvelleDescription = $descriptionsMap[$titre];
                
                if ($stage->getDescription() !== $nouvelleDescription) {
                    $stage->setDescription($nouvelleDescription);
                    $this->entityManager->persist($stage);
                    $updated++;
                    
                    $io->progressAdvance();
                    $io->writeln(sprintf("\n  ✓ %s - Description mise à jour", $titre));
                } else {
                    $io->progressAdvance();
                    $io->writeln(sprintf("\n  - %s - Déjà à jour", $titre));
                }
            } else {
                $io->progressAdvance();
                $io->writeln(sprintf("\n  ⚠ %s - Aucune description correspondante trouvée", $titre));
            }
        }

        $this->entityManager->flush();
        $io->progressFinish();

        $io->success(sprintf('Mise à jour terminée : %d stage(s) mis à jour.', $updated));

        return Command::SUCCESS;
    }
}
