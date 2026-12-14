<?php

namespace App\Controller;

use App\Repository\Place\ImageRepository as PlaceImageRepo;
use App\Service\TackHubApi\Client;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

class Home extends AbstractController
{
    public function index()
    {
        return $this->redirectToRoute('home');
    }

    public function home(Request $request, Client $tackHubClient, PlaceImageRepo $placeImageRepo)
    {
        // average picture width is 300px
        // 1920 / 300 = 6.4
        // 3840 / 300 = 12.8
        $images = $tackHubClient->latestTrackImages($request->getLocale(), 10);
        $placeImages = $placeImageRepo->getLatestImages(10);

        return $this->render(
            'home/home.html.twig',
            [
                'latestImages' => $images,
                'latestPlaceImages' => $placeImages,
            ]
        );
    }
}
