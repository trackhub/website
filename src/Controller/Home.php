<?php

namespace App\Controller;

use App\Service\TackHubApi\Client;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Home extends AbstractController
{
    public function index(): Response
    {
        return $this->redirectToRoute('home');
    }

    public function home(Request $request, Client $tackHubClient, LoggerInterface $logger): Response
    {
        // improvement: combine these 2 requests in 1r
        try {
            $images = $tackHubClient->latestTrackImages($request->getLocale(), 10);
        } catch (Exception $e) {
            $logger->error('Failed to fetch latest track images', ['exception' => $e]);
            $images = [];
        }

        try {
            $placeImages = $tackHubClient->latestPlaceImages($request->getLocale(), 10);
        } catch (Exception $e) {
            $logger->error('Failed to fetch latest place images', ['exception' => $e]);
            $placeImages = [];
        }

        return $this->render(
            'home/home.html.twig',
            [
                'latestImages' => $images,
                'latestPlaceImages' => $placeImages,
            ]
        );
    }
}
