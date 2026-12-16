<?php

namespace App\Controller;

use App\Repository\AcademicResearchRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AcademicResearchController extends AbstractController
{
    #[Route('/academic-research', name: 'app_research')]
    public function index(AcademicResearchRepository $repository): Response
    {
        return $this->render('academic_research/index.html.twig', [
            'researches' => $repository->findAll(),
        ]);
    }

}
