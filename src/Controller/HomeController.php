<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $filieres = [
            ['id' => 1, 'nom' => 'Génie Logiciel', 'description' => 'Formation en développement logiciel', 'duree' => '3 ans'],
            ['id' => 2, 'nom' => 'Web & Mobile', 'description' => 'Formation en développement web et mobile', 'duree' => '3 ans'],
            ['id' => 3, 'nom' => 'Réseaux & Télécoms', 'description' => 'Formation en infrastructure réseau', 'duree' => '3 ans'],
            ['id' => 4, 'nom' => 'Intelligence Artificielle', 'description' => 'Formation en IA et Data Science', 'duree' => '3 ans'],
            ['id' => 5, 'nom' => 'Cybersécurité', 'description' => 'Formation en sécurité informatique', 'duree' => '3 ans'],
        ];

        return $this->render('front/home.html.twig', [
            'nom_app' => 'SchoolPrepar',
            'description' => 'La plateforme de gestion scolaire moderne',
            'filieres' => $filieres,
        ]);
    }
}