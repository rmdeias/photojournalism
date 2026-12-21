<?php

namespace App\Controller;

use App\Repository\VideoContentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VideoContentController extends AbstractController
{
    #[Route('/videos', name: 'app_videos')]
    public function index(VideoContentRepository $videoRepository): Response
    {
        $videos = $videoRepository->findBy([], ['id' => 'DESC']);

        return $this->render('video_content/index.html.twig', [
            'videos' => $videos,
        ]);
    }
}
