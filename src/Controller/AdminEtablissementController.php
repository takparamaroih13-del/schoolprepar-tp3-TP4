<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminEtablissementController extends AbstractController
{
    #[Route('/admin/etablissements', name: 'app_admin_etablissement_index')]
    public function index(): Response
    {
        $etablissements = [
            ['id' => 1, 'nom' => 'iP Net Institute of Technology', 'ville' => 'Lomé', 'pays' => 'Togo'],
            ['id' => 2, 'nom' => 'Université de Lomé', 'ville' => 'Lomé', 'pays' => 'Togo'],
            ['id' => 3, 'nom' => 'ESTM', 'ville' => 'Lomé', 'pays' => 'Togo'],
            ['id' => 4, 'nom' => 'IFRI', 'ville' => 'Cotonou', 'pays' => 'Bénin'],
            ['id' => 5, 'nom' => 'UCAD', 'ville' => 'Dakar', 'pays' => 'Sénégal'],
        ];

        return $this->render('admin/etablissement/index.html.twig', [
            'etablissements' => $etablissements,
        ]);
    }
}