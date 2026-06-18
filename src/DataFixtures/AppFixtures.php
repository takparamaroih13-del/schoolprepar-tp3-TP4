<?php

namespace App\DataFixtures;

use App\Entity\Etablissement;
use App\Entity\Etudiant;
use App\Entity\Evenement;
use App\Entity\Filiere;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Établissements
        $etab1 = new Etablissement();
        $etab1->setNom('iP Net Institute of Technology');
        $etab1->setVille('Lomé');
        $etab1->setPays('Togo');
        $manager->persist($etab1);

        $etab2 = new Etablissement();
        $etab2->setNom('Université de Lomé');
        $etab2->setVille('Lomé');
        $etab2->setPays('Togo');
        $manager->persist($etab2);

        $etab3 = new Etablissement();
        $etab3->setNom('ESTM');
        $etab3->setVille('Lomé');
        $etab3->setPays('Togo');
        $manager->persist($etab3);

        $etab4 = new Etablissement();
        $etab4->setNom('IFRI');
        $etab4->setVille('Cotonou');
        $etab4->setPays('Bénin');
        $manager->persist($etab4);

        $etab5 = new Etablissement();
        $etab5->setNom('UCAD');
        $etab5->setVille('Dakar');
        $etab5->setPays('Sénégal');
        $manager->persist($etab5);

        // Filières
        $fil1 = new Filiere();
        $fil1->setNom('Génie Logiciel');
        $fil1->setDescription('Formation en développement logiciel');
        $fil1->setDuree('3 ans');
        $fil1->setEtablissement($etab1);
        $manager->persist($fil1);

        $fil2 = new Filiere();
        $fil2->setNom('Web & Mobile');
        $fil2->setDescription('Formation en développement web et mobile');
        $fil2->setDuree('3 ans');
        $fil2->setEtablissement($etab1);
        $manager->persist($fil2);

        $fil3 = new Filiere();
        $fil3->setNom('Réseaux & Télécoms');
        $fil3->setDescription('Formation en infrastructure réseau');
        $fil3->setDuree('3 ans');
        $fil3->setEtablissement($etab2);
        $manager->persist($fil3);

        $fil4 = new Filiere();
        $fil4->setNom('Intelligence Artificielle');
        $fil4->setDescription('Formation en IA et Data Science');
        $fil4->setDuree('3 ans');
        $fil4->setEtablissement($etab3);
        $manager->persist($fil4);

        $fil5 = new Filiere();
        $fil5->setNom('Cybersécurité');
        $fil5->setDescription('Formation en sécurité informatique');
        $fil5->setDuree('3 ans');
        $fil5->setEtablissement($etab4);
        $manager->persist($fil5);

        // Étudiants
        $etu1 = new Etudiant();
        $etu1->setNom('TAKPARA');
        $etu1->setPrenom('Maroih');
        $etu1->setEmail('takparamaroih13@gmail.com');
        $etu1->setFiliere($fil1);
        $manager->persist($etu1);

        $etu2 = new Etudiant();
        $etu2->setNom('KOAMI');
        $etu2->setPrenom('Afi');
        $etu2->setEmail('koami.afi@example.com');
        $etu2->setFiliere($fil1);
        $manager->persist($etu2);

        $etu3 = new Etudiant();
        $etu3->setNom('AYIVI');
        $etu3->setPrenom('Kossi');
        $etu3->setEmail('ayivi.kossi@example.com');
        $etu3->setFiliere($fil2);
        $manager->persist($etu3);

        $etu4 = new Etudiant();
        $etu4->setNom('ADJOVI');
        $etu4->setPrenom('Esi');
        $etu4->setEmail('adjovi.esi@example.com');
        $etu4->setFiliere($fil3);
        $manager->persist($etu4);

        $etu5 = new Etudiant();
        $etu5->setNom('DOSSEH');
        $etu5->setPrenom('Yawa');
        $etu5->setEmail('dosseh.yawa@example.com');
        $etu5->setFiliere($fil4);
        $manager->persist($etu5);

        // Événements
        $ev1 = new Evenement();
        $ev1->setTitre('Journée d\'intégration');
        $ev1->setDescription('Accueil des nouveaux étudiants');
        $ev1->setDate(new \DateTime('2025-10-15'));
        $ev1->setLieu('Campus iP Net');
        $ev1->addEtudiant($etu1);
        $ev1->addEtudiant($etu2);
        $manager->persist($ev1);

        $ev2 = new Evenement();
        $ev2->setTitre('Hackathon 2025');
        $ev2->setDescription('Compétition de développement');
        $ev2->setDate(new \DateTime('2025-11-20'));
        $ev2->setLieu('Amphithéâtre A');
        $ev2->addEtudiant($etu1);
        $ev2->addEtudiant($etu3);
        $manager->persist($ev2);

        $ev3 = new Evenement();
        $ev3->setTitre('Conférence Cybersécurité');
        $ev3->setDescription('Sensibilisation aux risques numériques');
        $ev3->setDate(new \DateTime('2025-12-05'));
        $ev3->setLieu('Salle B204');
        $ev3->addEtudiant($etu4);
        $ev3->addEtudiant($etu5);
        $manager->persist($ev3);

        $ev4 = new Evenement();
        $ev4->setTitre('Forum des métiers');
        $ev4->setDescription('Rencontre avec des professionnels');
        $ev4->setDate(new \DateTime('2026-01-10'));
        $ev4->setLieu('Hall principal');
        $ev4->addEtudiant($etu2);
        $ev4->addEtudiant($etu3);
        $manager->persist($ev4);

        $ev5 = new Evenement();
        $ev5->setTitre('Remise des diplômes');
        $ev5->setDescription('Cérémonie de fin d\'année');
        $ev5->setDate(new \DateTime('2026-06-30'));
        $ev5->setLieu('Grand Amphithéâtre');
        $ev5->addEtudiant($etu1);
        $ev5->addEtudiant($etu5);
        $manager->persist($ev5);

        $manager->flush();
    }
}