<?php

namespace App\DataFixtures;

use App\Entity\Student;
use App\Entity\Administrator;
use App\Entity\Department;
use App\Entity\Stage;
use App\Entity\Encadrant;
use App\Entity\DemandeStage;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new Administrator();
        $admin->setNom('Admin');
        $admin->setPrenom('System');
        $admin->setEmail('admin@gestionstages.com');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $departments = [];
        $deptNames = ['Informatique', 'Marketing', 'Finance', 'Gestion'];
        
        foreach ($deptNames as $name) {
            $dept = new Department();
            $dept->setNom($name);
            $dept->setDescription("Département de $name spécialisé dans la formation et la recherche.");
            $departments[$name] = $dept;
            $manager->persist($dept);
        }

        $encadrants = [];
        $nomsEncadrants = [
            'Ramzi Ghazouani',
            'Ahmed Benali',
            'Fatima Alami',
            'Mohamed El Amrani',
            'Aicha Bensaid',
            'Youssef Alaoui',
            'Nadia Tazi',
            'Karim Idrissi'
        ];
        
        for ($i = 0; $i < 8; $i++) {
            $encadrant = new Encadrant();
            $encadrant->setNom($nomsEncadrants[$i]);
            $encadrant->setEmail(strtolower(str_replace(' ', '.', $nomsEncadrants[$i])) . '@example.com');
            $encadrant->setSpecialite(['Développement Web', 'Marketing Digital', 'Finance d\'entreprise', 'Management'][$i % 4]);
            $encadrants[] = $encadrant;
            $manager->persist($encadrant);
        }

        $stages = [];
        $stageData = [
            [
                'Développeur Web Full Stack',
                'Stage d\'été',
                "**Missions principales :**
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
Ce stage vous permettra de maîtriser le développement full stack, de travailler sur des projets concrets et de développer vos compétences en développement web moderne. Vous serez encadré par des développeurs expérimentés et participerez à des projets innovants."
            ],
            [
                'Marketing Digital',
                'Stage de fin d\'études',
                "**Missions principales :**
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
Ce stage vous permettra d'acquérir une expérience concrète en marketing digital, de développer votre créativité et votre sens stratégique. Vous travaillerez sur des campagnes réelles et verrez l'impact direct de vos actions."
            ],
            [
                'Analyste Financier',
                'Stage professionnel',
                "**Missions principales :**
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
Ce stage vous permettra de développer vos compétences en analyse financière, de comprendre le fonctionnement financier d'une entreprise et d'acquérir une expérience précieuse dans le domaine de la finance d'entreprise."
            ],
            [
                'Chef de Projet IT',
                'Stage d\'été',
                "**Missions principales :**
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
Ce stage vous permettra d'acquérir une expérience concrète en gestion de projet IT, de développer vos compétences en leadership et en communication, et de comprendre les enjeux de la gestion de projets technologiques."
            ],
            [
                'Data Analyst',
                'Stage de fin d\'études',
                "**Missions principales :**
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
Ce stage vous permettra de maîtriser les techniques d'analyse de données, de travailler avec de vrais datasets et de développer votre capacité à extraire des insights précieux pour l'entreprise."
            ],
            [
                'Community Manager',
                'Stage professionnel',
                "**Missions principales :**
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
Ce stage vous permettra de développer votre créativité, votre sens de la communication et votre compréhension des enjeux du community management. Vous travaillerez sur des campagnes réelles et verrez l'impact direct de votre travail."
            ],
            [
                'Consultant ERP',
                'Stage d\'été',
                "**Missions principales :**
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
Ce stage vous permettra d'acquérir une expertise en systèmes ERP, de comprendre les enjeux de la transformation digitale des entreprises et de développer vos compétences en conseil et en formation."
            ],
            [
                'Business Analyst',
                'Stage de fin d\'études',
                "**Missions principales :**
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
            ],
        ];

        foreach ($stageData as $index => $data) {
            $stage = new Stage();
            $stage->setTitre($data[0]);
            $stage->setType($data[1]);
            $stage->setDescription($data[2]);
            $stage->setDuree(rand(8, 24));
            $stage->setDepartement($departments[$deptNames[$index % 4]]);
            $stage->setEncadrant($encadrants[$index]);
            $stages[] = $stage;
            $manager->persist($stage);
        }

        $students = [];
        $firstNames = ['Jean', 'Marie', 'Pierre', 'Sophie', 'Luc', 'Claire', 'Thomas', 'Emma'];
        $lastNames = ['Martin', 'Durand', 'Bernard', 'Dubois', 'Petit', 'Robert', 'Richard', 'Leroy'];
        $specialites = ['Informatique', 'Marketing', 'Finance', 'Gestion'];

        for ($i = 0; $i < 8; $i++) {
            $student = new Student();
            $student->setNom($lastNames[$i]);
            $student->setPrenom($firstNames[$i]);
            $student->setEmail(strtolower($firstNames[$i]) . '.' . strtolower($lastNames[$i]) . '@student.com');
            $student->setTelephone('06' . str_pad((string)rand(0, 99999999), 8, '0', STR_PAD_LEFT));
            $student->setSpecialite($specialites[$i % 4]);
            $student->setPassword($this->passwordHasher->hashPassword($student, 'student123'));
            $students[] = $student;
            $manager->persist($student);
        }

        for ($i = 0; $i < 15; $i++) {
            $demande = new DemandeStage();
            $demande->setEtudiant($students[rand(0, 7)]);
            $demande->setStage($stages[rand(0, 7)]);
            $demande->setStatut(['en_attente', 'acceptée', 'refusée'][rand(0, 2)]);
            $demande->setDateDemande(new \DateTime('-' . rand(1, 30) . ' days'));
            $manager->persist($demande);
        }

        $manager->flush();
    }
}
