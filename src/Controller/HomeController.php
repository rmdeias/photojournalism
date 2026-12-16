<?php

namespace App\Controller;

use App\Repository\ThemePhotoRepository;
use App\Repository\PhotoJournalismRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        ThemePhotoRepository      $themeRepository,
        PhotoJournalismRepository $photoRepository
    ): Response
    {

        $campaigns = $themeRepository->findAll();
        $photos = $photoRepository->findAll();

        // Regrouper les photos par campagne
        $photosByCampaign = [];

        foreach ($photos as $photo) {
            $theme = $photo->getThemePhoto();

            if ($theme) {
                $photosByCampaign[$theme->getId()][] = $photo;
            }
        }

        return $this->render('home/index.html.twig', [
            'campaigns' => $campaigns,
            'photosByCampaign' => $photosByCampaign,
        ]);
    }
}
